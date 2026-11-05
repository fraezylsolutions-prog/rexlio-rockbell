#!/usr/bin/env bash
# Order-write path regression suite. See tests/README.md.
#
# Real HTTP requests against the real controllers, because CodeIgniter refuses
# to start a session under CLI and every one of these endpoints is behind one.
# The database is rexlio_scratch and the probe refuses anything else.
set -u
HERE="$(cd "$(dirname "$0")" && pwd)"
APP="$(cd "$HERE/.." && pwd)"
PHP=C:/wamp64/bin/php/php8.3.28/php.exe
MYSQL=$(ls -d C:/wamp64/bin/mysql/*/bin/mysql.exe | head -1)
BASE=http://localhost/rexlio
DB=rexlio_scratch
CFG="$APP/application/config/database.php"
PROBE_DST="$APP/application/controllers/OrderPathProbe.php"

PASS=0; FAIL=0

# --- the suite borrows database.php and the controllers folder; both go back,
#     including on Ctrl-C, or the next person inherits a test rig -------------
cp "$CFG" "$HERE/.database.php.bak"
cleanup() {
  [ -f "$HERE/.database.php.bak" ] && mv -f "$HERE/.database.php.bak" "$CFG"
  rm -f "$PROBE_DST"
}
trap cleanup EXIT INT TERM

perl -pi -e "s/'database' => '[^']*'/'database' => '$DB'/" "$CFG"
cp "$HERE/OrderPathProbe.php" "$PROBE_DST"

# This install is at localhost/rexlio, so the vendor activation check needs the
# folder in REQUEST_URI or every model load from CLI dies. Goloviana sits at a
# docroot and needs nothing.
export RTD_CLI_PATH=rexlio/index.php

run() {   # run <method> [arg]
  local out
  out=$("$PHP" "$HERE/cli_runner.php" orderpathprobe "$@" 2>&1 | grep -E "^(  PASS|  FAIL|-- )")
  echo "$out"
  PASS=$((PASS + $(echo "$out" | grep -c "  PASS")))
  FAIL=$((FAIL + $(echo "$out" | grep -c "  FAIL")))
}
sql() { "$MYSQL" -uroot "$DB" -e "$1" 2>/dev/null; }
sid() { "$PHP" "$HERE/fixtures.php" session; }
order() { "$PHP" "$HERE/fixtures.php" order "$@"; }

post_order() {   # post_order <sale_no> <random_code>
  curl -s -b "sess=$(sid)" --data-urlencode "order=$(order "$1" "$2")" \
    "$BASE/sale/add_kitchen_sale_by_ajax"
}
push() {         # push <sale_no> <random_code> <sales_id>
  curl -s -b "sess=$(sid)" --data-urlencode "orders=$(order "$1" "$2")" -d "sales_id=$3" \
    "$BASE/sale/push_online"
}

wipe() {
  sql "
    DELETE FROM tbl_kitchen_sales_details WHERE sales_id IN
      (SELECT id FROM tbl_kitchen_sales WHERE sale_no LIKE 'OP-%');
    DELETE FROM tbl_kitchen_sales WHERE sale_no LIKE 'OP-%';
    DELETE FROM tbl_sale_payments WHERE sale_id IN
      (SELECT id FROM tbl_sales WHERE sale_no LIKE 'OP-%');
    DELETE FROM tbl_sales_details WHERE sales_id IN
      (SELECT id FROM tbl_sales WHERE sale_no LIKE 'OP-%');
    DELETE FROM tbl_sales WHERE sale_no LIKE 'OP-%';
    DELETE FROM tbl_notification_outbox;
    UPDATE tbl_register SET register_status=1, closing_balance_date_time=NULL WHERE id=48;"
}

# a completed sale holding <sale_no> with <code> and <total>
completed() {
  sql "INSERT INTO tbl_sales (sale_no, random_code, outlet_id, company_id, counter_id,
                              total_payable, paid_amount, due_amount, del_status, sale_date, date_time)
       VALUES ('$1','$2',2,1,3,$3,$3,0,'Live',CURDATE(),NOW());
       INSERT INTO tbl_sale_payments (payment_id, amount, sale_id, del_status, counter_id, date_time)
       SELECT 1, $3, id, 'Live', 3, NOW() FROM tbl_sales WHERE sale_no='$1' AND del_status='Live';"
}

echo "=============== order-write path ==============="
wipe
run clash

# ---- placement: a number a completed sale already holds -------------------
wipe; completed OP-TAKEN RC-COMPLETED 5000
post_order OP-TAKEN RC-DIFFERENT > /dev/null
run check placement_rejects_completed_number

# ---- placement: the SAME order, already completed -------------------------
wipe; completed OP-RESEND RC-SAME 4000
post_order OP-RESEND RC-SAME > /dev/null
run check placement_same_code_already_completed

# ---- placement: no random_code at all -------------------------------------
wipe; completed OP-NOCODE RC-HOLDER 7000
post_order OP-NOCODE "" > /dev/null
run check placement_unsafe_missing_code

# ---- placement: a free number still works ---------------------------------
wipe
post_order OP-FREE RC-FREE > /dev/null
run check placement_free_number_accepted

# ---- push_online: must not overwrite what it cannot prove -----------------
wipe; completed OP-PUSH RC-PUSH-ORIG 9000
push OP-PUSH "" 9001 > /dev/null
run check push_refuses_unprovable

# ---- push_online: a genuine retry still updates ---------------------------
wipe
push OP-RETRY RC-RETRY 9002 > /dev/null
push OP-RETRY RC-RETRY 9002 > /dev/null
run check push_retry_same_code_updates

# ---- the notification hooks still fire on a good order --------------------
wipe
sql "
  UPDATE tbl_modules SET is_enabled=1 WHERE module_key IN ('notifications','notify_email');
  UPDATE tbl_modules SET settings=JSON_SET(COALESCE(settings,'{}'),
         '\$.test_mode',1,'\$.test_recipient','probe@example.com')
   WHERE module_key='notifications';
  DELETE FROM tbl_notification_recipients;
  DELETE FROM tbl_notification_rules;
  INSERT INTO tbl_notification_rules
    (event_key,channel,outlet_id,company_id,is_enabled,is_critical,escalate_after_minutes,del_status,created_at)
  VALUES ('order_placed','email',0,1,1,0,0,'Live',NOW());
  INSERT INTO tbl_notification_recipients (rule_id,recipient_type,recipient_value,escalation_order,del_status)
  SELECT id,'fixed','boss@example.com',0,'Live' FROM tbl_notification_rules;"
post_order OP-HOOK RC-HOOK > /dev/null
run check hooks_still_fire

# ---- and a REFUSED order must raise nothing -------------------------------
wipe; completed OP-TAKEN2 RC-C2 3000
sql "DELETE FROM tbl_notification_outbox;"
post_order OP-TAKEN2 RC-OTHER > /dev/null
run check refused_order_raises_nothing

# ---- adoption ------------------------------------------------------------
run adoptionShape

wipe
sql "UPDATE tbl_modules SET is_enabled=0, settings=NULL WHERE module_key LIKE 'notif%';
     DELETE FROM tbl_notification_recipients; DELETE FROM tbl_notification_rules;
     DELETE FROM tbl_sessions;"

echo "================================================"
echo "TOTAL: $PASS passed, $FAIL failed"
[ "$FAIL" -eq 0 ] || exit 1
