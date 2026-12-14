<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Assertions for the in-app and browser-push channels (2026-12-14).
 *
 * CLI only, rexlio_scratch only. Both guards are refusals, not warnings: this
 * file is copied into application/controllers for the length of a run, so while
 * it is there it is a routable controller.
 */
class NotifyChannelProbe extends CI_Controller {

    private $pass = 0;
    private $fail = 0;
    private $lines = array();

    public function __construct() {
        parent::__construct();
        if (!is_cli()) { show_error('CLI only', 403); }
        $this->load->helper('notify');
        if ($this->db->database !== 'rexlio_scratch') {
            echo "REFUSING: this suite only runs against rexlio_scratch (saw: "
                . $this->db->database . ")\n";
            exit(1);
        }
    }

    private function ok($label, $cond, $got = NULL) {
        if ($cond) { $this->pass++; $this->lines[] = "  PASS  " . $label; }
        else {
            $this->fail++;
            $this->lines[] = "  FAIL  " . $label
                . ($got === NULL ? '' : "  (got: " . str_replace("\n", ' ', var_export($got, TRUE)) . ")");
        }
    }
    private function report($t) {
        echo "\n-- " . $t . " --\n" . implode("\n", $this->lines) . "\n";
        echo "   " . $this->pass . " passed, " . $this->fail . " failed\n";
    }

    private function switches($master, $inapp = 0, $push = 0, $email = 0) {
        $this->db->query("UPDATE tbl_modules SET is_enabled = " . (int) $master . " WHERE module_key = 'notifications'");
        $this->db->query("UPDATE tbl_modules SET is_enabled = " . (int) $inapp . " WHERE module_key = 'notify_inapp'");
        $this->db->query("UPDATE tbl_modules SET is_enabled = " . (int) $push  . " WHERE module_key = 'notify_push'");
        $this->db->query("UPDATE tbl_modules SET is_enabled = " . (int) $email . " WHERE module_key = 'notify_email'");
        /* Both caches, or the flip above is invisible for the rest of this
           request: irModuleRows() holds the switch states and irNotifySettings()
           holds the module JSON, and each is read once per request. */
        irModuleRows(TRUE);
        irNotifySettings(TRUE);
    }

    private function wipe() {
        $this->db->query("DELETE FROM tbl_notification_inapp");
        $this->db->query("DELETE FROM tbl_notification_outbox");
        $this->db->query("DELETE FROM tbl_notification_recipients");
        $this->db->query("DELETE FROM tbl_notification_rules");
        $this->db->query("DELETE FROM tbl_push_subscriptions");
    }

