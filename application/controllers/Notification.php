<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * The in-app bell and the browser-push plumbing (2026-12-14).
 *
 * Everything here is scoped to the SIGNED-IN USER. There is no user id in any
 * request: it is read from the session every time. A bell endpoint that took an
 * id from the caller would let any logged-in waiter read the owner's takings
 * alerts by changing a number in a URL.
 */
class Notification extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('notify');
        if (!$this->session->userdata('user_id')) {
            /* Echoed, not handed to the output class: exit() in a constructor
               skips CodeIgniter's _display(), so set_output() here produced a
               401 with an EMPTY body - which tells whoever is debugging a till
               nothing at all about why the bell went quiet. */
            $this->output->set_status_header(401);
            header('Content-Type: application/json');
            echo json_encode(array('ok' => FALSE, 'error' => 'not signed in'));
            exit;
        }
    }

    private function uid()  { return (int) $this->session->userdata('user_id'); }
    private function j($a)  {
        $this->output->set_content_type('application/json')->set_output(json_encode($a));
    }

    /** Unread count plus the latest items, for the bell dropdown. */
    public function bell() {
        $uid = $this->uid();
        $count = (int) $this->db->query("SELECT COUNT(*) c FROM tbl_notification_inapp
                                          WHERE user_id = " . $uid . " AND is_read = 0")->row()->c;
        $rows = $this->db->query("SELECT id, event_key, title, body, url, is_read, is_critical,
                                         test_mode, created_at
                                    FROM tbl_notification_inapp
                                   WHERE user_id = " . $uid . "
                                   ORDER BY id DESC LIMIT 25")->result();
        $items = array();
        foreach ($rows as $r) {
            $items[] = array(
                'id'       => (int) $r->id,
                'title'    => $r->title,
                'body'     => mb_substr((string) $r->body, 0, 400),
                'url'      => $r->url ? base_url() . $r->url : '',
                'unread'   => ((int) $r->is_read === 0),
                'critical' => ((int) $r->is_critical === 1),
                'test'     => ((int) $r->test_mode === 1),
                'when'     => $r->created_at,
                'event'    => $r->event_key,
            );
        }
        $this->j(array('ok' => TRUE, 'count' => $count, 'items' => $items));
    }

    /** Mark one item, or everything, as read. Only ever this user's own rows. */
    public function read() {
        $uid = $this->uid();
        $id  = (int) $this->input->post('id');
        $now = irNotifyNow();
        if ($id > 0) {
            $this->db->query("UPDATE tbl_notification_inapp SET is_read = 1, read_at = "
                           . $this->db->escape($now) . "
                              WHERE id = " . $id . " AND user_id = " . $uid . " AND is_read = 0");
        } else {
            $this->db->query("UPDATE tbl_notification_inapp SET is_read = 1, read_at = "
                           . $this->db->escape($now) . "
                              WHERE user_id = " . $uid . " AND is_read = 0");
        }
        $this->j(array('ok' => TRUE, 'affected' => $this->db->affected_rows()));
    }

    /** The public half of this installation's VAPID pair, for subscribing. */
    public function vapid() {
        if (!irNotifyChannelOn('push')) {
            $this->j(array('ok' => FALSE, 'error' => 'push is switched off'));
            return;
        }
        $cfg = irNotifyVapid();
        if (empty($cfg['vapid_public'])) {
            $this->j(array('ok' => FALSE, 'error' => 'no VAPID key pair could be generated on this server'));
            return;
        }
        $this->j(array('ok' => TRUE, 'key' => $cfg['vapid_public']));
    }

    /** Store (or refresh) this browser's subscription for the signed-in user. */
    public function subscribe() {
        if (!irNotifyChannelOn('push')) {
            $this->j(array('ok' => FALSE, 'error' => 'push is switched off'));
            return;
        }
        $endpoint = trim((string) $this->input->post('endpoint'));
        $p256dh   = trim((string) $this->input->post('p256dh'));
        $auth     = trim((string) $this->input->post('auth'));
        if ($endpoint === '' || stripos($endpoint, 'https://') !== 0) {
            $this->j(array('ok' => FALSE, 'error' => 'that is not a push endpoint'));
            return;
        }

        /* The endpoint is the identity of the browser, and the vendor re-issues
           it. The same endpoint arriving again is the SAME browser, possibly
           now a different member of staff on a shared till - so the row is
           moved to whoever is signed in, not duplicated. */
        $existing = $this->db->query("SELECT id FROM tbl_push_subscriptions
                                       WHERE endpoint = " . $this->db->escape($endpoint))->row();
        $data = array(
            'user_id'    => $this->uid(),
            'endpoint'   => $endpoint,
            'p256dh'     => substr($p256dh, 0, 255),
            'auth'       => substr($auth, 0, 255),
            'user_agent' => substr((string) $this->input->user_agent(), 0, 255),
            'outlet_id'  => (int) $this->session->userdata('outlet_id'),
            'company_id' => (int) $this->session->userdata('company_id'),
            'del_status' => 'Live',
            'last_error' => NULL,
            'fail_count' => 0,
        );
        if ($existing) {
            $this->db->where('id', $existing->id)->update('tbl_push_subscriptions', $data);
        } else {
            $data['created_at'] = irNotifyNow();
            $this->db->insert('tbl_push_subscriptions', $data);
        }
        $this->j(array('ok' => TRUE));
    }

    /** The service worker calls this after a tickle, to find out what to show. */
    public function latest() {
        $uid = $this->uid();
        $r = $this->db->query("SELECT id, title, body, url, is_critical FROM tbl_notification_inapp
                                WHERE user_id = " . $uid . " AND is_read = 0
                                ORDER BY id DESC LIMIT 1")->row();
        $c = (int) $this->db->query("SELECT COUNT(*) c FROM tbl_notification_inapp
                                      WHERE user_id = " . $uid . " AND is_read = 0")->row()->c;
        if (!$r) { $this->j(array('ok' => TRUE, 'count' => 0, 'item' => NULL)); return; }
        $this->j(array('ok' => TRUE, 'count' => $c, 'item' => array(
            'id'       => (int) $r->id,
            'title'    => $r->title,
            'body'     => mb_substr((string) $r->body, 0, 180),
            'url'      => $r->url ? base_url() . $r->url : base_url(),
            'critical' => ((int) $r->is_critical === 1),
        )));
    }

    /**
     * Send one test alert to the signed-in user on one channel, bypassing the
     * rules table but NOT the switches: a test that ignored the master switch
     * would tell you the module works while it is off.
     */
    public function test_channel($channel = '') {
        $channel = preg_replace('/[^a-z]/', '', strtolower($channel));
        if (!in_array($channel, array('inapp', 'push', 'email'), TRUE)) {
            $this->j(array('ok' => FALSE, 'error' => 'unknown channel')); return;
        }
        if (!irNotifyOn()) {
            $this->j(array('ok' => FALSE, 'error' => 'the master switch (Notifications) is off')); return;
        }
        if (!irNotifyChannelOn($channel)) {
            $this->j(array('ok' => FALSE, 'error' => 'the ' . $channel . ' channel is off')); return;
        }

        $me = $this->db->query("SELECT id, full_name, email_address FROM tbl_users
                                 WHERE id = " . $this->uid())->row();
        $to = ($channel === 'email') ? (string) $me->email_address : (string) $me->id;
        if ($channel === 'email' && trim($to) === '') {
            $this->j(array('ok' => FALSE, 'error' => 'your user account has no email address on it')); return;
        }

        $row = (object) array(
            'id'                 => 0,
            'event_key'          => 'test_message',
            'channel'            => $channel,
            'subject'            => 'Rexlio test notification',
            'body'               => "This is a test from Rexlio.\n\nChannel: " . $channel
                                  . "\nSent to: " . $me->full_name . "\nTime: " . irNotifyNow()
                                  . "\n\nIf you can read this, the channel works.",
            'actual_recipient'   => $to,
            'intended_recipient' => $to,
            'is_critical'        => 0,
            'test_mode'          => 1,
            'outlet_id'          => (int) $this->session->userdata('outlet_id'),
            'company_id'         => (int) $this->session->userdata('company_id'),
        );
        $fn = irNotifyDriver($channel);
        if (!$fn) { $this->j(array('ok' => FALSE, 'error' => 'no driver for ' . $channel)); return; }
        $res = $fn($row);
        $this->j(array('ok' => !empty($res['ok']), 'error' => isset($res['error']) ? $res['error'] : ''));
    }
}
