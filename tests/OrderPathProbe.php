<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Assertions for the order-write path suite. See tests/README.md.
 *
 * CLI only, and rexlio_scratch only. Both guards are in the constructor and
 * both are refusals, not warnings: this file is copied into
 * application/controllers for the length of a run, so while it is there it is a
 * routable controller, and it must be incapable of doing anything from a
 * browser or against any other database.
 *
 * Extends CI_Controller, not Cl_Controller: Cl_Controller is the vendor's
 * activation check and dies under CLI.
 */
class OrderPathProbe extends CI_Controller {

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

    public function ok($label, $cond, $got = NULL) {
        if ($cond) { $this->pass++; $this->lines[] = "  PASS  " . $label; }
        else {
            $this->fail++;
            $this->lines[] = "  FAIL  " . $label
                . ($got === NULL ? '' : "  (got: " . str_replace("\n", ' ', var_export($got, TRUE)) . ")");
        }
    }

    public function report($title) {
        echo "\n-- " . $title . " --\n" . implode("\n", $this->lines) . "\n";
        echo "   " . $this->pass . " passed, " . $this->fail . " failed\n";
    }

    /* ---------------------------------------------- pure classification ---- */

    public function clash() {
        $row = function ($code) { $o = new stdClass(); $o->random_code = $code; return $o; };

        $this->ok('no row at all is "none"', irSaleNoClash(NULL, 'ABC') === 'none');
        $this->ok('same code is "already"', irSaleNoClash($row('ABC'), 'ABC') === 'already');
        $this->ok('different code is "conflict"', irSaleNoClash($row('ABC'), 'XYZ') === 'conflict');

        /* The hole. A missing code on either side cannot prove identity, and
           used to be read as "no conflict" - which is the assumption that
           overwrote a paid sale. */
        $this->ok('MISSING STORED CODE IS "unsafe", NOT "none"',
                  irSaleNoClash($row(''), 'ABC') === 'unsafe', irSaleNoClash($row(''), 'ABC'));
        $this->ok('MISSING POSTED CODE IS "unsafe", NOT "none"',
                  irSaleNoClash($row('ABC'), '') === 'unsafe', irSaleNoClash($row('ABC'), ''));
        $this->ok('both missing is "unsafe"', irSaleNoClash($row(''), '') === 'unsafe');
        $this->ok('whitespace is not a code', irSaleNoClash($row('   '), 'ABC') === 'unsafe');
        $this->ok('a row with no random_code property at all is "unsafe"',
                  irSaleNoClash(new stdClass(), 'ABC') === 'unsafe');

        /* The wrapper the existing call sites read. */
        $this->ok('wrapper: a different order must not be written over',
                  irIsSaleNoConflict($row('ABC'), 'XYZ') === TRUE);
        $this->ok('wrapper: AN UNPROVABLE ONE MUST NOT BE EITHER',
                  irIsSaleNoConflict($row(''), 'ABC') === TRUE);
        $this->ok('wrapper: the same order is fine',
                  irIsSaleNoConflict($row('ABC'), 'ABC') === FALSE);
        $this->ok('wrapper: no row is fine', irIsSaleNoConflict(NULL, 'ABC') === FALSE);

        $this->report('clash classification');
    }

    /* ------------------------------------------- after real HTTP requests -- */

    private function kitchenRow($sale_no) {
        return $this->db->where('sale_no', $sale_no)->where('del_status', 'Live')
                        ->get('tbl_kitchen_sales')->row();
    }
    private function saleRow($sale_no) {
        return $this->db->where('sale_no', $sale_no)->where('del_status', 'Live')
                        ->get('tbl_sales')->row();
    }