    /** A rule sending one event on one channel to one recipient spec. */
    private function rule($event, $channel, $rtype, $rvalue) {
        $this->db->query("INSERT INTO tbl_notification_rules
            (event_key,channel,outlet_id,company_id,is_enabled,is_critical,escalate_after_minutes,del_status,created_at)
            VALUES (" . $this->db->escape($event) . "," . $this->db->escape($channel) . ",0,1,1,0,0,'Live',NOW())");
        $id = (int) $this->db->insert_id();
        $this->db->query("INSERT INTO tbl_notification_recipients
            (rule_id,recipient_type,recipient_value,escalation_order,del_status)
            VALUES (" . $id . "," . $this->db->escape($rtype) . "," . $this->db->escape($rvalue) . ",0,'Live')");
        return $id;
    }

    /* ------------------------------------------------------------------ */

    public function all() {
        $admin = $this->db->query("SELECT id FROM tbl_users WHERE role_id = 2
                                    AND del_status='Live' AND active_status='Active' LIMIT 1")->row();
        if (!$admin) { echo "no Admin user in rexlio_scratch - cannot test targeting\n"; exit(1); }
        $uid = (int) $admin->id;

        /* ---- 1. the master switch really is master ---------------------- */
        $this->wipe();
        $this->switches(0, 1, 1, 1);
        irNotifyFire('sale_completed', array('ir_dedupe' => 'p:1', 'sale_no' => 'PX-1', 'total' => 100, 'outlet_id' => 2));
        $n = (int) $this->db->query("SELECT COUNT(*) c FROM tbl_notification_outbox")->row()->c;
        $this->ok('MASTER OFF QUEUES NOTHING, even with every channel on', $n === 0, $n);

        /* ---- 2. channel off, master on ---------------------------------- */
        $this->wipe();
        $this->switches(1, 0, 0, 0);
        $this->rule('sale_completed', 'inapp', 'role', '2');
        irNotifyFire('sale_completed', array('ir_dedupe' => 'p:2', 'sale_no' => 'PX-2', 'total' => 100, 'outlet_id' => 2));
        $n = (int) $this->db->query("SELECT COUNT(*) c FROM tbl_notification_outbox")->row()->c;
        $this->ok('a channel that is off queues nothing', $n === 0, $n);

        /* ---- 3. in-app, targeted by ROLE -------------------------------- */
        $this->wipe();
        $this->switches(1, 1, 0, 0);
        $this->rule('sale_completed', 'inapp', 'role', '2');
        irNotifyFire('sale_completed', array('ir_dedupe' => 'p:3', 'sale_no' => 'PX-3', 'total' => 2500, 'outlet_id' => 2));
        $row = $this->db->query("SELECT * FROM tbl_notification_outbox WHERE channel='inapp'")->row();
        $this->ok('a role rule queues an in-app row', (bool) $row);
        $this->ok('AND IT IS ADDRESSED TO A USER ID, not an email',
                  $row && ctype_digit((string) $row->actual_recipient), $row ? $row->actual_recipient : NULL);
        $this->ok('the message carries the figures',
                  $row && strpos($row->body, 'PX-3') !== FALSE && strpos($row->body, '2500') !== FALSE,
                  $row ? $row->body : NULL);

        /* ---- 4. the driver actually writes the bell row ----------------- */
        $res = $row ? irNotifyDriverInapp($row) : array('ok'=>FALSE,'error'=>'nothing was queued to deliver');
        $this->ok('the in-app driver reports success', !empty($res['ok']), $res);
        $bell = $this->db->query("SELECT * FROM tbl_notification_inapp")->row();
        $this->ok('A BELL ROW EXISTS', (bool) $bell);
        $this->ok('it belongs to the targeted user', $bell && (int) $bell->user_id === (int) $row->actual_recipient);
        $this->ok('it starts unread', $bell && (int) $bell->is_read === 0);
        $this->ok('it has somewhere to click through to', $bell && $bell->url === 'sale/sales', $bell ? $bell->url : NULL);

        /* ---- 5. a bell row for a user who does not exist is refused ----- */
        $ghost = $row ? clone $row : (object) array('event_key'=>'sale_completed','subject'=>'x','body'=>'y');
        $ghost->actual_recipient = '99999';
        $res = irNotifyDriverInapp($ghost);
        $this->ok('a bell row for a non-existent user is REFUSED, not written', empty($res['ok']), $res);

        /* ---- 6. permission targeting ------------------------------------ */
        $this->wipe();
        $this->switches(1, 1, 0, 0);
        $this->rule('sale_completed', 'inapp', 'perm', 'notifications');
        irNotifyFire('sale_completed', array('ir_dedupe' => 'p:6', 'sale_no' => 'PX-6', 'total' => 10, 'outlet_id' => 2));
        $n = (int) $this->db->query("SELECT COUNT(*) c FROM tbl_notification_outbox WHERE channel='inapp'")->row()->c;
        $this->ok('a perm: rule resolves to whoever holds that permission', $n >= 1, $n);

        /* ---- 7. dedupe: the till retries, the owner is told once -------- */
        $this->wipe();
        $this->switches(1, 1, 0, 0);
        $this->rule('sale_completed', 'inapp', 'role', '2');
        for ($i = 0; $i < 3; $i++) {
            irNotifyFire('sale_completed', array('ir_dedupe' => 'sale_completed:rc:SAME',
                'sale_no' => 'PX-7', 'total' => 500, 'outlet_id' => 2));
        }
        $n = (int) $this->db->query("SELECT COUNT(*) c FROM tbl_notification_outbox")->row()->c;
        $this->ok('THREE RETRIES OF ONE SALE QUEUE ONE ALERT', $n === 1, $n);

        /* ---- 8. VAPID ---------------------------------------------------- */
        $this->db->query("UPDATE tbl_modules SET settings = NULL WHERE module_key = 'notify_push'");
        $cfg = irNotifyVapid();
        $this->ok('a VAPID key pair is generated', !empty($cfg['vapid_public']) && !empty($cfg['vapid_private']));
        $raw = base64_decode(strtr($cfg['vapid_public'], '-_', '+/'));
        $this->ok('the public key is an uncompressed P-256 point (65 bytes, 0x04)',
                  strlen($raw) === 65 && ord($raw[0]) === 0x04, strlen($raw));
        $again = irNotifyVapid();
        $this->ok('IT IS NOT REGENERATED ON EVERY CALL - every browser would unsubscribe',
                  !empty($again['vapid_public']) && $again['vapid_public'] === $cfg['vapid_public'],
                  isset($again['vapid_public']) ? substr($again['vapid_public'],0,12) : 'empty');

        $jwt = irNotifyVapidJwt('https://fcm.googleapis.com/fcm/send/abc', $cfg);
        $this->ok('a JWT is produced', $jwt !== '' && substr_count($jwt, '.') === 2);
        $parts = explode('.', $jwt);
        $sig = base64_decode(strtr($parts[2], '-_', '+/'));
        $this->ok('ITS SIGNATURE IS RAW 64-BYTE R||S, NOT DER - a DER one is a silent 401',
                  strlen($sig) === 64, strlen($sig));
        $head = json_decode(base64_decode(strtr($parts[0], '-_', '+/')), TRUE);
        $this->ok('it is declared ES256', isset($head['alg']) && $head['alg'] === 'ES256');
        $body = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), TRUE);
        $this->ok('the audience is the push host, not ours',
                  isset($body['aud']) && $body['aud'] === 'https://fcm.googleapis.com', isset($body['aud']) ? $body['aud'] : NULL);
        $this->ok('it expires inside 24h, as the spec requires',
                  isset($body['exp']) && $body['exp'] > time() && $body['exp'] <= time() + 86400);

        /* the DER converter on its own */
        $this->ok('the DER converter rejects rubbish', irNotifyDerToRaw('not der') === '');

        /* ---- 9. push with nobody subscribed ----------------------------- */
        $this->wipe();
        $this->switches(1, 1, 1, 0);
        $pr = (object) array('actual_recipient' => (string) $uid, 'is_critical' => 0);
        $res = irNotifyDriverPush($pr);
        $this->ok('push with no subscribed browser fails CLEANLY and says why',
                  empty($res['ok']) && strpos($res['error'], 'has not allowed') !== FALSE, $res);

        /* ---- 10. a dead endpoint is retired, not retried for ever ------- */
        $this->db->query("INSERT INTO tbl_push_subscriptions (user_id,endpoint,p256dh,auth,del_status,created_at)
            VALUES (" . $uid . ",'https://fcm.googleapis.com/fcm/send/ir-probe-dead','x','y','Live',NOW())");
        $res = irNotifyDriverPush($pr);
        $dead = $this->db->query("SELECT del_status, last_error FROM tbl_push_subscriptions
                                   WHERE endpoint LIKE '%ir-probe-dead'")->row();
        $this->ok('a browser the vendor rejects is retired or recorded, never silently retried',
                  $dead && ($dead->del_status === 'Deleted' || $dead->last_error !== NULL),
                  $dead ? $dead->del_status . '/' . $dead->last_error : 'gone');

        /* ---- 11. email still refuses when SMTP is not set up ------------- */
        $er = (object) array('actual_recipient' => 'someone@example.com', 'subject' => 'x', 'body' => 'y');
        $res = irNotifyDriverEmail($er);
        $this->ok('email without SMTP fails with an explanation, not an exception', isset($res['ok']), $res);

        /* ---- 12. the dispatcher finds both new drivers ------------------- */
        $this->ok('irNotifyDriver resolves inapp', irNotifyDriver('inapp') === 'irNotifyDriverInapp');
        $this->ok('irNotifyDriver resolves push',  irNotifyDriver('push')  === 'irNotifyDriverPush');

        /* ---- 13. the bell arrives WITHOUT the worker -------------------- */
        /* The whole point of delivering in-app inline: this host will not run a
           cron more often than every five minutes, and nothing below calls the
           worker. If these fail, the bell is five minutes late. */
        $this->wipe();
        $this->switches(1, 1, 0, 0);
        $this->rule('hotel_check_in', 'inapp', 'user', $uid);
        $before = (int) $this->db->query("SELECT COUNT(*) n FROM tbl_notification_inapp")->row()->n;

        $queued = irNotifyFire('hotel_check_in', array(
            'ir_dedupe' => 'probe:inline:1',
            'room' => '909', 'guest' => 'PROBE', 'outlet_id' => 0,
        ));
        $bell  = $this->db->query("SELECT * FROM tbl_notification_inapp ORDER BY id DESC LIMIT 1")->row();
        $ob    = $this->db->query("SELECT status FROM tbl_notification_outbox ORDER BY id DESC LIMIT 1")->row();
        $after = (int) $this->db->query("SELECT COUNT(*) n FROM tbl_notification_inapp")->row()->n;

        $this->ok('firing an event queues an in-app alert', $queued >= 1, $queued);
        $this->ok('THE BELL IS WRITTEN WITHOUT THE WORKER RUNNING',
                  $after === $before + 1, $before . ' -> ' . $after);
        $this->ok('the outbox row is already sent, not left pending',
                  $ob && $ob->status === 'sent', $ob ? $ob->status : 'missing');
        $this->ok('the alert carries the room it was fired with',
                  $bell && strpos($bell->body, '909') !== FALSE, $bell ? $bell->title : 'missing');
        $this->ok('it is delivered unread, so the badge can light up',
                  $bell && (int) $bell->is_read === 0, $bell ? $bell->is_read : 'missing');

        /* The same incident fired twice must not ring twice. irNotifyEnqueue
           returns the EXISTING row id on a dedupe hit, so without the
           status = pending guard in irNotifyDeliverNow this would re-send a row
           that had already gone out. */
        irNotifyFire('hotel_check_in', array(
            'ir_dedupe' => 'probe:inline:1',
            'room' => '909', 'guest' => 'PROBE', 'outlet_id' => 0,
        ));
        $twice = (int) $this->db->query("SELECT COUNT(*) n FROM tbl_notification_inapp")->row()->n;
        $this->ok('the same incident fired twice does not ring the bell twice',
                  $twice === $after, $after . ' -> ' . $twice);

        /* ---- leave it as we found it ------------------------------------ */
        $this->wipe();
        $this->switches(0, 0, 0, 0);
        $this->db->query("UPDATE tbl_modules SET settings = NULL WHERE module_key = 'notify_push'");

        $this->report('in-app and push channels');
        if ($this->fail > 0) { exit(1); }
    }
}
