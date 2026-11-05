<?php
/* Fixtures for the order-write path suite. Local only, rexlio_scratch only.
     php fixtures.php session                -> a till session id, printed
     php fixtures.php order <no> <code>      -> the JSON the POS posts
   The session is a row in a throwaway local database; no password is involved
   and nothing here reaches any other host. */
$DB = 'rexlio_scratch';
$mode = isset($argv[1]) ? $argv[1] : '';

if ($mode === 'session') {
    $vars = array(
        'user_id' => 53, 'company_id' => 1, 'outlet_id' => 2, 'counter_id' => 3,
        'outlet_name' => 'Rockbell Lounge- Cloud9', 'full_name' => 'Order Path Probe',
        'role' => 'Admin', 'designation' => 'Cashier', 'function_access' => array(),
        'date_format' => 'd-m-Y', 'language_manifesto' => 'english',
        'pre_or_post_payment' => 2, '__ci_last_regenerate' => time(),
    );
    $packed = '';
    foreach ($vars as $k => $v) { $packed .= $k . '|' . serialize($v); }
    $alphabet = '0123456789abcdefghijklmnopqrstuv';   /* 32 chars: what Apache's PHP issues */
    $sid = '';
    for ($i = 0; $i < 32; $i++) { $sid .= $alphabet[random_int(0, 31)]; }
    $db = new mysqli('localhost', 'root', '', $DB);
    if ($db->connect_error) { fwrite(STDERR, $db->connect_error . "\n"); exit(1); }
    $db->query("DELETE FROM tbl_sessions");
    $st = $db->prepare("INSERT INTO tbl_sessions (id, ip_address, timestamp, data) VALUES (?, '127.0.0.1', ?, ?)");
    $now = time();
    $st->bind_param('sis', $sid, $now, $packed);
    $st->execute();
    $db->close();
    echo $sid;
    exit(0);
}

/* Every property the two endpoints actually read. A missing one does not fail
   politely - it lands a NULL in a NOT NULL column and the request 500s. */
$sale_no = isset($argv[2]) ? $argv[2] : 'OP-1';
$code    = isset($argv[3]) ? $argv[3] : '';
$price   = '1000';
$item = array(
    'menu_item_id' => 201, 'menu_id' => 201, 'food_menu_id' => 201, 'menu_name' => 'Probe Item',
    'qty' => 1, 'p_qty' => 1, 'menu_unit_price' => $price, 'menu_price' => $price,
    'menu_price_without_discount' => $price, 'menu_price_with_discount' => $price,
    'menu_combo_items' => '', 'modifiers_id' => '', 'modifiers_name' => '', 'modifiers_price' => '',
    'modifiers_mul_id' => '', 'modifier_vat' => 0,
    'item_discount_amount' => 0, 'item_discount_value' => 0, 'item_discount_type' => '',
    'menu_discount_value' => 0, 'discount_type' => '', 'item_vat' => 0, 'item_vat_id' => '',
    'item_vat_amount' => 0, 'is_free' => 0, 'item_note' => '', 'item_previous_id' => '',
    'item_cooking_status' => '', 'item_cooking_start_time' => NULL, 'item_cooking_done_time' => NULL,
    'menu_unit_id' => 1, 'menu_unit' => 'pcs', 'instruction' => '', 'is_ingredient' => 0,
    'kitchen_id' => 0, 'item_status' => '', 'sales_details_id' => '', 'item_type' => '',
    'menu_item_variant_id' => '', 'variant_name' => '', 'is_open_price' => 0,
);
$payments = array(array('payment_id' => 1, 'payment_name' => 'Cash', 'amount' => $price,
                        'currency_type' => 0, 'multi_currency' => '', 'multi_currency_rate' => 0,
                        'usage_point' => 0, 'loyalty_rate' => 0));
echo json_encode(array(
    'sale_no' => $sale_no, 'random_code' => $code,
    'customer_id' => 1, 'counter_id' => 3, 'waiter_id' => '',
    'customer_name' => 'Walk In', 'customer_address' => '', 'user_name' => 'Probe',
    'waiter_name' => '', 'date_time' => date('Y-m-d H:i:s'), 'order_time' => date('H:i:s'),
    'open_invoice_date_hidden' => date('Y-m-d'),
    'total_items_in_cart' => 1, 'sub_total' => $price, 'sub_total_with_discount' => $price,
    'sub_total_discount_amount' => 0, 'sub_total_discount_value' => 0, 'sub_total_discount_type' => '',
    'total_item_discount_amount' => 0, 'total_discount_amount' => 0, 'total_vat' => 0,
    'total_payable' => $price, 'paid_amount' => $price, 'due_amount' => 0,
    'hidden_given_amount' => $price, 'hidden_change_amount' => 0,
    'tips_amount' => 0, 'tips_amount_actual_charge' => 0,
    'delivery_charge' => 0, 'delivery_charge_actual_charge' => 0, 'delivery_partner_id' => '',
    'charge_type' => '', 'previous_due_tmp' => 0, 'token_number' => '1',
    'order_type' => 'Dine In', 'order_status' => 'Pending',
    'orders_table' => array(), 'orders_table_text' => 'Probe Table', 'table_id' => '',
    'price_tier' => '', 'rounding_amount_hidden' => 0,
    'payment_method_type' => 'Cash', 'payment_object' => json_encode(json_encode($payments)),
    'sale_vat_objects' => array(), 'zatca_invoice_value' => '',
    'split_sale_id' => '', 'is_merge' => '', 'ir_version' => '',
    'self_order_table_person' => '', 'self_order_table_id' => '',
    'is_multi_currency' => 0, 'multi_currency' => '', 'multi_currency_amount' => 0,
    'multi_currency_rate' => 0, 'send_sms_status' => 0, 'items' => array($item),
));