    public function check($scenario = '') {
        switch ($scenario) {

            case 'placement_rejects_completed_number':
                $this->ok('THE ORDER WAS REFUSED - its number belongs to a completed sale',
                          !$this->kitchenRow('OP-TAKEN'));
                $s = $this->saleRow('OP-TAKEN');
                $this->ok('and the completed sale is untouched',
                          $s && (string) $s->random_code === 'RC-COMPLETED',
                          $s ? $s->random_code : 'gone');
                $this->ok('its total is unchanged',
                          $s && (float) $s->total_payable === 5000.0,
                          $s ? $s->total_payable : NULL);
                break;

            case 'placement_same_code_already_completed':
                $this->ok('a re-send of the SAME completed order writes no open order',
                          !$this->kitchenRow('OP-RESEND'));
                $n = (int) $this->db->where('sale_no', 'OP-RESEND')->where('del_status', 'Live')
                                    ->count_all_results('tbl_sales');
                $this->ok('and does not duplicate the sale', $n === 1, $n);
                break;

            case 'placement_unsafe_missing_code':
                $this->ok('AN ORDER WITH NO random_code IS REFUSED, not waved through',
                          !$this->kitchenRow('OP-NOCODE'));
                $s = $this->saleRow('OP-NOCODE');
                $this->ok('the completed sale holding that number survives',
                          $s && (float) $s->total_payable === 7000.0,
                          $s ? $s->total_payable : 'gone');
                break;

            case 'placement_free_number_accepted':
                $this->ok('a number nobody holds is still accepted',
                          (bool) $this->kitchenRow('OP-FREE'));
                break;

            case 'push_refuses_unprovable':
                $s = $this->saleRow('OP-PUSH');
                $this->ok('THE COMPLETED SALE WAS NOT OVERWRITTEN',
                          $s && (float) $s->total_payable === 9000.0,
                          $s ? $s->total_payable : 'gone');
                $this->ok('and still carries its own code',
                          $s && (string) $s->random_code === 'RC-PUSH-ORIG',
                          $s ? $s->random_code : NULL);
                $n = (int) $this->db->where('sale_id', $s ? $s->id : 0)->where('del_status', 'Live')
                                    ->count_all_results('tbl_sale_payments');
                $this->ok('its payment rows survive', $n >= 1, $n);
                break;

            case 'push_retry_same_code_updates':
                $n = (int) $this->db->where('sale_no', 'OP-RETRY')->where('del_status', 'Live')
                                    ->count_all_results('tbl_sales');
                $this->ok('a genuine retry still updates one sale, not two', $n === 1, $n);
                break;

            case 'hooks_still_fire':
                $n = (int) $this->db->where('event_key', 'order_placed')
                                    ->count_all_results('tbl_notification_outbox');
                $this->ok('placing an order still raises order_placed', $n === 1, $n);
                $r = $this->db->where('event_key', 'order_placed')
                              ->get('tbl_notification_outbox')->row();
                $this->ok('and the message names the order',
                          $r && strpos($r->body, 'OP-HOOK') !== FALSE,
                          $r ? $r->body : NULL);
                break;

            case 'refused_order_raises_nothing':
                $n = (int) $this->db->count_all_results('tbl_notification_outbox');
                $this->ok('A REFUSED ORDER QUEUES NO MESSAGE AT ALL', $n === 0, $n);
                break;

            default:
                echo "unknown scenario: " . $scenario . "\n";
                return;
        }
        $this->report($scenario);
    }

    /** Adoption is checked in-process: it reads the session, which HTTP supplies. */
    public function adoptionShape() {
        $src = file_get_contents(APPPATH . 'controllers/Sale.php');
        $fn  = strpos($src, 'public function getOrderForAdoption');
        $end = strpos($src, 'public function ', $fn + 10);
        $body = substr($src, $fn, $end - $fn);

        $this->ok('adoption scopes by COMPANY', strpos($body, "company_id") !== FALSE);
        $this->ok('adoption scopes by OUTLET', strpos($body, "outlet_id") !== FALSE);
        $this->ok('ADOPTION COMPARES random_code', strpos($body, 'irSaleNoClash') !== FALSE);
        $this->ok('and refuses a mismatch rather than handing the row over',
                  strpos($body, "'mismatch'") !== FALSE);
        $this->ok('it still refuses an already-invoiced number',
                  strpos($body, "'invoiced'") !== FALSE);
        $this->report('adoption shape');
    }
}
