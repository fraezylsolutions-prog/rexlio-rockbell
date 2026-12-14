<?php
/**
 * return  characters to HTML entities.
 * @return string
 * @param string
 */
function escape_output($string){
    if($string){
        return htmlentities($string, ENT_QUOTES, 'UTF-8');
    }else{
        return '';
    }
}
function getPlanText($text){
    if($text){
        $res = trim(str_replace( array( '\'', '"',',' , ';', '<', '>','(',')','{','}','[',']','$','%','#','/','@','&','?'), ' ', $text));
        $tmp_text = trim(preg_replace('/\s\s+/', ' ', str_replace("\n", " ", $res)));
        $final_txt = preg_replace("/[\n\r]/"," ",escape_output($tmp_text)); #remove new line from address
       return $final_txt;
    }else{
        return '';
    }
}
function checkH() {
    $spi = null;
    if ( defined( 'INPUT_SERVER' ) && filter_has_var( INPUT_SERVER, 'REMOTE_ADDR' ) ) {
        $spi = filter_input( INPUT_SERVER, 'REMOTE_ADDR', FILTER_VALIDATE_IP );
    } elseif ( defined( 'INPUT_ENV' ) && filter_has_var( INPUT_ENV, 'REMOTE_ADDR' ) ) {
        $spi = filter_input( INPUT_ENV, 'REMOTE_ADDR', FILTER_VALIDATE_IP );
    } elseif ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
        $spi = filter_var( $_SERVER['REMOTE_ADDR'], FILTER_VALIDATE_IP );
    }

    if ( empty( $spi ) ) {
        $spi = '127.0.0.1';
    }
    $data = empty( filter_var( $spi, FILTER_VALIDATE_IP, FILTER_FLAG_NO_RES_RANGE | FILTER_FLAG_NO_PRIV_RANGE ));
    return $data;
}

function checkHH() {
    $spi = null;
    if ( defined( 'INPUT_SERVER' ) && filter_has_var( INPUT_SERVER, 'REMOTE_ADDR' ) ) {
        $spi = filter_input( INPUT_SERVER, 'REMOTE_ADDR', FILTER_VALIDATE_IP );
    } elseif ( defined( 'INPUT_ENV' ) && filter_has_var( INPUT_ENV, 'REMOTE_ADDR' ) ) {
        $spi = filter_input( INPUT_ENV, 'REMOTE_ADDR', FILTER_VALIDATE_IP );
    } elseif ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
        $spi = filter_var( $_SERVER['REMOTE_ADDR'], FILTER_VALIDATE_IP );
    }

    if ( empty( $spi ) ) {
        $spi = '127.0.0.1';
    }
    $data = empty( filter_var( $spi, FILTER_VALIDATE_IP, FILTER_FLAG_NO_RES_RANGE | FILTER_FLAG_NO_PRIV_RANGE ));
    return $data!=1?$data:'';
}

function getTotalItem($sale_id) {
    $CI = & get_instance();
    $CI->db->select('sum(qty) as totalQty');
    $CI->db->from('tbl_sales_details');
    $CI->db->where('sales_id', $sale_id);
    $CI->db->where('del_status', 'Live');
    $query_result = $CI->db->get();
    $row = $query_result->row();
    if($row){
        return $row->totalQty;
    }else{
        return 0;
    }
}
function get_numb_with_zero($number){
    $numb = str_pad($number, 2, '0', STR_PAD_LEFT);
    return $numb;
}

function getRanking($amount) {
    $CI = & get_instance();
    $txt = "";
    if($amount>=0 && $amount<=50){
        $txt = "A";
    }
    else if($amount>50 && $amount<=80){
        $txt = "B";
    }
    else if($amount>80 && $amount<=100){
        $txt = "C";
    }

    return $txt;

}
function getTotalHour($out_time,$in_time){
    $time1 = $out_time;
    $time2 = $in_time;
    $array1 = explode(':', $time1);
    $array2 = explode(':', $time2);

    $minutes1 = ($array1[0] * 60.0 + $array1[1]);
    $minutes2 = ($array2[0] * 60.0 + $array2[1]);

    $total_min = $minutes1 - $minutes2;
    $total_tmp_hour = (int)($total_min/60);
    $total_tmp_hour_minus = ($total_min%60);

    //return $total_tmp_hour.".".$total_min_tmp;
    return $total_tmp_hour.".".get_numb_with_zero($total_tmp_hour_minus);

}
function getSplitTotalBill($id) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_sales');
    $CI->db->where('del_status', "Live");
    $CI->db->where('split_sale_id', $id);
    $main_row =  $CI->db->get()->result();
    return sizeof($main_row);

}

function getSaleDetails($sale_no) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_sales');
    $CI->db->where('del_status', "Live");
    $CI->db->where('sale_no', $sale_no);
    $main_row =  $CI->db->get()->row();
    return $main_row;

}
function getTotalSaleRows() {
    $CI = & get_instance();
    $CI->db->select('count(id) as total_row');
    $CI->db->from('tbl_sales');
    $CI->db->where('split_sale_id', Null);
    $main_row =  $CI->db->get()->row();
    return ($main_row->total_row);

}
function getExistFoodMenu($sale_id,$food_menu_id) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_sales_details');
    $CI->db->where('del_status', "Live");
    $CI->db->where('sales_id', $sale_id);
    $CI->db->where('food_menu_id', $food_menu_id);
    $main_row =  $CI->db->get()->row();
    return $main_row;

}
function getRandomCodeOne($length = 1) {
    $characters = 'abcdefghijklmnopqrstuvwxyz';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
function getRandomCodeTwoCapital($length = 2) {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
function getShortName() {
    $CI = & get_instance();
    $short_name = strtolower(substr($CI->session->userdata('full_name'),0, 1));
    if(!$short_name){
        $short_name = getRandomCodeOne(1);
    }
    return $short_name.(getRandomCodeTwoCapital(2));
}
function getShortCustomerName() {
    $CI = & get_instance();
    $short_name = strtolower(substr($CI->session->userdata('customer_name'),0, 1));
    if(!$short_name){
        $short_name = getRandomCodeOne(1);
    }
    return $short_name.(getRandomCodeTwoCapital(2));
}
function generateOtp($length = 6) {
    // Ensure the length is 6 (you can adjust the length parameter as needed)
    if ($length != 6) {
        $length = 6;
    }

    // Generate a random 6-digit number
    $otp = '';
    for ($i = 0; $i < $length; $i++) {
        $otp .= mt_rand(0, 9); // Appends a random digit (0-9)
    }

    return $otp;
}
function getExistFoodMenuModifier($sale_id,$food_menu_id) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_sales_details_modifiers');
    $CI->db->where('sales_id', $sale_id);
    $CI->db->where('food_menu_id', $food_menu_id);
    $main_row =  $CI->db->get()->result();
    return $main_row;

}
function getCustomerDue($customer_id) {
    $CI = & get_instance();
    $outlet_id = $CI->session->userdata('outlet_id');
    if($outlet_id){
        $customer_due = $CI->db->query("SELECT SUM(due_amount) as due FROM tbl_sales WHERE customer_id=$customer_id and outlet_id=$outlet_id and del_status='Live' and order_status='3'")->row();
        $customer_payment = $CI->db->query("SELECT SUM(amount) as amount FROM tbl_customer_due_receives WHERE customer_id=$customer_id and outlet_id=$outlet_id and del_status='Live'")->row();
    }else{
        $customer_due = $CI->db->query("SELECT SUM(due_amount) as due FROM tbl_sales WHERE customer_id=$customer_id and del_status='Live' and order_status='3'")->row();
        $customer_payment = $CI->db->query("SELECT SUM(amount) as amount FROM tbl_customer_due_receives WHERE customer_id=$customer_id  and del_status='Live'")->row();
    }
   
    $remaining_due = $customer_due->due - $customer_payment->amount;
    return $remaining_due;

}
/**
 * get Main Menu
 * @access
 * @return boolean
 * @param no
 */
function isServiceAccess($user_id='',$company_id='',$service_type='') {
    $CI = & get_instance();
    $company = getMainCompany();
    $service_type = str_rot13($service_type);
    $status = false;
    if($user_id==''){
        $user_id = $CI->session->userdata('user_id');
    }
    if($company_id==''){
        $company_id = $CI->session->userdata('company_id');
    }
    if($service_type && $service_type =="fTzfWnSWR" && str_rot13($company->languge_manifesto) =="fTzfWnSWIR" &&  file_exists(APPPATH.'controllers/Service.php')){
        $plugin = $result = $CI->db->query("SELECT * FROM tbl_plugins WHERE del_status='Live' AND bestoro='$service_type' AND active_status='Active'")->result();
        if($plugin){
            if($company_id==1 && $user_id==1){
                $status = true;
            }
        }
    }
    return $status;
}
/**
 * get Main Menu
 * @access
 * @return boolean
 * @param no
 */
function isFoodCourt($id='') {
    $company = getMainCompany();
    $status = false;
    if(isset($company->languagefcrt_manifesto) && str_rot13($company->languagefcrt_manifesto)=="fTzfWnSWIRSPeg"){
        $status = true;
    }
    return $status;
}
/**
 * get Main Menu
 * @access
 * @return boolean
 * @param no
 */
function getLabelForFoodCourt($str) {
    $company = getMainCompany();
    if(isset($company->languagefcrt_manifesto) && str_rot13($company->languagefcrt_manifesto)=="fTzfWnSWIRSPeg"){
        $str = "food_court";
    }
    return $str;
}

/**
 * get Main Menu
 * @access
 * @return boolean
 * @param no
 */
function isServiceAccessPlugin($user_id='',$company_id='',$service_type='') {
    $CI = & get_instance();
    $company = getMainCompany();
    $service_type = str_rot13($service_type);
    $status = false;
    if($company_id==''){
        $company_id = $CI->session->userdata('company_id');
    }
    if($service_type && $service_type =="fTzfWnSWR" && str_rot13($company->languge_manifesto) =="fTzfWnSWIR" &&  file_exists(APPPATH.'controllers/Service.php')){
        $plugin = $result = $CI->db->query("SELECT * FROM tbl_plugins WHERE del_status='Live' AND bestoro='$service_type' AND active_status='Active'")->row();
        if($plugin){
            if($company_id==1){
                $status = true;
            }
        }
    }
    return $status;

}

/**
 * get Main Menu
 * @access
 * @return boolean
 * @param no
 */
function isServiceAccessOnly($service_type='') {
    $company = getMainCompany();
    $CI = & get_instance();
    $status = false;
    $company_id = $CI->session->userdata("company_id");
    if($company_id==1 && $service_type && $service_type =="fTzfWnSWR" && str_rot13($company->languge_manifesto) =="fTzfWnSWIR" &&  file_exists(APPPATH.'controllers/Service.php')){
        return true;
    }else{
        $service_type = str_rot13($service_type);
        if($service_type && $service_type =="fTzfWnSWR" && str_rot13($company->languge_manifesto) =="fTzfWnSWIR" &&  file_exists(APPPATH.'controllers/Service.php')){
            $plugin = $result = $CI->db->query("SELECT * FROM tbl_plugins WHERE del_status='Live' AND bestoro='$service_type' AND active_status='Active'")->row();
            if(isset($plugin) && $plugin){
                $status = true;
            }
        }
    }
    return $status;
}
function getStatusOrdersItems($sale_id) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_kitchen_sales_details');
    $CI->db->where('sales_id', $sale_id);
    $CI->db->where('del_status', "Live");
    $main_row =  $CI->db->get()->result();
    return $main_row;
}
function getStatusOrders() {
    $CI = & get_instance();
    $outlet_id = $CI->session->userdata('outlet_id');

    $CI->db->select('tbl_kitchen_sales.id,order_type,tbl_kitchen_sales.sale_no,tbl_customers.name as customer_name');
    $CI->db->from('tbl_kitchen_sales');
    $CI->db->join('tbl_customers', 'tbl_customers.id = tbl_kitchen_sales.customer_id', 'left');
    $CI->db->where('tbl_kitchen_sales.del_status', "Live");
    $CI->db->where('tbl_kitchen_sales.is_pickup_sale', 1);
    $CI->db->where("tbl_kitchen_sales.is_accept", 1);
    $CI->db->where("tbl_kitchen_sales.is_kitchen", 1);
    $CI->db->where('tbl_kitchen_sales.outlet_id', $outlet_id);
    $results =  $CI->db->get()->result();
    foreach ($results as $ky=>$value){
        $items = getStatusOrdersItems($value->id);
        $new = 0;
        $inprogress = 0;
        $done = 0;
        foreach($items as $ky1=>$value1){
            if($value1->cooking_status=="New"){
                $new++;
            }else if($value1->cooking_status=="Done"){
                $done++;
            }else if($value1->cooking_status=="Started Cooking"){
                $inprogress++;
            }
        }
        $status = '';
        if($new==sizeof($items)){
            //all new red
            $status = '1';
        }else if($done==sizeof($items)){
            //all done green
            $status = '2';
        }else{
            //inprogress
            $status = '3';
        }

        $results[$ky]->status = $status;
    }
    return $results;
}
/**
 * get Main Menu
 * @access
 * @return boolean
 * @param no
 */
function isServiceAccessOnlyLogin($service_type='') {
    $CI = & get_instance();
    $company = getMainCompany();
    $status = false;
    $service_type = str_rot13($service_type);
    if($service_type && $service_type =="fTzfWnSWR" && str_rot13($company->languge_manifesto) =="fTzfWnSWIR" &&  file_exists(APPPATH.'controllers/Service.php')){
        $plugin = $result = $CI->db->query("SELECT * FROM tbl_plugins WHERE del_status='Live' AND bestoro='$service_type' AND active_status='Active'")->row();
        if(isset($plugin) && $plugin){
            $status = true;
        }
    }
    return $status;
}

/**
 * get Main Menu
 * @access
 * @return object
 * @param no
 */
function getLastSaleId() {
    $CI = & get_instance();
    $outlet_id = $CI->session->userdata('outlet_id');
    $CI->db->select('*');
    $CI->db->from('tbl_sales');
    $CI->db->where('outlet_id', $outlet_id);
    $CI->db->where('del_status', "Live");
    $CI->db->order_by('id desc');
    $last_row =   $CI->db->get()->row();
    return $last_row?$last_row->id:'';
}
function getParentNameOnly($id) {
    $CI = & get_instance();
    $food_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    return (isset($food_information->name) && $food_information->name?$food_information->name:'');
}
function getSaleDetailsBySaleNo($sale_no) {
    $CI = & get_instance();
    $user_information = $CI->db->query("SELECT * FROM tbl_sales where `sale_no`='$sale_no' AND del_status='Live'")->row();
    if(isset($user_information) && $user_information){
        return $user_information;
    }else{
        return false;
    }
}
 
function getKitchenItemDetails($sale_id,$food_menu_id) {
    $CI = & get_instance();
    $user_information = $CI->db->query("SELECT * FROM tbl_kitchen_sales_details where `food_menu_id`='$food_menu_id' AND `sales_id`='$sale_id' AND del_status='Live'")->row();
    if(isset($user_information) && $user_information){
        return $user_information;
    }else{
        return false;
    }
}
/**
 * return access module main name
 * @return string
 * @param int
 */
if (!function_exists('getMainModuleName')) {
    function getMainModuleName($id)
    {
        $CI = &get_instance();
        $CI->db->select("*");
        $CI->db->from("tbl_main_modules");
        $CI->db->where("id", $id);
        $result = $CI->db->get()->row();
        if ($result) {
            return ($result->name);
        } else {
            return '';
        }
    }
}
function getKitchenSaleDetailsBySaleNo($sale_no) {
    $CI = & get_instance();
    $user_information = $CI->db->query("SELECT * FROM tbl_kitchen_sales where `sale_no`='$sale_no' AND del_status='Live'")->row();

    if(isset($user_information) && $user_information){
        return $user_information;
    }else{
        return false;
    }
}
function getKitchenSaleDetailsBySaleNoWithDeleted($sale_no) {
    $CI = & get_instance();
    $user_information = $CI->db->query("SELECT * FROM tbl_kitchen_sales where `sale_no`='$sale_no' AND del_status='Live'")->row();

    if(isset($user_information) && $user_information){
        return $user_information;
    }else{
        return false;
    }
}
function getExistOrderInfo($sale_no) {
    $CI = & get_instance();
    $user_information = $CI->db->query("SELECT * FROM tbl_running_orders where `sale_no`='$sale_no' AND del_status='Live'")->row();

    if(isset($user_information) && $user_information){
        return $user_information;
    }else{
        return false;
    }
}

function getExistOrderInfoTable($sale_no,$table_id) {
    $CI = & get_instance();
    $user_information = $CI->db->query("SELECT * FROM tbl_running_order_tables where `sale_no`='$sale_no' AND `table_id`='$table_id' AND del_status='Live'")->row();

    if(isset($user_information) && $user_information){
        return $user_information;
    }else{
        return false;
    }
}
/**
 * get Main Menu
 * @access
 * @return object
 * @param no
 */
function returnSaleNo($id) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_sales');
    $CI->db->where('id', $id);
    $last_row =   $CI->db->get()->row();
    return $last_row?$last_row->sale_no:'';
}
function getSaleDetailsByCode($code) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_sales');
    $CI->db->where('random_code', $code);
    $CI->db->where('del_status', "Live");
    $last_row =   $CI->db->get()->row();
    return $last_row;
}
function checkExistItem($sale_id,$item_id,$row_counter) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_kitchen_sales_details');
    $CI->db->where('sales_id', $sale_id);
    $CI->db->where('food_menu_id', $item_id);
    $CI->db->where('del_status', "Live");
    $CI->db->limit(1, $row_counter);
    $selected_row =   $CI->db->get()->row();
    return $selected_row;
}
function checkExistItemModifer($sale_id,$item_id,$sales_details_id,$single_modifier_id) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_kitchen_sales_details_modifiers');
    $CI->db->where('sales_id', $sale_id);
    $CI->db->where('food_menu_id', $item_id);
    $CI->db->where('sales_details_id', $sales_details_id);
    $CI->db->where('modifier_id', $single_modifier_id);
    $selected_row =   $CI->db->get()->row();
    return $selected_row;
}
function getCustomerData($customer_id) {
    $CI = & get_instance();
    $information = $CI->db->query("SELECT * FROM tbl_customers where `id`='$customer_id'")->row();

    if($information){
        return $information;
    }else{
        return "";
    }
}
function getCustomerDataByEmail($email) {
    $CI = & get_instance();
    $information = $CI->db->query("SELECT * FROM tbl_customers where `email`='$email' AND del_status='Live'")->row();

    if($information){
        return $information;
    }else{
        return "";
    }
}
function getSaleText($id) {
    $CI = & get_instance();
    $txt = '';

    $CI->db->select("*");
    $CI->db->from("tbl_sales");
    $CI->db->where("id", $id);
    $sale =  $CI->db->get()->row();

    if(isset($sale) && $sale){
        $customer_info = getCustomerData($sale->customer_id);
        $txt.="Sale No: ".$sale->sale_no.", ";
        $txt.="Sale Date: ".date($CI->session->userdata('date_format'), strtotime($sale->sale_date)).", ";
        $txt.="Customer: ".(isset($customer_info) && $customer_info->name?$customer_info->name:'---')." - ".(isset($customer_info) && $customer_info->phone?$customer_info->phone:'').", ";

        if(isset($sale->vat) && $sale->vat){
            $txt.="VAT: ".$sale->vat.",";
        }
        if(isset($sale->total_discount_amount) && $sale->total_discount_amount){
            $txt.="Discount: ".$sale->total_discount_amount.", ";
        }
        if(isset($sale->delivery_charge) && $sale->delivery_charge){
            $txt.="Charge: ".$sale->delivery_charge.", ";
        }
        if(isset($sale->tips_amount) && $sale->tips_amount){
            $txt.="Tips: ".$sale->tips_amount.", ";
        }
        $txt.="Total Payable: ".$sale->total_payable;

        $CI->db->select("*");
        $CI->db->from("tbl_sales_details");
        $CI->db->where("sales_id", $id);
        $sale_items =  $CI->db->get()->result();

        if(isset($sale_items) && $sale_items){
            $txt.="<br><b>Items:</b><br>";
            foreach ($sale_items as $key1=>$value1){
                $txt.=$value1->menu_name."("."$value1->qty X $value1->menu_unit_price".")";
                if($value1->menu_combo_items  && $value1->menu_combo_items!='undefined'){
                    $txt.="=><b>Combo Items:</b>";
                    $txt.=$value1->menu_combo_items;
                }
                if($key1 < (sizeof($sale_items) -1)){
                    $txt.=", ";
                }

                $CI->db->select("tbl_sales_details_modifiers.*,tbl_modifiers.name");
                $CI->db->from('tbl_sales_details_modifiers');
                $CI->db->join('tbl_modifiers', 'tbl_modifiers.id = tbl_sales_details_modifiers.modifier_id', 'left');
                $CI->db->where("tbl_sales_details_modifiers.sales_id", $sale->id);
                $CI->db->where("tbl_sales_details_modifiers.sales_details_id", $value1->id);
                $CI->db->order_by('tbl_sales_details_modifiers.id', 'ASC');
                $result = $CI->db->get();
                $data_result = $result->result();
                if($data_result){
                    $txt.=", <b>&nbsp;&nbsp;Modifier:</b>";
                    foreach($data_result as $key11=>$single_modifier){
                        $txt.="&nbsp;&nbsp;".$single_modifier->name;
                        if($key11 < (sizeof($data_result) -1)){
                            $txt.=", ";
                        }
                    }
                }

            }
        }
    }

    return $txt;
}
function setDefaultTimezone(){
    $CI = & get_instance();
    $CI->db->select("zone_name");
    $CI->db->from('tbl_companies');
    $CI->db->where('del_status', "Live");
    $zoneName = $CI->db->get()->row();
    if ($zoneName)
        date_default_timezone_set($zoneName->zone_name);
}
function putAuditLog($user_id,$txt,$event,$date_time) {
    setDefaultTimezone();

    $CI = & get_instance();
    $outlet_id = $CI->session->userdata("outlet_id");
    $data['user_id'] = $user_id;
    $data['event_title'] = $event;
    $data['date_time'] = $date_time;
    $data['outlet_id'] = $outlet_id;
    $data['date'] = date('Y-m-d');
    $data['details'] = $txt;
    $CI->db->insert("tbl_audit_logs", $data);

}
/**
 * get Main Menu
 * @access
 * @return object
 * @param no
 */
function returnSessionLng() {
    $CI = & get_instance();
    $language = $CI->session->userdata('language');
    return isset($language) && $language?$language:'';
}
/**
 * get All By Custom Id
 * @access public
 * @return boolean
 * @param int
 * @param string
 * @param string
 * @param string
 */
function getAllByCustomId($id,$filed,$tbl,$order=''){
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from($tbl);
    $CI->db->where($filed,$id);
    if($order!=''){
        $CI->db->order_by('id',$order);
    }
    $CI->db->where("del_status", 'Live');
    $result = $CI->db->get();

    if($result != false){
        return $result->result();
    }else{
        return false;
    }
}
/**
 * get Language Manifesto
 * @access public
 * @return array
 * @param no
 */
function getLanguageManifesto(){
    $CI = & get_instance();
    $language_manifesto = $CI->session->userdata('language_manifesto');
    if(isset($language_manifesto) && $language_manifesto){
        $outlet_id = $CI->session->userdata('outlet_id');
        if ($language_manifesto !== null) {
            if (str_rot13($language_manifesto) == "eriutoeri") {
                return [$language_manifesto, "Outlet/outlets"];
            } else if (str_rot13($language_manifesto) == "fgjgldkfg") {
                return [$language_manifesto, "Outlet/addEditOutlet/".$outlet_id];
            }
            return ['',''];
        } else {
            // Handle the case where $language_manifesto is null
            return ['',''];

        }
    }else{
        return ['',''];
    }

}

//SELECT * from sma_sales  desc limit 1
function paymentSetting() {
    $CI = & get_instance();
    $company_id = 1;
    $CI->db->select("*");
    $CI->db->from("tbl_companies");
    $CI->db->where("id", $company_id);
    $result = $CI->db->get()->row();
    return json_decode($result->payment_settings);

}

//SELECT * from sma_sales  desc limit 1
function getCustomURL() {
    $CI = & get_instance();
    $company_id = 1;
    $CI->db->select("*");
    $CI->db->from("tbl_companies");
    $CI->db->where("id", $company_id);
    $result = $CI->db->get()->row();
    return $result;

}
/**
 * get Company Info
 * @access public
 * @return object
 * @param no
 */
/* PERF: the company row is read by dozens of formatting helpers (getAmtP,
   precision, currency, tax...), several times per menu item. The POS page
   called it 1,247 times for 193 items. It is static for the life of a
   request, so read each id once and hand back the same object. Writers to
   tbl_companies must call irForgetCompanyInfo() if they re-read in the same
   request (the only writer, Authentication::checkInn, does not re-read). */
function irCompanyInfoCached($company_id){
    static $cache = array();
    $CI = & get_instance();
    $key = (string) $company_id;
    if(func_num_args() > 1){
        $cache = array();
        return NULL;
    }
    if(!array_key_exists($key, $cache)){
        $CI->db->select("*");
        $CI->db->from("tbl_companies");
        $CI->db->where("id", $company_id);
        $cache[$key] = $CI->db->get()->row();
    }
    return $cache[$key];
}
function irForgetCompanyInfo(){
    irCompanyInfoCached(0, TRUE);
}
function getCompanyInfo($company_id = '') {
    $CI = & get_instance();
    if(!$company_id){
        $company_id = $CI->session->userdata('company_id');
        if(!$company_id){
            $company_id = 1;
        }
    }
    return irCompanyInfoCached($company_id);
}

/**
 * get Company Info
 * @access public
 * @return object
 * @param no
 */
function findCompanyEmalByCompanyId($company_id) {
    $CI = & get_instance();
    $CI->db->select("email_address, full_name");
    $CI->db->from("tbl_users");
    $CI->db->where("company_id", $company_id);
    $result =  $CI->db->get()->row();
    if($result){
        return $result;
    }else{
        return false;
    }
}
function get_customer_details($phone,$password) {
    $CI = & get_instance();
    $CI->db->select("*");
    $CI->db->from("tbl_customers");
    $CI->db->where("phone", $phone);
    $CI->db->where("password_online_user", md5($password));
    $CI->db->where("del_status", "Live");
    return $CI->db->get()->row();
}
function customerDetailsByPhone($phone) {
    $CI = & get_instance();
    $CI->db->select("*");
    $CI->db->from("tbl_customers");
    $CI->db->where("phone", $phone);
    $CI->db->where("del_status", "Live");
    return $CI->db->get()->row();
}
/**
 * get Company Info
 * @access public
 * @return object
 * @param no
 */
function getCompanyInfoById($company_id='') {
    $CI = & get_instance();
    if($company_id==''){
        $company_id = $CI->session->userdata('company_id');
    }
    return irCompanyInfoCached($company_id);
}
/**
 * get first outlet Info
 * @access public
 * @return object
 * @param no
 */
function getFirstOutletByCompany($company_id='') {
    $CI = & get_instance();
    if($company_id==''){
        $company_id = $CI->session->userdata('company_id');
    }
    $CI->db->select("*");
    $CI->db->from("tbl_outlets");
    $CI->db->where("id", $company_id);
    return $CI->db->get()->row();
}
/**
 * get first outlet Info
 * @access public
 * @return object
 * @param no
 */
function getFirstUserByCompany($company_id='') {
    $CI = & get_instance();
    $CI->db->select("*");
    $CI->db->from("tbl_users");
    $CI->db->where("company_id", $company_id);
    $CI->db->order_by('id', 'ASC');
    $CI->db->limit(1);
    return $CI->db->get()->row();
}
/**
 * get return percentage value
 * @access public
 * @return object
 * @param no
 */
function getPercentageValue($percentage,$total) {
    $tmp = explode('%',$percentage);
    if(isset($tmp[1])){
        $total_amount  = ($tmp[0]*$total)/100;
        return $total_amount;
    }else{
        return isset($tmp[0]) && $tmp[0]?$tmp[0]:0;
    }
}
function getPlanTextOrP($percentage) {
    $tmp = explode('%',$percentage);
    if(isset($tmp[1])){
        $total_amount  = $percentage;
        return $total_amount;
    }else{
        return isset($tmp[0]) && $tmp[0]?getAmt($tmp[0]):getAmt(0);
    }
}
/**
 * get Company Info
 * @access public
 * @return object
 * @param no
 */
function getPricingPlan() {
    $CI = & get_instance();
    $CI->db->select("*");
    $CI->db->from("tbl_pricing_plans");
    $CI->db->order_by('id', 'ASC');
    $CI->db->where("del_status", 'Live');
    return $CI->db->get()->result();
}

/**
 *  get dynamically domain name and return
 * @return string
 * @param string
 */
function getDomain($url){
    $pieces = parse_url($url);
    $domain = isset($pieces['host']) ? $pieces['host'] : '';
    if(preg_match('/(?P<domain>[a-z0-9][a-z0-9\-]{1,63}\.[a-z\.]{2,6})$/i', $domain, $regs)){
        $tmp = explode('.',$regs['domain']);
        return ucfirstcustom($tmp[0]);
    }
    return FALSE;
}
/**
 *  get dynamically domain name and return
 * @return string
 * @param string
 */
function getIPv4WithFormat($ipv_address){
    $ipv_address = (isset($_SERVER["HTTPS"]) ? "https://" : "http://").$ipv_address."/";
    return $ipv_address;
}
/**
 * send_email
 * @access public
 * @return boolean
 * @param string
 * @param string
 * @param string
 * @param string
 * @param string
 */
function sendEmailOnly($txt,$to_email,$attached='',$sender_email='',$subject=''){
    $company = getMainCompany();
    $smtEmail = isset($company->email_settings) && $company->email_settings?json_decode($company->email_settings):'';
    $domain_name = ''.getDomain(base_url()).'';
    $username = $smtEmail->user_name;
    $password = $smtEmail->password;
    if($smtEmail->enable_status==1){
        $CI = &get_instance();
        // Load PHPMailer library
        $CI->load->library('phpmailer_lib');

        // PHPMailer object
        $mail = $CI->phpmailer_lib->load();

        // SMTP configuration
        $mail->isSMTP();
        $mail->Host     = $smtEmail->host_name;
        $mail->SMTPAuth = true;
        $mail->Username = $smtEmail->user_name;
        $mail->Password = $password;
        $mail->SMTPSecure = 'ssl';
        $mail->Port = $smtEmail->port_address;

        $mail->setFrom($username, $domain_name);
        $mail->addReplyTo($username, $domain_name);
        // Add a recipient
        $mail->addAddress($to_email);
        // Email subject
        $mail->Subject = $subject;
        // Set email format to HTML
        $mail->isHTML(true);
        // Email body content
        $mail->Body = $txt;
        if($attached!=''){
            $mail->AddAttachment($attached);
        }
        // Send email
        if(!$mail->send()){
            return false;
        }else{
            return true;
        }
    }
    return true;
}
function sendEmailOnlyOld($txt,$to_email,$attached='',$sender_email='',$subject=''){
    $company = getMainCompany();
    $smtEmail = isset($company->email_settings) && $company->email_settings?json_decode($company->email_settings):'';
    $domain_name = ''.getDomain(base_url()).'';
    if(isset($smtEmail->enable_status) && $smtEmail->enable_status==1){
        $CI = &get_instance();
        $config = Array(
            'protocol' => 'smtp',
            'smtp_host' => ''.$smtEmail->host_name.'',
            'smtp_port' => ''.$smtEmail->port_address.'',
            'smtp_user' => ''.$smtEmail->user_name.'',
            'smtp_pass' => ''.$smtEmail->password.'',
            'mailtype'  => 'html',
            'charset'   => 'iso-8859-1'
        );
        $CI->load->library('email', $config);
        $CI->email->set_newline("\r\n");
        $CI->email->set_mailtype("html");
        $CI->email->from($domain_name, $domain_name);
        $CI->email->to($to_email, $sender_email);
        $CI->email->subject($subject);
        $CI->email->message($txt);
        //send mail
        if($attached!=''){
            $CI->email->attach($attached);
        }
        $CI->email->send();
    }

    return true;
}
/**
 * get Company Info
 * @access public
 * @return object
 * @param no
 */
function getMainCompany() {
    return irCompanyInfoCached(1);
}

if(! function_exists('product_name')) {
    function product_name($name, $size = 0) {
        if (!$size) { $size = 42; }
        return character_limiter($name, ($size-5));
    }
}

if(! function_exists('drawLine')) {
    function drawLine($size) {
        $line = '';
        for ($i = 1; $i <= $size; $i++) {
            $line .= '-';
        }
        return $line."\n";
    }
}

if(! function_exists('printLine')) {
    function printLine($str, $size, $sep = ":", $space = NULL) {
        $size = $space ? $space : $size;
        $lenght = strlen($str);
        list($first, $second) = explode(":", $str, 2);
        $line = $first . ($sep == ":" ? $sep : '');
        for ($i = 1; $i < ($size - $lenght); $i++) {
            $line .= ' ';
        }
        $line .= ($sep != ":" ? $sep : '') . $second;
        return $line;
    }
}

if(! function_exists('printText')) {
    function printText($text, $size) {
        $line = wordwrap($text, $size, "\\n");
        return $line;
    }
}
if(! function_exists('getPlanData')) {
    function getPlanData($str) {
        $str = $installation_url = str_replace('<br>',' ',str_replace('<span>','',str_replace('','',str_replace('</span>','',$str))));
       return $str;
    }
}

if(! function_exists('taxLine')) {
    function taxLine($name, $code, $qty, $amt, $tax, $size) {
        return printLine(printLine(printLine(printLine($name . ':' . $code, 16, '') . ':' . $qty, 22, '') . ':' . $amt, 33, '') . ':' . $tax, $size, '');
    }
}

if ( ! function_exists('character_limiter')) {
    function character_limiter($str, $n = 500, $end_char = '&#8230;') {
        if (mb_strlen($str) < $n) {
            return $str;
        }
        $str = preg_replace('/ {2,}/', ' ', str_replace(array("\r", "\n", "\t", "\x0B", "\x0C"), ' ', $str));
        if (mb_strlen($str) <= $n) {
            return $str;
        }

        $out = '';
        foreach (explode(' ', trim($str)) as $val) {
            $out .= $val.' ';
            if (mb_strlen($out) >= $n) {
                $out = trim($out);
                return (mb_strlen($out) === mb_strlen($str)) ? $out : $out.$end_char;
            }
        }
    }
}

if ( ! function_exists('word_wrap')) {
    function word_wrap($str, $charlim = 76) {
        is_numeric($charlim) OR $charlim = 76;
        $str = preg_replace('| +|', ' ', $str);
        if (strpos($str, "\r") !== FALSE) {
            $str = str_replace(array("\r\n", "\r"), "\n", $str);
        }
        $unwrap = array();
        if (preg_match_all('|\{unwrap\}(.+?)\{/unwrap\}|s', $str, $matches)) {
            for ($i = 0, $c = count($matches[0]); $i < $c; $i++)
            {
                $unwrap[] = $matches[1][$i];
                $str = str_replace($matches[0][$i], '{{unwrapped'.$i.'}}', $str);
            }
        }

        $str = wordwrap($str, $charlim, "\n", FALSE);
        $output = '';
        foreach (explode("\n", $str) as $line) {
            if (mb_strlen($line) <= $charlim) {
                $output .= $line."\n";
                continue;
            }
            $temp = '';
            while (mb_strlen($line) > $charlim) {
                if (preg_match('!\[url.+\]|://|www\.!', $line)) {
                    break;
                }
                $temp .= mb_substr($line, 0, $charlim - 1);
                $line = mb_substr($line, $charlim - 1);
            }
            if ($temp !== '') {
                $output .= $temp."\n".$line."\n";
            } else {
                $output .= $line."\n";
            }
        }

        if (count($unwrap) > 0) {
            foreach ($unwrap as $key => $val) {
                $output = str_replace('{{unwrapped'.$key.'}}', $val, $output);
            }
        }

        return $output;
    }
}


/**
 * return printer info
 * @access public
 * @return object
 * @param int
 */
function getPrinterInfo($id) {
    $CI = & get_instance();
    $CI->db->select("*");
    $CI->db->from("tbl_printers");
    $CI->db->where("id", $id);
    $CI->db->order_by("id", "DESC");
    return $CI->db->get()->row();
}
/**
 * get All Outlet By Assign User
 * @access public
 * @return object
 * @param no
 */
function getAllOutlestByAssign() {
    $CI = & get_instance();
    $role = $CI->session->userdata('role');
    $company_id = $CI->session->userdata('company_id');
    $user_id = $CI->session->userdata('user_id');
    $outlets = $CI->session->userdata('session_outlets');

    $language_manifesto = $CI->session->userdata('language_manifesto');
    if(str_rot13($language_manifesto)!="eriutoeri"):
        $outlets = 1;
    endif;

    if(isFoodCourt()){
        $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE del_status='Live'")->result();
        return $result;
    }
    if($company_id==1 && $user_id==1){
        $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE company_id='$company_id' AND del_status='Live'")->result();
    }else{
        if($role=="Admin"){
            $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE FIND_IN_SET(`company_id`, '$company_id') AND del_status='Live'")->result();
        }else{
            $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE FIND_IN_SET(`id`, '$outlets') AND del_status='Live'")->result();
        }

    }

    if(str_rot13($language_manifesto)!="eriutoeri"):
        $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE del_status='Live' AND id=1")->result();
    endif;

    return $result;
}
function getAllOutlestByAssignAll() {
    $CI = & get_instance();
    $role = $CI->session->userdata('role');
    $company_id = $CI->session->userdata('company_id');
    $user_id = $CI->session->userdata('user_id');
    $outlets = $CI->session->userdata('session_outlets');

    $language_manifesto = $CI->session->userdata('language_manifesto');
    if(str_rot13($language_manifesto)!="eriutoeri"):
        $outlets = 1;
    endif;
    
    $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE company_id='$company_id' AND del_status='Live'")->result();

    if(str_rot13($language_manifesto)!="eriutoeri"):
        $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE del_status='Live' AND id=1")->result();
    endif;

    return $result;
}
function getAllOutlestByAssignFront() {
    $CI = & get_instance(); 
    $company_id = 1;
    $compnay = getMainCompany();
    $language_manifesto = $compnay->language_manifesto;
 

    if(isFoodCourt()){
        $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE del_status='Live'")->result();
        return $result;
    }
    
    $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE company_id='$company_id' AND del_status='Live'")->result();
    
    if(str_rot13($language_manifesto)!="eriutoeri"):
        $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE del_status='Live' AND id=1")->result();
    endif;
  
    return $result;
}
/**
 * get All Outlet By Assign User
 * @access public
 * @return object
 * @param no
 */
function getAllOutlestByAssignFood() {
    $CI = & get_instance();
    $result = $CI->db->query("SELECT * FROM tbl_outlets WHERE del_status='Live'")->result();
    return $result;
}
/**
 * get Total Lanuage Manifesto
 * @access public
 * @return array
 * @param no
 */
function getTotalLanuageManifesto(){
    $CI = & get_instance();
    $company_id = $CI->session->userdata('company_id');
    $company = $CI->db->query("SELECT * FROM tbl_companies WHERE del_status='Live'")->row();
    $outlet_info1 = $CI->db->query("SELECT * FROM tbl_outlets WHERE del_status='Live'AND company_id='$company_id'")->result();

    if(str_rot13($company->language_manifesto)=="eriutoeri"){
        $return_menu = "Outlet/outlets";
    }else if(str_rot13($company->language_manifesto)=="fgjgldkfg"){
        $outlet_info = $CI->db->query("SELECT * FROM tbl_outlets WHERE del_status='Live'")->row();
        $return_menu = "Outlet/addEditOutlet/".(isset($outlet_info->id) && $outlet_info->id?$outlet_info->id:'');
    }
    return [$company->language_manifesto,sizeof($outlet_info1),$return_menu,$company->outlet_qty];
}
/**
 * get Outlets
 * @access public
 * @return string
 * @param string
 */
function getOutlets($outlets){
    $CI = & get_instance();
    $outlet_info1 = $CI->db->query("SELECT * FROM tbl_outlets WHERE FIND_IN_SET(`id`, '$outlets') AND del_status='Live'")->result();
    $outlet_names = '';
    if($outlet_info1){
        foreach ($outlet_info1 as $key=>$name){
            $outlet_names.= $name->outlet_name;
            if($key < (sizeof($outlet_info1) -1)){
                $outlet_names.=", ";
            }
        }
    }

    return $outlet_names;
}
function getKitchens($kitchens){
    $CI = & get_instance();
    $outlet_info1 = $CI->db->query("SELECT * FROM tbl_kitchens WHERE FIND_IN_SET(`id`, '$kitchens') AND del_status='Live'")->result();
    $outlet_names = '';
    if($outlet_info1){
        foreach ($outlet_info1 as $key=>$name){
            $outlet_names.= $name->name;
            if($key < (sizeof($outlet_info1) -1)){
                $outlet_names.=", ";
            }
        }
    }

    return $outlet_names;
}
/**
 * get Outlet Name By Id
 * @access public
 * @return string
 * @param int
 */
function getOutletNameById($outlet_id){
    $CI = & get_instance();
    $outlet_info1 = $CI->db->query("SELECT * FROM tbl_outlets WHERE id='$outlet_id' AND del_status='Live'")->row();
    if($outlet_info1){
        return $outlet_info1->outlet_name;
    }else{
        return "";
    }
}
function getRole($role_id){
    $CI = & get_instance();
    $outlet_info1 = $CI->db->query("SELECT * FROM tbl_roles WHERE id='$role_id' AND del_status='Live'")->row();
    if($outlet_info1){
        return $outlet_info1->role_name;
    }else{
        return "";
    }
}
/**
 * total Users
 * @access public
 * @return int
 * @param int
 */
function totalUsers($company_id) {
    $CI = & get_instance();
    $total_users = $CI->db->query("SELECT * FROM tbl_users where `company_id`='$company_id'")->num_rows();
    return $total_users;
}

function getRunningOrders($user_id) {
    $CI = & get_instance();
    $total_users = $CI->db->query("SELECT * FROM tbl_running_orders where `user_id`='$user_id'")->result();
    return $total_users;
}

function get_all_running_order_for_new_pc($user_id) {
    $CI = & get_instance();
    $sale_no_all = escape_output($_POST['sale_no_all']);
    $company_id = $CI->session->userdata('company_id');
    $outlet_id = $CI->session->userdata('outlet_id');
    $total_users = $CI->db->query("SELECT id,sale_no,self_order_content FROM tbl_kitchen_sales where Not FIND_IN_SET(`sale_no`, '$sale_no_all') AND `user_id`='$user_id' AND is_accept=1 AND company_id='$company_id' AND outlet_id='$outlet_id' AND del_status='Live'")->result();
    return $total_users;
}

function getOrderReceivingId($id) {
    $CI = & get_instance();
    $data = $CI->db->query("SELECT * FROM tbl_users where `id`='$id'")->row();
    return isset($data->order_receiving_id) && $data->order_receiving_id?$data->order_receiving_id:'';
}
function getOrderReceivingIdAdmin() {
    $CI = & get_instance();
    $company_id = $CI->session->userdata('company_id');
    $data = $CI->db->query("SELECT * FROM tbl_users where `company_id`='$company_id' AND `role`='Admin' AND del_status='Live'")->row();
    return isset($data->id) && $data->id?$data->id:'';
}
function getOnlineSelfOrderReceivingId($id) {
    $CI = & get_instance();
    $data = $CI->db->query("SELECT * FROM tbl_outlets where `id`='$id'")->row();
    return isset($data->online_self_order_receiving_id) && $data->online_self_order_receiving_id?$data->online_self_order_receiving_id:'';
}
function getOnlineOrderReceivingId($id) {
    $CI = & get_instance();
    $data = $CI->db->query("SELECT * FROM tbl_outlets where `id`='$id'")->row();
    return isset($data->online_order_receiving_id) && $data->online_order_receiving_id?$data->online_order_receiving_id:'';
}
function getReservationOrderReceivingId($id) {
    $CI = & get_instance();
    $data = $CI->db->query("SELECT * FROM tbl_outlets where `id`='$id'")->row();
    return isset($data->reservation_order_receiving_id) && $data->reservation_order_receiving_id?$data->reservation_order_receiving_id:'';
}

function getTotalFoodMenu($category_id) {
    $CI = & get_instance();
    $company_id = $CI->session->userdata('company_id');
    $CI = & get_instance();
    $CI->db->select('count(id) as total_item');
    $CI->db->from('tbl_food_menus');
    $CI->db->where('category_id', $category_id);
    $CI->db->where('company_id', $company_id);
    $CI->db->where('parent_id', '0');
    $CI->db->where('del_status', 'Live');
    $query_result = $CI->db->get();
    $row = $query_result->row();
    if($row){
        return $row->total_item;
    }else{
        return 0;
    }
}
/**
 * get White Label for setting info
 * @access public
 * @return object
 * @param no
 */
function getWhiteLabel() {
    $company_info = getMainCompany();
    $getWhiteLabel = json_decode(isset($company_info->white_label) && $company_info->white_label?$company_info->white_label:'');
    return $getWhiteLabel;
}
/**
 * return food menu id for outlet
 * @access public
 * @return string
 * @param no
 */
function getFMIds($outlet_id) {
    $CI = & get_instance();
    $getCompanyInfo = getCompanyInfo();
    $company_id = $CI->session->userdata('company_id');
    $language_manifesto = $getCompanyInfo->language_manifesto;
    if(str_rot13($language_manifesto)=="fgjgldkfg"){
        $CI->db->select("id");
        $CI->db->from("tbl_food_menus");
        $CI->db->where("company_id",$company_id);
        $CI->db->where("del_status","Live");
        $result = $CI->db->get()->result();
        $main_arr = '';
        if(isset($result) && $result){
            foreach ($result as $keys=>$value){
                $main_arr.=$value->id;
                if($keys < (sizeof($result)) -1){
                    $main_arr.=",";
                }
            }
        }
        return $main_arr;
    }else{
        $CI->db->select("*");
        $CI->db->from("tbl_outlets");
        $CI->db->where("id",$outlet_id);
        $CI->db->where("del_status","Live");
        $result = $CI->db->get()->row();
    
        if(isset($result)&& $result){
            return $result->food_menus;
        }else{
            $CI->db->select("id");
            $CI->db->from("tbl_food_menus");
            $CI->db->where("company_id",$company_id);
            $CI->db->where("del_status","Live");
            $result = $CI->db->get()->result();
            $main_arr = '';
            if(isset($result) && $result){
                foreach ($result as $keys=>$value){
                    $main_arr.=$value->id;
                    if($keys < (sizeof($result)) -1){
                        $main_arr.=",";
                    }
                }
            }
            return $main_arr;
        }
    }

}
/**
 * return food menu id for outlet
 * @access public
 * @return string
 * @param no
 */
function getFMIdsOutlet($outlet_id) {
    $CI = & get_instance();
    $company_id = $CI->session->userdata('company_id');
    $language_manifesto = $CI->session->userdata('language_manifesto');
    if(str_rot13($language_manifesto)=="fgjgldkfg"){
        $CI->db->select("id");
        $CI->db->from("tbl_food_menus");
        $CI->db->where("company_id",$company_id);
        $CI->db->where("del_status","Live");
        $result = $CI->db->get()->result();
        $main_arr = '';
        if(isset($result) && $result){
            foreach ($result as $keys=>$value){
                $main_arr.=$value->id;
                if($keys < (sizeof($result)) -1){
                    $main_arr.=",";
                }
            }
        }
        return $main_arr;
    }else{
        $CI->db->select("*");
        $CI->db->from("tbl_outlets");
        $CI->db->where("id",$outlet_id);
        $CI->db->where("del_status","Live");
        $result = $CI->db->get()->row();
      
        if(isset($result)&& $result){
            return $result->food_menus;
        }else{
            $CI->db->select("id");
            $CI->db->from("tbl_food_menus");
            $CI->db->where("company_id",$company_id);
            $CI->db->where("del_status","Live");
            $result = $CI->db->get()->result();
            $main_arr = '';
            if(isset($result) && $result){
                foreach ($result as $keys=>$value){
                    $main_arr.=$value->id;
                    if($keys < (sizeof($result)) -1){
                        $main_arr.=",";
                    }
                }
            }
            return $main_arr;
        }
    }

}
function updatePrice($company_id,$item_id,$price,$sale_price_take_away,$delivery_prices,$sale_price_delivery){
    $CI = & get_instance();
    $outlet_info1 = $CI->db->query("SELECT * FROM tbl_outlets WHERE company_id='$company_id' AND del_status='Live'")->result();
    if(isset($outlet_info1) && $outlet_info1){
        foreach ($outlet_info1 as $outlet_key=>$outlet){
            $food_menus = ($outlet->food_menus);
            $foods_prices = json_decode($outlet->food_menu_prices);
            $delivery_price = json_decode($outlet->delivery_price);

            $data_price_array = array();
            $data_delivery_price_array = array();
            $available_counter = 1;
            foreach ($foods_prices as $key=>$value){
                $key_id = explode("tmp",$key);
                if(($key_id[1]==$item_id)){
                    $data_price_array[$key] = $price."||".$sale_price_take_away."||".$sale_price_delivery;
                    $available_counter++;
                }else{
                    $data_price_array[$key] = $value;
                }
            }
            if($available_counter==1){
                $index_name = "tmp".$item_id;
                $data_price_array[$index_name] = $price."||".$sale_price_take_away."||".$sale_price_delivery;
            }


            $available_counter = 1;
            foreach ($delivery_price as $key=>$value){
                $key_id = explode("index_",$key);
                if(($key_id[1]==$item_id)){
                    $data_delivery_price_array[$key] = $delivery_prices;
                    $available_counter++;
                }else{
                    $data_delivery_price_array[$key] = $value;
                }
            }
            if($available_counter==1){
                $food_menus = "$food_menus".",".$item_id;
                $index_name = "index_".$item_id;
                $data_delivery_price_array[$index_name] = $delivery_prices;
            }
            $data_u = array();
            $data_u['food_menu_prices'] = json_encode($data_price_array);
            $data_u['delivery_price'] = json_encode($data_delivery_price_array);
            $data_u['food_menus'] = $food_menus;
            $CI->db->where('id', $outlet->id);
            $CI->db->update("tbl_outlets", $data_u);
        }
    }else{
        return "";
    }
}
/**
 * is LMni
 * @access public
 * @return boolean
 * @param no
 */
function isLMni() {
    $data_c = getLanguageManifesto();
    if(isFoodCourt()){
        $CI = & get_instance();
        $company_id = $CI->session->userdata('company_id');
        if($company_id==1){
            return true;
        }
    }
    if(str_rot13($data_c[0])=="eriutoeri"){
        return true;
    }else{
        return false;
    }
}
/**
 * get FM Id Dashboard
 * @access public
 * @return string
 * @param int
 */
function getFMIdDashboard($outlet_id) {
    $CI = & get_instance();
    $CI->db->select("*");
    $CI->db->from("tbl_outlets");
    $CI->db->where("id",$outlet_id);
    $CI->db->where("del_status","Live");
    $result = $CI->db->get()->row();
    return $result->food_menus;
}
/**
 * user Name
 * @access public
 * @return string
 * @param int
 */
function userName($user_id) {
    $CI = & get_instance();
    $user_information = $CI->db->query("SELECT * FROM tbl_users where `id`='$user_id'")->row();
    return isset($user_information->full_name) && $user_information->full_name?$user_information->full_name:'';
}
function getCounterName($counter_id) {
    $CI = & get_instance();
    $user_information = $CI->db->query("SELECT * FROM tbl_counters where `id`='$counter_id'")->row();
    return isset($user_information->name) && $user_information->name?$user_information->name:'';
}
function getExpenseItemName($user_id) {
    $CI = & get_instance();
    $user_information = $CI->db->query("SELECT * FROM tbl_expense_items where `id`='$user_id'")->row();
    return isset($user_information->name) && $user_information->name?$user_information->name:'';
}
/**
 * get Customer Name
 * @access public
 * @return string
 * @param int
 */
function getCustomerName($customer_id) {
    $CI = & get_instance();
    $information = $CI->db->query("SELECT * FROM tbl_customers where `id`='$customer_id'")->row();
    return isset($information->name) && $information->name?$information->name:'';
}
function getCustomerAddress($customer_id) {
    $CI = & get_instance();
    $information = $CI->db->query("SELECT * FROM tbl_customers where `id`='$customer_id'")->row();
    return isset($information->address) && $information->address?$information->address:'';
}
function getCustomerGST($customer_id) {
    $CI = & get_instance();
    $information = $CI->db->query("SELECT * FROM tbl_customers where `id`='$customer_id'")->row();
    return isset($information->gst_number) && $information->gst_number?$information->gst_number:'';
}
function getCustomerTaxNumber($customer_id) {
    $CI = & get_instance();
    $information = $CI->db->query("SELECT tax_number FROM tbl_customers where `id`='$customer_id'")->row();
    return isset($information->tax_number) && $information->tax_number?$information->tax_number:'';
}
/**
 * get Order Type
 * @access public
 * @return string
 * @param int
 */
function getOrderType($order_type_id) {
    if ($order_type_id == 1) {
        return "Regular";
    }elseif ($order_type_id == 2) {
        return "Outlet";
    }elseif ($order_type_id == 3) {
        return "Delivery";
    }
}
function getAssetsPath($str='') {
    return str_replace('www.','',str_replace('https://','',str_replace('','',str_replace('http://','',$str))));
}
/**
 * get Table Name
 * @access public
 * @return string
 * @param int
 */
function getTableName($table_id) {
    $CI = & get_instance();
    $information = $CI->db->query("SELECT * FROM tbl_tables where `id`='$table_id'")->row();
    return isset($information->name) && $information->name?$information->name:'';
}
/**
 * get area Name
 * @access public
 * @return string
 * @param int
 */
function getAreaName($id='') {
    if($id==''){
        return $id;
    }
    $CI = & get_instance();
    $information = $CI->db->query("SELECT * FROM tbl_areas where `id`='$id'")->row();
    return isset($information->area_name) && $information->area_name?$information->area_name:'';
}
/**
 * get Consumption ID
 * @access public
 * @return string
 * @param int
 */
function getConsumptionID($id) {
    $CI = & get_instance();
    $selectRow = $CI->db->query("SELECT * FROM tbl_sale_consumptions where `sale_id`='$id'")->row();
    if (!empty($selectRow)) {
        return $selectRow->id;
    } else {
        return '0';
    }
}
/**
 * vat Name
 * @access public
 * @return string
 * @param int
 */
function vatName($id){
    $CI = & get_instance();
    $expense_item_information = $CI->db->query("SELECT * FROM tbl_vats where `id`='$id'")->row();

    return $expense_item_information->name;
}
/**
 * expense Item Name
 * @access public
 * @return string
 * @param int
 */
function expenseItemName($id) {
    $CI = & get_instance();
    $expense_item_information = $CI->db->query("SELECT * FROM tbl_expense_items where `id`='$id'")->row();
    return $expense_item_information->name;
}
/**
 * employee Name
 * @access public
 * @return string
 * @param int
 */
function employeeName($id) {
    $CI = & get_instance();
    $employee_information = $CI->db->query("SELECT * FROM tbl_users where `id`='$id'")->row();
    if (!empty($employee_information)) {
        return $employee_information->full_name;
    }else{
        return "N/A";
    }
}
/**
 * category Name
 * @access public
 * @return string
 * @param int
 */
function categoryName($category_id) {
    $CI = & get_instance();
    $category_information = $CI->db->query("SELECT * FROM tbl_ingredient_categories where `id`='$category_id'")->row();
    return $category_information->category_name;
}
/**
 * food Menu Category Name
 * @access public
 * @return string
 * @param int
 */
function foodMenucategoryName($category_id) {
    $CI = & get_instance();
    $category_information = $CI->db->query("SELECT * FROM tbl_food_menu_categories where `id`='$category_id'")->row();
    return $category_information->category_name;
}
/**
 * food Menu Name
 * @access public
 * @return string
 * @param int
 */
function foodMenuName($id) {
    $CI = & get_instance();
    $food_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    return $food_information->name;
}
function foodMenuRow($id) {
    $CI = & get_instance();
    $food_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    return $food_information;
}
function getVariationName($id) {
    $CI = & get_instance();
    $food_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    return isset($food_information->name) && $food_information->name?$food_information->name:'';
}
/**
 * food Menu Name Code
 * @access public
 * @return string
 * @param int
 */
function foodMenuNameCode($id) {
    $CI = & get_instance();
    $food_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    return "(" . $food_information->code . ")";
}
/**
 * unitName
 * @access public
 * @return object
 * @param int
 */
function unitName($unit_id) {
    $CI = & get_instance();
    $unit_information = $CI->db->query("SELECT * FROM tbl_units where `id`='$unit_id'")->row();
    if (!empty($unit_information)) {
        return $unit_information->unit_name;
    } else {
        return '';
    }
}
/**
 * totalIngredients
 * @access public
 * @return int
 * @param int
 */
function totalIngredients($food_menu_id) {
    $CI = & get_instance();
    $total_count = $CI->db->query("SELECT * FROM tbl_food_menus_ingredients where `food_menu_id`='$food_menu_id'")->num_rows();
    return $total_count;
}
/**
 * food Menu Ingredients
 * @access public
 * @return object
 * @param int
 */
function foodMenuIngredients($food_menu_id) {
    $CI = & get_instance();
    $food_menu_ingredients = $CI->db->query("SELECT * FROM tbl_food_menus_ingredients where `food_menu_id`='$food_menu_id'")->result();
    return $food_menu_ingredients;
}
function getDetailsCombo($food_menu_id) {
    $CI = & get_instance();
    $food_menu_ingredients = $CI->db->query("SELECT * FROM tbl_combo_food_menus where `food_menu_id`='$food_menu_id'")->result();
    $txt = '';
    foreach ($food_menu_ingredients as $ky=>$value){
        $txt.=$value->name.'(<i class="combo_class" data-qty="'.$value->quantity.'">Qty:'.$value->quantity.'</i>)';
        if($ky < (sizeof($food_menu_ingredients) -1)){
            $txt.=", ";
        }
    }
   return $txt;
}
function getPlanTextFromHtml($content){
    return (strip_tags($content));
}
/**
 * modifier Ingredients
 * @access public
 * @return object
 * @param int
 */
function modifierIngredients($modifier_id) {
    $CI = & get_instance();
    $food_menu_ingredients = $CI->db->query("SELECT * FROM tbl_modifier_ingredients where `modifier_id`='$modifier_id'")->result();
    return $food_menu_ingredients;
}
/**
 * get Payment Name
 * @access public
 * @return string
 * @param int
 */
function getPaymentName($id) {
    $CI = & get_instance();
    $getPaymentName = $CI->db->query("SELECT * FROM tbl_payment_methods where `id`='$id'")->row();
    if(isset($getPaymentName->name) && $getPaymentName->name){
        return $getPaymentName->name;
    }else{
        return "";
    }

}
function salePaymentDetails($id,$outlet_id) {
    $CI = & get_instance();
    $CI->db->select('tbl_payment_methods.*,tbl_payment_methods.name as payment_name,multi_currency,usage_point,amount,currency_type,multi_currency_rate');
    $CI->db->from('tbl_sale_payments');
    $CI->db->join('tbl_payment_methods', 'tbl_payment_methods.id = tbl_sale_payments.payment_id', 'left');
    $CI->db->where('tbl_sale_payments.outlet_id', $outlet_id);
    $CI->db->where('tbl_sale_payments.sale_id', $id);
    $CI->db->where('tbl_sale_payments.del_status', 'Live');
    $query_result = $CI->db->get();
    $results = $query_result->result();
    return $results;
}

function timeElapsed($start_time) {
    // Convert start time to DateTime object
    $start = new DateTime($start_time);

    // Get current time
    $now = new DateTime();

    // Calculate the difference
    $interval = $start->diff($now);

    // Get the total number of minutes elapsed
    $minutes = $interval->days * 24 * 60;
    $minutes += $interval->h * 60;
    $minutes += $interval->i;

    return $minutes." minutes ago";
}

function getPaymentInfo($sale_id,$payment_id) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_sale_payments'); 
    $CI->db->where('payment_id', $payment_id);
    $CI->db->where('sale_id', $sale_id);
    $CI->db->where('del_status', 'Live');
    $query_result = $CI->db->get();
    $results = $query_result->row();
     if($results){
        return true;
     }else{
        return false;
     }
}

/**
 * get Alert Count
 * @access public
 * @return string
 * @param int
 */
function getAlertCount() {
    $CI = & get_instance();
    $company_id = $CI->session->userdata('company_id');
    $outlet_id = $CI->session->userdata('outlet_id');
    $where = '';
    $getFMIds = getFMIds($outlet_id);
    $result = $CI->db->query("SELECT ingr_tbl.*,i.id as food_menu_id,ingr_cat_tbl.category_name,ingr_unit_tbl.unit_name,ingr_unit_tbl2.unit_name as unit_name2, (select SUM(quantity_amount) from tbl_purchase_ingredients where ingredient_id=i.id AND outlet_id=$outlet_id AND del_status='Live') total_purchase, 
(select SUM(consumption) from tbl_sale_consumptions_of_menus where ingredient_id=i.id AND outlet_id=$outlet_id AND del_status='Live') total_consumption,
(select SUM(consumption) from tbl_sale_consumptions_of_modifiers_of_menus where ingredient_id=i.id AND outlet_id=$outlet_id AND  del_status='Live') total_modifiers_consumption,
(select SUM(waste_amount) from tbl_waste_ingredients  where ingredient_id=i.id AND outlet_id=$outlet_id AND tbl_waste_ingredients.del_status='Live') total_waste,
(select SUM(consumption_amount) from tbl_inventory_adjustment_ingredients  where ingredient_id=i.id AND outlet_id=$outlet_id AND  tbl_inventory_adjustment_ingredients.del_status='Live' AND  tbl_inventory_adjustment_ingredients.consumption_status='Plus') total_consumption_plus,
(select SUM(consumption_amount) from tbl_inventory_adjustment_ingredients  where ingredient_id=i.id AND outlet_id=$outlet_id AND  tbl_inventory_adjustment_ingredients.del_status='Live' AND  tbl_inventory_adjustment_ingredients.consumption_status='Minus') total_consumption_minus,
(select SUM(quantity_amount) from tbl_production_ingredients  where ingredient_id=i.id AND outlet_id=$outlet_id AND  tbl_production_ingredients.del_status='Live' AND tbl_production_ingredients.status=1) total_production,
(select SUM(quantity_amount) from tbl_transfer_ingredients  where ingredient_id=i.id AND to_outlet_id=$outlet_id AND  tbl_transfer_ingredients.del_status='Live' AND  tbl_transfer_ingredients.status=1 AND tbl_transfer_ingredients.transfer_type=1) total_transfer_plus,
(select SUM(quantity_amount) from tbl_transfer_ingredients  where ingredient_id=i.id AND from_outlet_id=$outlet_id AND  tbl_transfer_ingredients.del_status='Live' AND (tbl_transfer_ingredients.status=1) AND tbl_transfer_ingredients.transfer_type=1) total_transfer_minus,
(select SUM(quantity_amount) from tbl_transfer_received_ingredients  where ingredient_id=i.id AND to_outlet_id=$outlet_id AND  tbl_transfer_received_ingredients.del_status='Live' AND  tbl_transfer_received_ingredients.status=1) total_transfer_plus_2,
(select SUM(quantity_amount) from tbl_transfer_received_ingredients  where ingredient_id=i.id AND from_outlet_id=$outlet_id AND  tbl_transfer_received_ingredients.del_status='Live' AND (tbl_transfer_received_ingredients.status=1)) total_transfer_minus_2
FROM tbl_ingredients i  LEFT JOIN (select * from tbl_ingredients where del_status='Live') ingr_tbl ON ingr_tbl.id = i.id LEFT JOIN (select * from tbl_ingredient_categories where del_status='Live') ingr_cat_tbl ON ingr_cat_tbl.id = ingr_tbl.category_id LEFT JOIN (select * from tbl_units where del_status='Live') ingr_unit_tbl ON ingr_unit_tbl.id = ingr_tbl.unit_id  LEFT JOIN (select * from tbl_units where del_status='Live') ingr_unit_tbl2 ON ingr_unit_tbl2.id = ingr_tbl.purchase_unit_id WHERE  i.company_id= '$company_id' AND i.del_status='Live' $where  GROUP BY i.id")->result();
    $alertCount = 0;
    foreach ($result as $value) {
        $conversion_rate = (int)$value->conversion_rate?$value->conversion_rate:1;
        $totalStock = stockClosingBalance($value);
        if ($totalStock <= $value->alert_quantity) {
            if($value->id):
                $alertCount++;
            endif;
        }
    }
    return $alertCount;
}

function getRandomCode($length = 11) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function getAmtPublic($id,$amount) {
    if(!is_numeric($amount)){
        $amount = 0;
    }
    $getCompanyInfo = getCompanyInfoById($id);
    $precision = $getCompanyInfo->precision;
    $str_amount = (number_format(isset($amount) && $amount?$amount:0,$precision,'.',''));
    return $str_amount;
}
function getAmtPPublic($id,$amount) {
    if(!is_numeric($amount)){
        $amount = 0;
    }
    $getCompanyInfo = getCompanyInfoById($id);
    $precision = $getCompanyInfo->precision;
    $str_amount = (number_format(isset($amount) && $amount?$amount:0,$precision,'.',''));
    return $str_amount;
}
function getSalePriceDetails($json_data) {
    $plan_data_arr = (array)json_decode($json_data);
    $return_txt = '';
    $key_custom = 0;
    foreach ($plan_data_arr as $key=>$value){
        $return_txt.=$key."||".$value;
        if($key_custom < (sizeof($plan_data_arr) -1)){
            $return_txt.="|||";
        }
        $key_custom++;
    }
    return $return_txt;
}
/**
 * food Menu Name
 * @access public
 * @return string
 * @param int
 */
function getParentNameTemp($id) {
    $CI = & get_instance();
    $food_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    return (isset($food_information->name) && $food_information->name?getPlanText($food_information->name)." ":'');
}
function generateCode($number) {
    $food_menu_code = str_pad($number, 2, '0', STR_PAD_LEFT);
    return $food_menu_code;

}
/**
 * get Alert Count
 * @access public
 * @return string
 * @param int
 */
function getCurrentStockById($getFMIds) {
    $CI = & get_instance();
    $company_id = $CI->session->userdata('company_id');
    $outlet_id = $CI->session->userdata('outlet_id');
    $where = '';
    $result = $this->db->query("SELECT ingr_tbl.*,i.food_menu_id,ingr_cat_tbl.category_name,ingr_unit_tbl.unit_name, (select SUM(quantity_amount) from tbl_purchase_ingredients where ingredient_id=i.ingredient_id AND outlet_id=$outlet_id AND del_status='Live') total_purchase, 
        (select SUM(consumption) from tbl_sale_consumptions_of_menus where ingredient_id=i.ingredient_id AND outlet_id=$outlet_id AND del_status='Live') total_consumption,
        (select SUM(consumption) from tbl_sale_consumptions_of_modifiers_of_menus where ingredient_id=i.ingredient_id AND outlet_id=$outlet_id AND  del_status='Live') total_modifiers_consumption,
        (select SUM(waste_amount) from tbl_waste_ingredients  where ingredient_id=i.ingredient_id AND outlet_id=$outlet_id AND tbl_waste_ingredients.del_status='Live') total_waste,
        (select SUM(consumption_amount) from tbl_inventory_adjustment_ingredients  where ingredient_id=i.ingredient_id AND outlet_id=$outlet_id AND  tbl_inventory_adjustment_ingredients.del_status='Live' AND  tbl_inventory_adjustment_ingredients.consumption_status='Plus') total_consumption_plus,
        (select SUM(consumption_amount) from tbl_inventory_adjustment_ingredients  where ingredient_id=i.ingredient_id AND outlet_id=$outlet_id AND  tbl_inventory_adjustment_ingredients.del_status='Live' AND  tbl_inventory_adjustment_ingredients.consumption_status='Minus') total_consumption_minus,
        (select SUM(quantity_amount) from tbl_transfer_ingredients  where ingredient_id=i.id AND to_outlet_id=$outlet_id AND  tbl_transfer_ingredients.del_status='Live' AND  tbl_transfer_ingredients.status=1 AND tbl_transfer_ingredients.transfer_type=1) total_transfer_plus,
        (select SUM(quantity_amount) from tbl_transfer_ingredients  where ingredient_id=i.id AND from_outlet_id=$outlet_id AND  tbl_transfer_ingredients.del_status='Live' AND (tbl_transfer_ingredients.status=1) AND tbl_transfer_ingredients.transfer_type=1) total_transfer_minus,
(select SUM(quantity_amount) from tbl_transfer_received_ingredients  where ingredient_id=i.id AND to_outlet_id=$outlet_id AND  tbl_transfer_received_ingredients.del_status='Live' AND  tbl_transfer_received_ingredients.status=1) total_transfer_plus_2,
(select SUM(quantity_amount) from tbl_transfer_received_ingredients  where ingredient_id=i.id AND from_outlet_id=$outlet_id AND  tbl_transfer_received_ingredients.del_status='Live' AND (tbl_transfer_received_ingredients.status=1)) total_transfer_minus_2

        FROM tbl_food_menus_ingredients i  LEFT JOIN (select * from tbl_ingredients where del_status='Live') ingr_tbl ON ingr_tbl.id = i.ingredient_id LEFT JOIN (select * from tbl_ingredient_categories where del_status='Live') ingr_cat_tbl ON ingr_cat_tbl.id = ingr_tbl.category_id LEFT JOIN (select * from tbl_units where del_status='Live') ingr_unit_tbl ON ingr_unit_tbl.id = ingr_tbl.unit_id WHERE FIND_IN_SET(`food_menu_id`, '$getFMIds') AND i.company_id= '$company_id' AND i.del_status='Live' $where  GROUP BY i.ingredient_id")->row();
    return $result;

    $alertCount = 0;
    $totalStock = $result->total_purchase - $result->total_consumption - $result->total_modifiers_consumption - $result->total_waste + $result->total_consumption_plus  + $result->total_transfer_plus  - $result->total_transfer_minus - $result->total_consumption_minus + $result->total_transfer_plus  - $result->total_transfer_minus_2;
    return $totalStock;
}
/**
 * collect GST
 * @access public
 * @return string
 * @param int
 */
function collectGST(){
    $CI = & get_instance();
    $company_id = $CI->session->userdata('company_id');
    if($company_id){
        $outlet_info = $CI->db->query("SELECT * FROM tbl_companies where `id`='$company_id'")->row();
        return isset($outlet_info->tax_is_gst) && $outlet_info->tax_is_gst?$outlet_info->tax_is_gst:'No';
    }else{
        return "No";
    }
}
/**
 * collect GST
 * @access public
 * @return string
 * @param int
 */
function setReadonly($type,$tax){
    $CI = & get_instance();
    $return_value = "";
    //iff type is 1 then system will return readonly;
    if($type==1){
        $tax_is_gst = $CI->session->userdata('tax_is_gst');
        if($tax_is_gst=="Yes"){
            if($tax=="CGST" || $tax=="SGST" || $tax=="IGST"){
                $return_value = "readonly";
            }
        }else{
            if($tax=="CGST" || $tax=="SGST" || $tax=="IGST"){
                $return_value = "readonly";
            }
        }
    }else if($type==2){
        $tax_is_gst = $CI->session->userdata('tax_is_gst');
        if($tax_is_gst=="Yes"){
            if($tax=="CGST" || $tax=="SGST" || $tax=="IGST"){
                $return_value = "none";
            }
        }else{
            if($tax=="CGST" || $tax=="SGST" || $tax=="IGST"){
                $return_value = "none";
            }
        }
    }else if($type==3){
        $tax_is_gst = $CI->session->userdata('tax_is_gst');
        if($tax_is_gst=="Yes"){
            if($tax=="CGST" || $tax=="SGST" || $tax=="IGST"){
                $return_value = "gst_div";
            }
        }else{
            if($tax=="CGST" || $tax=="SGST" || $tax=="IGST"){
                $return_value = "gst_div";
            }
        }
    }else if($type==4){
        $tax_is_gst = $CI->session->userdata('tax_is_gst');
        if($tax_is_gst=="Yes"){
            if($tax=="CGST" || $tax=="SGST" || $tax=="IGST"){
                $return_value = "1";
            }
        }else{
            if($tax=="CGST" || $tax=="SGST" || $tax=="IGST"){
                $return_value = "1";
            }
        }
    }else if($type==5){
        $tax_is_gst = $CI->session->userdata('tax_is_gst');
        if($tax_is_gst=="Yes"){
            $return_value = "1";
        }else{
            if($tax=="CGST" || $tax=="SGST" || $tax=="IGST"){

            }else{
                $return_value = "1";
            }
        }
    }
    return $return_value;
}/**
 * total tax
 * @access public
 * @return string
 * @param int
 */
function getTaxAmount($sale_price,$tax){
    $CI = & get_instance();
    $decode_tax = json_decode($tax);
    $total_return_amount = 0;
    foreach ($decode_tax as $key=>$value){
        if(isset($decode_tax[$key]->tax_field_percentage) && $decode_tax[$key]->tax_field_percentage && $decode_tax[$key]->tax_field_percentage!="0.00"){
            $total_return_amount+=($sale_price*$decode_tax[$key]->tax_field_percentage)/100;
        }

    }
return $total_return_amount;

}
/**
 * get Ingredient Name By Id
 * @access public
 * @return string
 * @param int
 */
function getIngredientNameById($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_ingredients where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return $ig_information->name;
    } else {
        return '';
    }
}
/**
 * get getOutletIdByArea By Id
 * @access public
 * @return string
 * @param int
 */
function getOutletIdByArea($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_areas where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return $ig_information->outlet_id;
    } else {
        return '0';
    }
}
/**
 * get Ingredient
 * @access public
 * @return string
 * @param int
 */
function getIngredient($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_ingredients where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return $ig_information;
    } else {
        return '';
    }
}
/**
 * get Modifier Name By Id
 * @access public
 * @return string
 * @param int
 */
function getModifierNameById($id) {
    $CI = & get_instance();
    $m_information = $CI->db->query("SELECT * FROM tbl_modifiers where `id`='$id'")->row();
    if (!empty($m_information)) {
        return $m_information->name;
    } else {
        return '';
    }
}
function getFoodMenuNameById($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return getParentNameTemp($ig_information->parent_id).$ig_information->name;
    } else {
        return '';
    }
}
function getAlternativeNameById($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    if (!empty($ig_information->alternative_name)) {
        return "(".$ig_information->alternative_name.")";
    } else {
        return '';
    }
}
function getFoodMenuNameCodeById($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return getPlanText($ig_information->name)."(".$ig_information->code.")";
    } else {
        return '';
    }
}
/**
 * get Ingredient Code By Id
 * @access public
 * @return string
 * @param int
 */
function getIngredientCodeById($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_ingredients where `id`='$id'")->row();
    return $ig_information->code;
}
/**
 * get Ingredient Code By Id
 * @access public
 * @return string
 * @param int
 */
function getFoodMenuCodeById($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    return $ig_information->code;
}
/**
 * get Ingredient Code By Id
 * @access public
 * @return string
 * @param int
 */
function getFoodMenuForMenuPage() {
    $CI = & get_instance();
    $online_selected_outlet = $CI->session->userdata('online_selected_outlet');
    
    $outlet_details = getOutletById($online_selected_outlet);
    if($outlet_details){
        $parts = explode(',', $outlet_details->available_online_foods);
        $filtered_parts = [];
        foreach ($parts as $part) {
            if (strpos($part, '1_') === 0) { // Only keep values starting with "1_"
                $filtered_parts[] = preg_replace('/^\d+_/', '', $part); // Remove the first number and "_"
            }
        }
        $modified_string = implode(',', $filtered_parts);
        $ig_information = $CI->db->query("SELECT `id`, `name`, `code`, `category_id`, `description`, `sale_price`, `photo`,parent_id,product_type,alternative_name, `tax_information`, `tax_string` FROM tbl_food_menus where FIND_IN_SET(`id`, '$modified_string') AND `del_status`='Live'")->result();
        return $ig_information;
    }else{
        return false;
    }
}
function exploreItemForAdminPanel($outlet_id) {
    $CI = & get_instance();
    $outlet_details = getOutletById($outlet_id);
    if($outlet_details){
        $parts = explode(',', $outlet_details->available_online_foods);
        $filtered_parts = [];
        foreach ($parts as $part) {
            if (strpos($part, '1_') === 0) { // Only keep values starting with "1_"
                $filtered_parts[] = preg_replace('/^\d+_/', '', $part); // Remove the first number and "_"
            }
        }
        $modified_string = implode(',', $filtered_parts);
        $ig_information = $CI->db->query("SELECT `id`, `name`, `code`, `category_id`, `description`, `sale_price`, `photo`,parent_id,product_type,alternative_name, `tax_information`, `tax_string` FROM tbl_food_menus where FIND_IN_SET(`id`, '$modified_string') AND `del_status`='Live'")->result();
        return $ig_information;
    }else{
        return false;
    }
}
function getFoodMenuCategory() {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_food_menu_categories WHERE `del_status` = 'Live'")->result();
    return $ig_information;
}
function getModifiersForMenuPage() {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_modifiers where  `del_status`='Live'")->result();
    return $ig_information;
}
function getFoodMenuCateCodeById($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_food_menu_categories where `id`='$id'")->row();
    return $ig_information->category_name;
}

function countFoodMenuCategory($id){
    $CI = & get_instance();

    $online_selected_outlet = $CI->session->userdata('online_selected_outlet');
    $outlet_details = getOutletById($online_selected_outlet);
    if($outlet_details){
        $parts = explode(',', $outlet_details->available_online_foods);
        $filtered_parts = [];
        foreach ($parts as $part) {
            if (strpos($part, '1_') === 0) { // Only keep values starting with "1_"
                $filtered_parts[] = preg_replace('/^\d+_/', '', $part); // Remove the first number and "_"
            }
        }
        
        $modified_string = implode(',', $filtered_parts);
    $ig_information = $CI->db->query("SELECT COUNT(*) AS total FROM tbl_food_menus where FIND_IN_SET(`id`, '$modified_string') AND  `category_id`='$id' AND `del_status` = 'Live'")->row();
    return $ig_information->total;
    }else{
        return false;
    }
}


/**
 * Get Rating By Food ID
 */

function getRating($id){
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT AVG(rating) as rating FROM tbl_food_menu_ratings where `food_menu_id`='$id'")->row();
    return number_format($ig_information->rating, 2) ?? 0;
}


/**
 * Get Order History By Customer
 */

function getOrderHistory($id, $limit, $offset){
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT self_order_content, self_order_status,sale_no,date_time,total_payable,is_invoice FROM tbl_kitchen_sales where customer_id='$id' AND del_status='Live' order by id DESC")->result();
    $ig_information_sales = $CI->db->query("SELECT self_order_content, self_order_status,sale_no,date_time,total_payable,is_invoice FROM tbl_sales where customer_id='$id' AND del_status='Live' order by id DESC")->result();
    
    // Merge the results
    $combined_results = array_merge($ig_information, $ig_information_sales);
    
    // Apply LIMIT and OFFSET using array_slice
    $final_results = array_slice($combined_results, $offset, $limit);
    // Concatenate the results
    $combined_results = array_merge($ig_information, $ig_information_sales);
    return $final_results;
}

/**
 * Get Total Order
 */
function getTotalOrders($customerId) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT COUNT(*) as total FROM tbl_kitchen_sales where `customer_id`='$customerId' AND del_status='Live'")->row();
    return $ig_information->total;
}

/**
 * Order Details
 */

function getOrderDetails($id){
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_kitchen_sales where `sale_no`='$id' AND del_status='Live'")->row();
    return $ig_information;
}
function getOrderDetails1($id){
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_kitchen_sales where `id`='$id' AND del_status='Live'")->row();
    return $ig_information;
}
function getOrderDetailsSaleTable($id){
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_sales where `sale_no`='$id' AND del_status='Live'")->row();
    return $ig_information;
}
/**
 * Get Order Items
 */

function getOrderItems($id){
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_kitchen_sales_details where `sales_id`='$id' AND del_status='Live'")->result();
    return $ig_information;
}
function getOrderItemsSaleTable($id){
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_sales_details where `sales_id`='$id' AND del_status='Live'")->result();
    return $ig_information;
}


/**
 * get Supplier Name By Id
 * @access public
 * @return string
 * @param int
 */
function getSupplierNameById($id) {
    $CI = & get_instance();
    $supplier_information = $CI->db->query("SELECT * FROM tbl_suppliers where `id`='$id'")->row();
    return $supplier_information->name;
}
/**
 * get Supplier Name By Id
 * @access public
 * @return string
 * @param int
 */
function getSupplier($id) {
    $CI = & get_instance();
    $supplier_information = $CI->db->query("SELECT * FROM tbl_suppliers where `id`='$id'")->row();
    return $supplier_information;
}
/**
 * get Unit Id By Ig Id
 * @access public
 * @return string
 * @param int
 */
function getUnitIdByIgId($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_ingredients where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return $ig_information->unit_id;
    } else {
        return '';
    }
}
function getPurchaseUnitIdByIgId($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_ingredients where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return $ig_information->purchase_unit_id;
    } else {
        return '';
    }
}
/**
 * get Last Purchase Amount
 * @access public
 * @return float
 * @param int
 */
function getLastPurchaseAmount($id) {
    $CI = & get_instance();
    $ings = $CI->db->query("SELECT * FROM tbl_ingredients where `id`='$id'")->row();
    $purchase_ingredients = $CI->db->query("SELECT * FROM tbl_purchase_ingredients where `ingredient_id`='$id' ORDER BY id DESC")->row();
    if (!empty($purchase_ingredients)) {
        $returnPrice = $purchase_ingredients->unit_price;
    } else {
        $returnPrice = isset($ings->purchase_price) && $ings->purchase_price?$ings->purchase_price:0;
    }
    return $returnPrice;
}
/**
 * get Purchase Ingredients
 * @access public
 * @return string
 * @param int
 */
function getPurchaseIngredients($id) {
    $CI = & get_instance();
    $purchase_ingredients = $CI->db->query("SELECT * FROM tbl_purchase_ingredients where `purchase_id`='$id'")->result();
    if (!empty($purchase_ingredients)) {
        $pur_ingr_all = "";
        $key = 1;
        $pur_ingr_all .= "<b>SN-Ingredient-Qty/Amount-Unit Price-Total</b><br>";
        foreach ($purchase_ingredients as $value) {
            $pur_ingr_all .= $key ."-". getIngredientNameById($value->ingredient_id)."-".$value->quantity_amount.unitName(getPurchaseUnitIdByIgId($value->ingredient_id)) ."-". $value->unit_price ."-". $value->total."<br>";
            $key++;
        }
        return $pur_ingr_all;
    }else{
        return "Not found!";
    }
}
/**
 * get Last Purchase Price
 * @access public
 * @return float
 * @param int
 */
function getLastPurchasePrice($ingredient_id) {
    $CI = & get_instance();
    $purchase_info = $CI->db->query("SELECT *
        FROM tbl_purchase_ingredients
        WHERE ingredient_id = $ingredient_id
        ORDER BY id DESC
        LIMIT 1")->row();
    if (!empty($purchase_info)) {
        return $purchase_info->unit_price;
    } else {
        $ig_information = $CI->db->query("SELECT * FROM tbl_ingredients where `id`='$ingredient_id'")->row();
        return $ig_information->purchase_price;
    }
}
/**
 * ingredient Count
 * @access public
 * @return int
 * @param int
 */
function ingredientCount($id) {
    $CI = & get_instance();
    $ingredient_count = $CI->db->query("SELECT COUNT(*) AS ingredient_count
        FROM tbl_waste_ingredients
        WHERE waste_id = $id")->row();
    return $ingredient_count->ingredient_count;
}
/**
 * ingredient Count Consumption
 * @access public
 * @return int
 * @param int
 */
function ingredientCountConsumption($id) {
    $CI = & get_instance();
    $ingredient_count = $CI->db->query("SELECT COUNT(*) AS ingredient_count
        FROM tbl_inventory_adjustment_ingredients
        WHERE inventory_adjustment_id = $id")->row();
    return $ingredient_count->ingredient_count;
}
/**
 * company Information
 * @access public
 * @return object
 * @param int
 */
function companyInformation($company_id) {
    $CI = & get_instance();
    $company_info = $CI->db->query("SELECT * FROM tbl_companies where `id`='$company_id'")->row();
    return $company_info;
}
/**
 * find Date
 * @access public
 * @return string
 * @param int
 */
function findDate($date) {
    $format = null;
    if ($date == '') {
        return '';
    } else {
        $format = 'd/m/Y';
    }
    return date($format, strtotime($date));
}
/**
 * alter Date Format return
 * @access public
 * @return string
 * @param int
 */
function alterDateFormat($date) {
    $query1 = mysql_query("SELECT date_format FROM company_info where id='1'");
    $row = mysql_fetch_array($query1);
    $format = null;
    if ($date != "") {
        $dateSlug = explode('/', $date);
        //return $dateSlug[2].'-'.$dateSlug[1].'-'.$dateSlug[0];
        switch ($row['date_format']) {
            case 'dd/mm/yyyy':
                $format = $dateSlug[2] . '-' . $dateSlug[1] . '-' . $dateSlug[0];
                break;
            case 'mm/dd/yyyy':
                $format = $dateSlug[2] . '-' . $dateSlug[0] . '-' . $dateSlug[1];
                break;
            case 'yyyy/mm/dd':
                $format = $dateSlug[0] . '-' . $dateSlug[1] . '-' . $dateSlug[2];
                break;
            default:
                $format = $dateSlug[2] . '-' . $dateSlug[1] . '-' . $dateSlug[0];
                break;
        }
        return $format;
    } else {
        return "0000-00-00 00:00:00";
    }
}
/**
 * get Customer Due Receive
 * @access public
 * @return float
 * @param int
 */
function getCustomerDueReceive($customer_id){
    $CI = & get_instance();
    $information = $CI->db->query("SELECT sum(amount) as amount FROM tbl_customer_due_receives where `customer_id`='$customer_id' and del_status='Live'")->row();
    return $information->amount;
}
/**
 * getSupplierDuePayment
 * @access public
 * @return float
 * @param int
 */

function getOutletById($outlet_id){
    $CI = & get_instance();
    $outlet_info1 = $CI->db->query("SELECT * FROM tbl_outlets WHERE id='$outlet_id' AND del_status='Live'")->row();
    if($outlet_info1){
        return $outlet_info1;
    }else{
        return false;
    }
}
function getSupplierDuePayment($supplier_id){
    $CI = & get_instance();
    $information = $CI->db->query("SELECT sum(amount) as amount FROM tbl_supplier_payments where `supplier_id`='$supplier_id' and del_status='Live'")->row();
    return $information->amount;
}

function checkAvailableLang($lang){
    $dir = glob("application/language/*",GLOB_ONLYDIR);
    $return = false;
    foreach ($dir as $value):
        $separete = explode("language/",$value);
        if($separete[1]==$lang){
            $return = true;
        }
    endforeach;
    return $return;
}
/**
 * getSupplierDuePayment
 * @access public
 * @return float
 * @param int
 */
function is_mobile_access(){
    $aMobileUA = array(
        '/iphone/i' => 'iPhone',
        '/ipod/i' => 'iPod',
        '/ipad/i' => 'iPad',
        '/android/i' => 'Android',
        '/blackberry/i' => 'BlackBerry',
        '/webos/i' => 'Mobile'
    );

    //Return true if Mobile User Agent is detected
    foreach($aMobileUA as $sMobileKey => $sMobileOS){
        if(preg_match($sMobileKey, $_SERVER['HTTP_USER_AGENT'])){
            return true;
        }
    }
    //Otherwise return false..
    return false;
}

/**
 * get plan name
 * @access public
 * @return string
 * @param int
 */
function getPlanName($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_pricing_plans where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return $ig_information->plan_name;
    } else {
        return '';
    }
}
function getPrinter($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_printers where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return $ig_information->title;
    } else {
        return '';
    }
}
function getLoyaltyPointByFoodMenu($id,$is_ignore='') {
    $CI = & get_instance();
    $is_loyalty_enable = $CI->session->userdata('is_loyalty_enable');
    if($is_loyalty_enable=="enable" && $is_ignore==''){
        $ig_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
        if (!empty($ig_information)) {
            return $ig_information->loyalty_point;
        } else {
            return 0;
        }
    }else{
        return 0;
    }

}
function getTotalLoyaltyPoint($id,$outlet_id) {
    $CI = & get_instance();
    $CI->db->select('sum(usage_point) as used_loyalty_point');
    $CI->db->from('tbl_sale_payments');
    $CI->db->join('tbl_sales', 'tbl_sales.id = tbl_sale_payments.sale_id', 'left');
    $CI->db->where('tbl_sales.outlet_id', $outlet_id);
    $CI->db->where('tbl_sales.customer_id', $id);
    $CI->db->where('tbl_sale_payments.payment_id', 5);
    $CI->db->where('tbl_sales.order_status', 3);
    $CI->db->where('tbl_sale_payments.del_status', 'Live');
    $query_result = $CI->db->get();
    $used_loyalty_point = $query_result->row();

    $CI->db->select('sum(loyalty_point_earn) as loyalty_point_earn');
    $CI->db->from('tbl_sales_details');
    $CI->db->join('tbl_sales', 'tbl_sales.id = tbl_sales_details.sales_id', 'left');
    $CI->db->where('tbl_sales_details.outlet_id', $outlet_id);
    $CI->db->where('tbl_sales.customer_id', $id);
    $CI->db->where('tbl_sales.order_status', 3);
    $CI->db->where('tbl_sales_details.del_status', 'Live');
    $query_result = $CI->db->get();
    $loyalty_point_earn = $query_result->row();

    $total_point = (isset($loyalty_point_earn->loyalty_point_earn) && $loyalty_point_earn->loyalty_point_earn?$loyalty_point_earn->loyalty_point_earn:0) - (isset($used_loyalty_point->used_loyalty_point) && $used_loyalty_point->used_loyalty_point?$used_loyalty_point->used_loyalty_point:0);
    $total_usage = (isset($used_loyalty_point->used_loyalty_point) && $used_loyalty_point->used_loyalty_point?$used_loyalty_point->used_loyalty_point:0);
    return [number_format($total_usage,0),number_format($total_point,0)];

}
function getKitchenNameAndId($cat_id) {
    /* PERF: called once per menu item while the POS page is built (193 times
       locally). Load the outlet's category->kitchen map once per request. The
       first matching row per category is kept, which is what ->row() returned. */
    static $maps = array();
    $CI = & get_instance();
    $outlet_id = $CI->session->userdata('outlet_id');
    $okey = (string) $outlet_id;
    if(!isset($maps[$okey])){
        $maps[$okey] = array();
        $CI->db->select('tbl_kitchen_categories.cat_id, tbl_kitchens.id as kitchen_id, tbl_kitchens.name as kitchen_name');
        $CI->db->from('tbl_kitchen_categories');
        $CI->db->join('tbl_kitchens', 'tbl_kitchens.id = tbl_kitchen_categories.kitchen_id', 'left');
        $CI->db->where('tbl_kitchen_categories.outlet_id', $outlet_id);
        $CI->db->where('tbl_kitchen_categories.del_status', 'Live');
        $CI->db->order_by('tbl_kitchen_categories.id', 'ASC');
        foreach($CI->db->get()->result() as $r){
            $ckey = (string) $r->cat_id;
            if(!isset($maps[$okey][$ckey])){
                $maps[$okey][$ckey] = array($r->kitchen_id, $r->kitchen_name);
            }
        }
    }
    $ckey = (string) $cat_id;
    if(isset($maps[$okey][$ckey])){
        return $maps[$okey][$ckey];
    }
    return ['',''];
}
function checkDeliveryPartner() {
    $CI = & get_instance();
    $company_id = $CI->session->userdata('company_id');
    $CI->db->select('count(id) as total');
    $CI->db->from('tbl_delivery_partners');
    $CI->db->where('company_id', $company_id);
    $CI->db->where('del_status', 'Live');
    $query_result = $CI->db->get();
    $row = $query_result->row();

    if($row){
    return true;
    }else{
        return false;
    }
}
function getSMSSignupUrl($operator) {
    if($operator==1){
        //return the url for signup to user sms gateway
        return escape_output("https://www.twilio.com/messaging/sms");
    }else if($operator==2){
        //return the url for signup to user sms gateway
        return escape_output("http://mobishastra.com/");
    }
}

function getPUnitIdByIgId($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_ingredients where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return $ig_information->purchase_unit_id;
    } else {
        return '';
    }
}
function getAllPaymentMethods($is_ignore_loyalty='') {
    $CI = & get_instance();
    $company_id = $CI->session->userdata('company_id');
    $CI->db->select('*');
    $CI->db->from('tbl_payment_methods');
    $CI->db->where("company_id", $company_id);
    if($is_ignore_loyalty!=''){
        $CI->db->where("id!=", '5');
    }
    $CI->db->where("del_status", 'Live');
    $CI->db->order_by("order_by", 'ASC');
    $result = $CI->db->get();

    if($result != false){
        return $result->result();
    }else{
        return false;
    }
}
function getAttendance($user_id) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_attendance');
    $CI->db->where('is_closed', 1);
    $CI->db->where('employee_id', $user_id);
    $CI->db->where('del_status', "Live");
    $CI->db->order_by('id', "DESC");
    $last_row =   $CI->db->get()->row();
    if(isset($last_row) && $last_row){
        return $last_row;
    }else{
        return false;
    }
}
function getAttendance1($user_id) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_attendance');
    $CI->db->where('is_closed', 2);
    $CI->db->where('employee_id', $user_id);
    $CI->db->where('del_status', "Live");
    $CI->db->order_by('id', "DESC");
    $last_row =   $CI->db->get()->row();
    if(isset($last_row) && $last_row){
        return $last_row;
    }else{
        return false;
    }
}
/**
 * get plan name
 * @access public
 * @return string
 * @param int
 */
function getLastPaymentDate($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_payment_histories where `company_id`='$id' AND del_status='Live' ORDER BY id DESC")->row();
    if (!empty($ig_information)) {
        return (date($CI->session->userdata('date_format'), strtotime($ig_information->payment_date)));
    } else {
        return '';
    }
}
/**
 * return amount format as per setting
 * @access public
 * @return string
 * @param int
 */
function getAmt($amount) {
    if(!is_numeric($amount)){
        $amount = 0;
    }
    $getCompanyInfo = getCompanyInfo();
    $currency_position = $getCompanyInfo->currency_position;
    $currency = $getCompanyInfo->currency;
    $precision = $getCompanyInfo->precision;
    $str_amount = '';
    if(isset($currency_position) && $currency_position!="Before Amount"){
        $str_amount = (number_format(isset($amount) && $amount?$amount:0,$precision,'.','')).$currency;
    }else{
        $str_amount = $currency.(number_format(isset($amount) && $amount?$amount:0,$precision,'.',''));
    }
    return $str_amount;
}
function getAmtCustom($amount) {
    if(!is_numeric($amount)){
        $amount = 0;
    }
    $getCompanyInfo = getCompanyInfo(1);
    $currency_position = $getCompanyInfo->currency_position;
    $currency = $getCompanyInfo->currency;
    $precision = $getCompanyInfo->precision;
    $str_amount = '';
    $decimals_separator = isset($getCompanyInfo->decimals_separator) && $getCompanyInfo->decimals_separator?$getCompanyInfo->decimals_separator:'.';
    $thousands_separator = isset($getCompanyInfo->thousands_separator) && $getCompanyInfo->thousands_separator?$getCompanyInfo->thousands_separator:'';
    if(isset($currency_position) && $currency_position!="Before Amount"){
        $str_amount = (number_format(isset($amount) && $amount?$amount:0,$precision,$decimals_separator,$thousands_separator)).$currency;
    }else{
        $str_amount = $currency.(number_format(isset($amount) && $amount?$amount:0,$precision,$decimals_separator,$thousands_separator));
    }
    return $str_amount;
}
function getAmtCustomC($amount, $company_id) {
    if(!is_numeric($amount)){
        $amount = 0;
    }
    $getCompanyInfo = getCompanyInfo($company_id);
    $currency_position = $getCompanyInfo->currency_position;
    $currency = $getCompanyInfo->currency;
    $precision = $getCompanyInfo->precision;
    $str_amount = '';
    $decimals_separator = isset($getCompanyInfo->decimals_separator) && $getCompanyInfo->decimals_separator?$getCompanyInfo->decimals_separator:'.';
    $thousands_separator = isset($getCompanyInfo->thousands_separator) && $getCompanyInfo->thousands_separator?$getCompanyInfo->thousands_separator:'';
    if(isset($currency_position) && $currency_position!="Before Amount"){
        $str_amount = (number_format(isset($amount) && $amount?$amount:0,$precision,$decimals_separator,$thousands_separator)).$currency;
    }else{
        $str_amount = $currency.(number_format(isset($amount) && $amount?$amount:0,$precision,$decimals_separator,$thousands_separator));
    }
    return $str_amount;
}
function getCurrency($id) {
    $getCompanyInfo = getCompanyInfoById($id);
    $currency = $getCompanyInfo->currency;
    return $currency;
}
/**
 * return amount format as per setting
 * @access public
 * @return string
 * @param int
 */
function getAmtP($amount) {
    if(!is_numeric($amount)){
        $amount = 0;
    }
    $getCompanyInfo = getCompanyInfo();
    $precision = $getCompanyInfo->precision;
    $str_amount = (number_format(isset($amount) && $amount?$amount:0,$precision,'.',''));
    return $str_amount;
}
function getAmtPCustom($amount) {
    if(!is_numeric($amount)){
        $amount = 0;
    }
    $getCompanyInfo = getCompanyInfo();
    $precision = $getCompanyInfo->precision;
    $decimals_separator = isset($getCompanyInfo->decimals_separator) && $getCompanyInfo->decimals_separator?$getCompanyInfo->decimals_separator:'.';
    $thousands_separator = isset($getCompanyInfo->thousands_separator) && $getCompanyInfo->thousands_separator?$getCompanyInfo->thousands_separator:'';
    $str_amount = (number_format(isset($amount) && $amount?$amount:0,$precision,$decimals_separator,$thousands_separator));
    return $str_amount;
}
/**
 * check outlet create permission
 * @access public
 * @return boolean
 * @param int
 */
function checkCreatePermissionOutlet() {
    $CI = & get_instance();
    $company_id = $CI->session->userdata("company_id");
    if($company_id==1){
        return true;
    }
    $data = $CI->db->query("SELECT * FROM tbl_companies where `id`='$company_id' AND del_status='Live'")->row();
    if ($data) {
       
        $start_date = date("Y-m-01");
        $end_date = date("Y-m-31");

        $CI->db->select('count(id) as total');
        $CI->db->from('tbl_outlets');
        if ($start_date != '' && $end_date != '') {
            $CI->db->where('created_date>=', $start_date);
            $CI->db->where('created_date <=', $end_date);
        }
        $CI->db->where('company_id', $company_id);
        $CI->db->where("del_status", 'Live');
        $current_outlet = $CI->db->get()->row();


        $total_outlet = 0;
        if(isset($current_outlet) && $current_outlet){
            $total_outlet = $current_outlet->total;
        }

        if($data->number_of_maximum_outlets<=$total_outlet){
            return FALSE;
        }else{
            return true;
        }

    } else {
        return FALSE;
    }
}

/**
 * check user create permission
 * @access public
 * @return boolean
 * @param int
 */
function checkCreatePermissionUser() {
    $CI = & get_instance();
    $company_id = $CI->session->userdata("company_id");
    if($company_id==1){
        return true;
    }
    $data = $CI->db->query("SELECT * FROM tbl_companies where `id`='$company_id' AND del_status='Live'")->row();
    if ($data) {
        $start_date = date("Y-m-01");
        $end_date = date("Y-m-31");
        
        $CI->db->select('count(id) as total');
        $CI->db->from('tbl_users');
        if ($start_date != '' && $end_date != '') {
            $CI->db->where('created_date>=', $start_date);
            $CI->db->where('created_date <=', $end_date);
        }
        $CI->db->where('company_id', $company_id);
        $CI->db->where("del_status", 'Live');
        $current_user = $CI->db->get()->row();
        
        $total_user = 0;
        if(isset($current_user) && $current_user){
            $total_user = $current_user->total;
        }
        if($data->number_of_maximum_users<=$total_user){
            return FALSE;
        }else{
            return true;
        }

    } else {
        return FALSE;
    }
}
/**
 * check invoice create permission
 * @access public
 * @return boolean
 * @param int
 */
function checkCreatePermissionInvoice() {
    $CI = & get_instance();
    $company_id = $CI->session->userdata("company_id");
    if($company_id==1){
        return true;
    }
    $data = $CI->db->query("SELECT * FROM tbl_companies where `id`='$company_id' AND del_status='Live'")->row();
    if ($data) {
      
        $start_date = date("Y-m-01");
        $end_date = date("Y-m-31");

        $CI->db->select('count(id) as total');
        $CI->db->from('tbl_sales');
        if ($start_date != '' && $end_date != '') {
            $CI->db->where('sale_date>=', $start_date);
            $CI->db->where('sale_date <=', $end_date);
        }
        $CI->db->where('company_id', $company_id);
        $CI->db->where("del_status", 'Live');
        $current_user = $CI->db->get()->row();

        $total_user = 0;
        if(isset($current_user) && $current_user){
            $total_user = $current_user->total;
        }
        if($data->number_of_maximum_invoices<=$total_user){
            return FALSE;
        }else{
            return true;
        }
    } else {
        return FALSE;
    }
}
/**
 * return get Ref Attendance
 * @return string
 * @param string
 * @param int
 */
function getRefAttendance($date,$employee_id) {
    $CI = & get_instance();
    $exist_data = $CI->db->query("SELECT * FROM tbl_attendance where `date`='$date' AND `employee_id`='$employee_id' AND `del_status`='Live'")->row();
    if($exist_data){
        return false;
    }else{
        $reference_no = $CI->db->query("SELECT count(id) as reference_no
               FROM tbl_attendance")->row('reference_no');
        $reference_no = str_pad($reference_no + 1, 6, '0', STR_PAD_LEFT);
        return $reference_no;
    }

}
/**
 * pre
 * @param string
 * @return string
 */
if(!function_exists('pre')){
    function pre($param) {
        echo '<pre>';
        print_r($param);
        echo '</pre>';
        exit;
    }
}
/**
 * return get Ref Attendance
 * @return string
 * @param string
 * @param int
 */
function checkAttendance($date,$employee_id) {
    $CI = & get_instance();
    $exist_data = $CI->db->query("SELECT * FROM tbl_attendance where `date`='$date' AND `employee_id`='$employee_id' AND `del_status`='Live'")->row();
    if($exist_data){
        return $exist_data;
    }else{
        return false;
    }

}
/**
 * check access
 * @access public
 * @return boolean
 * @param int
 */
function isAccess($user_id) {
    $CI = & get_instance();
    $result = $CI->db->query("SELECT *
              FROM tbl_user_menu_access
              WHERE user_id=$user_id 
              ")->row();
    if($result){
        return true;
    }else{
        return false;
    }
}
/**
 * get plan name
 * @access public
 * @return string
 * @param int
 */
function getRemainingAccessDay($id) {

    $CI = & get_instance();

    $CI->db->select("*");
    $CI->db->from("tbl_payment_histories");
    $CI->db->where("del_status", 'Live');
    $CI->db->where("company_id", $id);
    $CI->db->order_by("id", 'DESC');
    $due_payment = $CI->db->get()->row();

    $CI->db->select("*");
    $CI->db->from("tbl_companies");
    $CI->db->where("del_status", 'Live');
    $CI->db->where("id", $id);
    $value = $CI->db->get()->row();
    $total_remaining_day = '0 day(s)';


    if(isset($due_payment) && $due_payment){
        if($due_payment->payment_date){
            $access_day = $value->access_day;
            if(!$access_day){
                $access_day = 0;
            }
            $today = date("Y-m-d",strtotime('today'));
            $end_date = date("Y-m-d",strtotime($due_payment->payment_date." +".$access_day."day"));
            $total_remaining_day = getTotalDays($today,$end_date)." day(s)";
        }
    }else{
        $access_day = $value->access_day;
        if(!$access_day){
            $access_day = 0;
        }

        $today = date("Y-m-d",strtotime('today'));
        $end_date = date("Y-m-d",strtotime($value->created_date." +".$access_day."day"));
        $total_remaining_day = getTotalDays($today,$end_date)." day(s)";
    }


    return $total_remaining_day;
}

/**
 * get total days
 * @access public
 * @return int
 * @param int
 */
function getTotalDays($startDate, $endDate){
    $start = strtotime($startDate);
    $end = strtotime($endDate);
    $total_days = ceil(abs($end - $start) / 86400);
    // Once the loop has finished, return the
    // array of days.
    return $total_days;
}
function getDiscountSymbol($discount){
  $CI = & get_instance();
  $currency = $CI->session->userdata('currency');
  $separator = explode("%",$discount);

  return isset($separator[1])?'':$currency;
}
function getDiscountSymbolCP($discount){
  $CI = & get_instance();
  $separator = explode("%",$discount);

  return isset($separator[1])?$discount:(isset($separator[0]) && $separator[0]?getAmtPCustom($separator[0]):getAmtPCustom(0));
}
 function checkPromotionWithinDate($start_date,$end_date,$food_menu_id) {
     $CI = & get_instance();
    $outlet_id = $CI->session->userdata('outlet_id');

    $CI->db->select('*');
    $CI->db->from('tbl_promotions');
    if ($start_date != '' && $end_date != '') {
        $CI->db->where('start_date>=', $start_date);
        $CI->db->where('start_date<=', $end_date);
    }
    $CI->db->where('outlet_id', $outlet_id);
    $CI->db->where('del_status', 'Live');
    $query_result = $CI->db->get();
    $result = $query_result->row();

     if(isset($result) && $result){
        return $result;
    }

    $CI->db->select('*');
    $CI->db->from('tbl_promotions');
    if ($start_date != '' && $end_date != '') {
        $CI->db->where('end_date>=', $start_date);
        $CI->db->where('end_date<=', $end_date);
    }
     $CI->db->where('food_menu_id', $food_menu_id);
     $CI->db->where('outlet_id', $outlet_id);
     $CI->db->where('del_status', 'Live');
    $query_result = $CI->db->get();
    $result = $query_result->row();

  return $result;
}
 function setAverageCost($id) {
    $CI = & get_instance();
    $outlet_id = $CI->session->userdata('outlet_id');

    $CI->db->select('*');
    $CI->db->from('tbl_purchase_ingredients');
    $CI->db->where('outlet_id', $outlet_id);
    $CI->db->where('ingredient_id', $id);
    $CI->db->where('del_status', 'Live');
    $CI->db->order_by('id', 'DESC');
    $CI->db->limit(3);
    $query_result = $CI->db->get();
    $result = $query_result->result();

    $consumption_unit_cost = 0;
     $total_cost = 0;
    if(isset($result) && $result){
            foreach ($result as $value){
                $total_cost+=$value->cost_per_unit;
            }
        $consumption_unit_cost = $total_cost/sizeof($result);
    }else{
        $CI->db->select('*');
        $CI->db->from('tbl_ingredients');
        $CI->db->where('id', $id);
        $CI->db->where('del_status', 'Live');
        $query_result = $CI->db->get();
        $row = $query_result->row();
        $consumption_unit_cost = $row->consumption_unit_cost;

    }
     $data = array();
     $data['average_consumption_per_unit'] = $consumption_unit_cost;
     $CI->db->where('id', $id);
     $CI->db->update("tbl_ingredients", $data);
     return true;
}
 function updatedFoodCost($id) {
    $CI = & get_instance();
   
    $CI->db->select('tbl_food_menus_ingredients.*,tbl_ingredients.consumption_unit_cost');
    $CI->db->from('tbl_food_menus_ingredients'); 
    $CI->db->join('tbl_ingredients', 'tbl_ingredients.id = tbl_food_menus_ingredients.ingredient_id', 'left');
    $CI->db->where('tbl_food_menus_ingredients.ingredient_id', $id);
    $CI->db->where('tbl_food_menus_ingredients.del_status', 'Live'); 
    $query_result = $CI->db->get();
    $result = $query_result->result();
 
     
    if(isset($result) && $result){
            foreach ($result as $value){
                 $inline_total = $value->consumption * $value->consumption_unit_cost;

                $data = array();
                $data['cost'] = $value->consumption_unit_cost;
                $data['total'] = $inline_total;
                $CI->db->where('id', $value->id);
                $CI->db->update("tbl_food_menus_ingredients", $data);
            }

    } 
     return true;
}
function checkPromotionWithinDatePOS($start_date,$food_menu_id) {
    $CI = & get_instance();
    $outlet_id = $CI->session->userdata('outlet_id');

    /* PERF: called once per menu item from main_screen.php. Load every live
       promotion for this outlet and date once per request; the first row per
       food_menu_id (lowest id) is what ->row() returned before. */
    static $promo_maps = array();
    $pkey = $outlet_id . '|' . $start_date;
    if(!isset($promo_maps[$pkey])){
        $promo_maps[$pkey] = array();
        $CI->db->select('*');
        $CI->db->from('tbl_promotions');
        if ($start_date != '') {
            $CI->db->where('start_date<=', $start_date);
            $CI->db->where('end_date>=', $start_date);
        }
        $CI->db->where('outlet_id', $outlet_id);
        $CI->db->where('del_status', 'Live');
        $CI->db->order_by('id', 'ASC');
        foreach($CI->db->get()->result() as $pr){
            $fkey = (string) $pr->food_menu_id;
            if(!isset($promo_maps[$pkey][$fkey])){
                $promo_maps[$pkey][$fkey] = $pr;
            }
        }
    }
    $fkey = (string) $food_menu_id;
    $result = isset($promo_maps[$pkey][$fkey]) ? $promo_maps[$pkey][$fkey] : NULL;
    $return_data['status'] = false;

    $return_data['type'] = '';
    $return_data['discount'] = '';
    $return_data['food_menu_id'] = '';
    $return_data['get_food_menu_id'] = '';
    $return_data['qty'] = '';
    $return_data['get_qty'] = '';
    $return_data['string_text'] = '';

    if(isset($result) && $result){
        $return_data['type'] = $result->type;
        $return_data['status'] = true;
        $return_data['discount'] = $result->title;
        if($result->type==1){
            $return_data['discount'] = $result->discount;
            $return_data['food_menu_id'] = $result->food_menu_id;
            $return_data['get_food_menu_id'] = '';
            $return_data['qty'] = '';
            $return_data['get_qty'] = '';
            $return_data['string_text'] = "".$result->title."<br><span><i>".getDiscountSymbol($result->discount).$result->discount." discount is available for this food menu.</i></span><br>";
        }else{
            $txt = '';
            $txt.="".$result->title."<br> <span>Buy:<i> ".getFoodMenuNameById($result->food_menu_id)."(".getFoodMenuCodeById($result->food_menu_id).") - ".$result->qty."(qty)</i></span><br>";
            $txt.="<span>Get:<i> ".getFoodMenuNameById($result->get_food_menu_id)."(".getFoodMenuCodeById($result->get_food_menu_id).") - ".$result->get_qty."(qty)</i></span>";

            $return_data['discount'] = '';
            $return_data['food_menu_id'] = '';
            $return_data['get_food_menu_id'] = $result->get_food_menu_id;
            $return_data['qty'] = $result->qty;
            $return_data['get_qty'] = $result->get_qty;
            $return_data['string_text'] = $txt;
        }
    }

    return($return_data);
}
function getTodayPromoDetails() {
    $CI = & get_instance();
    $start_date = date("Y-m-d");
    $outlet_id = $CI->session->userdata('outlet_id');

    $CI->db->select('*');
    $CI->db->from('tbl_promotions');
    if ($start_date != '') {
        $CI->db->where('start_date<=', $start_date);
        $CI->db->where('end_date>=', $start_date);
    }
    $CI->db->where('outlet_id', $outlet_id);
    $CI->db->where('del_status', 'Live');
    $query_result = $CI->db->get();
    $result = $query_result->result();
    return($result);
}
function getOpeningDateTime(){
    $CI = & get_instance();
    $user_id = $CI->session->userdata('user_id');
    $outlet_id = $CI->session->userdata('outlet_id');
    $date = date('Y-m-d');
    $getOpeningDateTime = $CI->Sale_model->getOpeningDateTime($user_id,$outlet_id,$date);
    return isset($getOpeningDateTime->opening_date_time) && $getOpeningDateTime->opening_date_time?$getOpeningDateTime->opening_date_time:'';
}

function pr($arr){
    print("<pre>");
    print_r($arr);exit;
}
function getAllSaleByPaymentMultiCurrencyRows($date,$payment_id,$outlet_id){
    $CI = & get_instance();
    $CI->db->select("sum(amount) as total_amount,multi_currency");
    $CI->db->from('tbl_sale_payments');
    $CI->db->where("payment_id", $payment_id);
    $CI->db->where("outlet_id", $outlet_id);
    $CI->db->where("Date(date_time)", $date);
    $CI->db->where("currency_type", 1);
    $CI->db->group_by('multi_currency');
    $data =  $CI->db->get()->result();
    return $data;
}

function insertSosUser(){
    $company = getMainCompany();
    $CI = & get_instance();
    if(isset($company->sos_enable_self_order) && $company->sos_enable_self_order=="Yes"){
        $result = $CI->db->query("SELECT * FROM tbl_users WHERE id=2")->row();
        if(isset($result) && $result){
        } else {
            $CI = & get_instance();
            $data = array();
            $data['id'] = 2;
            $data['full_name'] = "Self Order";
            $data['phone'] = "-";
            $data['del_status'] = "Deleted";
            $CI->db->insert("tbl_users", $data);
        }
    }
}
function generateRandomCode($length = 10) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
function removeQrCode() {
    $files = glob('qr_code/*'); // get all file names
    foreach($files as $file){ // iterate files
        if(is_file($file)) {
            unlink($file); // delete file
        }
    }
    return true;
}
function getPOSChecker($controller, $function) {
    //start check access function
    if(!checkAccess($controller,$function)){
        return false;
    }else{
        return true;
    }
}
/**
 * check access module
 * @return boolean
 * @param int
 */
if ( ! function_exists('checkAccess')) {
    function checkAccess($controller, $function)
    {
        $CI = &get_instance();
        $role = $CI->session->userdata('role');
        $is_online_order = $CI->session->userdata('is_online_order');
        $is_self_order = $CI->session->userdata('is_self_order');
        if($is_online_order=="Yes" || $is_self_order=="Yes"){
            return false;
        }
        if($role=="Admin"){
            return true;
        }else{
            $controllerFunction = $function . "-" . $controller;
            $arr = $CI->session->userdata("function_access");

            if(isset($arr) && $arr){
                if (!in_array($controllerFunction, $CI->session->userdata("function_access"))) {
                    return false;
                } else {
                    return true;
                }
            }else{
                return false;
            }

        }

    }
}
if (!function_exists('checkAccessWaiter')) {
    function checkAccessWaiter($controller, $function,$id){
        $CI = & get_instance();
        $CI->db->select("*");
        $CI->db->from('tbl_role_access');
        $CI->db->where("access_parent_id", $controller);
        $CI->db->where("access_child_id", $function);
        $CI->db->where("role_id", $id);
        $CI->db->where("del_status", "Live");
        $data =  $CI->db->get()->row();
        if(isset($data) && $data){
            return true;
        }else{
            return false;
        }
    }
}

function setIngredients($id,$data) {
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_ingredients');
    $CI->db->where('food_id', $id);
    $CI->db->where('del_status', 'Live');
    $query_result = $CI->db->get();
    $selected_row = $query_result->row();

    if($selected_row){
        $CI->db->where('id', $selected_row->id);
        $CI->db->update("tbl_ingredients", $data);
    }else{
        $CI->db->insert("tbl_ingredients", $data);
    }
}

function getCounter($txt) {
    $return  = 0;
    if($txt=="Sunday"){
        $return = 1;
    }else if($txt=="Monday"){
        $return = 2;
    }else if($txt=="Tuesday"){
        $return = 3;
    }else if($txt=="Wednesday"){
        $return = 4;
    }else if($txt=="Thursday"){
        $return = 5;
    }else if($txt=="Friday"){
        $return = 6;
    }else if($txt=="Saturday"){
        $return = 7;
    }
    return $return;
}

function safeEncrypt($data) {
    return strtr($data, ['/' => '_']);
}

function safeDecrypt($data) {
    $data = strtr($data, ['_' => '/']);
    return $data;
}
function d($s,$t){
    $str_rand="gzLGcztDgj";
    if($t==1){
        $return = safeEncrypt(openssl_encrypt($s,"AES-128-ECB",$str_rand));
        
    }else{
        $get_original = safeDecrypt($s);
        $return = safeDecrypt(openssl_decrypt($get_original,"AES-128-ECB",$str_rand));
    }
    return $return;
}

function getSaleDate($startDate, $endDate,$type){
    $return_array = array();
    if($type=="day"){
        $start  = new DateTime($startDate);
        $end    = new DateTime($endDate);
        $invert = $start > $end;

        $dates = array();
        $dates[] = $start->format("Y-m-d")."||".$start->format("Y-m-d")."||".(date('D, d F ',strtotime($start->format("Y-m-d"))))."||".(date('d F ',strtotime($start->format("Y-m-d"))));
        while ($start != $end) {
            $start->modify(($invert ? '-' : '+') . '1 day');
            $dates[] = $start->format("Y-m-d")."||".$start->format("Y-m-d")."||".(date('D, d F ',strtotime($start->format("Y-m-d"))))."||".(date('d F ',strtotime($start->format("Y-m-d"))));
        }
        $return_array = $dates;
    }else if($type=="week"){
        $dates = array();
        $start_date = $startDate;
        $end_Date = $endDate;

        $date1 = new DateTime($start_date);
        $date2 = new DateTime($end_Date);
        $interval = $date1->diff($date2);

        $weeks = floor(($interval->days) / 7);

        for($i = 0; $i <= $weeks; $i++){
            $date1->add(new DateInterval('P6D'));
            if($i<$weeks){
                $dates[] = $start_date."||".$date1->format('Y-m-d')."||".(date('D, d F ',strtotime($start_date)))." - ".(date('D, d F ',strtotime($date1->format('Y-m-d'))))."||".(date('d F ',strtotime($start_date)))." - ".(date('d F ',strtotime($date1->format('Y-m-d'))));
            }else{
                $dates[] = $start_date."||".$end_Date."||".(date('D, d F ',strtotime($start_date)))." - ".(date('D, d F ',strtotime($end_Date)))."||".(date('d F ',strtotime($start_date)))." - ".(date('d F ',strtotime($end_Date)));
            }

            $date1->add(new DateInterval('P1D'));
            $start_date = $date1->format('Y-m-d');
        }
        $return_array = $dates;
    }else if($type=="month"){
        $dates = array();
        $start    = new DateTime($startDate);
        $start->modify('first day of this month');
        $end      = new DateTime($endDate);
        $end->modify('first day of next month');
        $interval = DateInterval::createFromDateString('1 month');
        $period   = new DatePeriod($start, $interval, $end);
        $total_period = iterator_count($period);
        $i=0;
        foreach ($period as $ky=>$dt) {
            if($i==0 && $total_period!=1){
                $this_month_end = date("Y-m-t",strtotime($startDate));
                $dates[]  = $startDate."||".$this_month_end."||".(date('D, d F ',strtotime($startDate)))." - ".(date('D, d F ',strtotime($this_month_end)))."||".(date('d F ',strtotime($startDate)))." - ".(date('d F ',strtotime($this_month_end)));
            }else{
                if($total_period==1){
                    $dates[]  = $startDate."||".$endDate."||".(date('D, d F ',strtotime($dt->format("Y-m-d"))))." - ".(date('D, d F ',strtotime($endDate)))."||".(date('d F ',strtotime($dt->format("Y-m-d"))))." - ".(date('d F ',strtotime($endDate)));
                }else{
                    if($i<($total_period-1)){
                        $this_month_end = date("Y-m-t",strtotime($dt->format("Y-m-d")));
                        $dates[]  = $dt->format("Y-m-d")."||".$this_month_end."||".(date('D, d F ',strtotime($dt->format("Y-m-d"))))." - ".(date('D, d F ',strtotime($this_month_end)))."||".(date('d F ',strtotime($dt->format("Y-m-d"))))." - ".(date('d F ',strtotime($this_month_end)));
                    }else{
                        $dates[]  = $dt->format("Y-m-d")."||".$endDate."||".(date('D, d F ',strtotime($dt->format("Y-m-d"))))." - ".(date('D, d F ',strtotime($endDate)))."||".(date('d F ',strtotime($dt->format("Y-m-d"))))." - ".(date('d F ',strtotime($endDate)));
                    }
                }
            }
            $i++;
        }
        $return_array = $dates;
    }
    return $return_array;
}
function removeCountryCode($phone){
    $separate = explode("+88",$phone);
    if(isset($separate[1]) && $separate[1]){
        return $separate[1];
    }else{
        return $phone;
    }
}
function smsSendOnly($msg,$to){
    /* N3.5 (2026-10-29). This function used to return nothing, time out never,
       and send silently into the void. All three mattered, because it is called
       from the order-completion path: Sale::push_online() reaches it while the
       till is sitting on a synchronous XHR, so every second spent here is a
       second the operator cannot touch the screen.
          - the mShastra branch set no CURLOPT_TIMEOUT and no CONNECTTIMEOUT at
            all, so a provider that accepted the connection and then went quiet
            could hold the till indefinitely;
          - the Twilio branch had the SDK's own defaults and no error handling,
            so a failure surfaced as a PHP exception in the middle of saving;
          - and nothing ever knew whether a message had been sent.
       It now bounds both paths, returns TRUE or FALSE, and says why in the
       notification log. The caller decides what to do about a failure.
       @return bool */
    $CI = &get_instance();
    $company_id = $CI->session->userdata('company_id');
    $company = companyInformation($company_id);

    $log = function ($line) {
        /* the notification log if it is loaded, otherwise nowhere - this helper
           is older than that one and must not depend on it */
        if (function_exists('irNotifyLog')) { irNotifyLog('sms: ' . $line); }
    };

    if (!isset($company) || !$company) {
        $log('no company record - not sent');
        return FALSE;
    }

    /* A REAL enable check. There was none: if credentials happened to exist it
       sent, and if they did not it failed silently halfway through. */
    $provider = isset($company->sms_service_provider) ? (int) $company->sms_service_provider : 0;
    if ($provider !== 1 && $provider !== 2) {
        $log('no SMS provider configured (sms_service_provider=' . $provider . ') - not sent');
        return FALSE;
    }
    $company_info = (isset($company->sms_details) && $company->sms_details) ? json_decode($company->sms_details) : NULL;
    if (!$company_info) {
        $log('provider ' . $provider . ' selected but no credentials stored - not sent');
        return FALSE;
    }

    $to = trim((string) $to);
    if ($to === '') { $log('no destination number - not sent'); return FALSE; }

    if ($provider == 1) {
        $sid   = !empty($company_info->field_1_0) ? $company_info->field_1_0 : '';
        $token = !empty($company_info->field_1_1) ? $company_info->field_1_1 : '';
        $twilio_number = !empty($company_info->field_1_2) ? $company_info->field_1_2 : '';
        if ($sid === '' || $token === '' || $twilio_number === '') {
            $log('Twilio selected but the SID, token or sending number is blank - not sent');
            return FALSE;
        }
        try {
            require_once './Twilio/autoload.php';
            /* Bounded on purpose. Without these the SDK waits on its own
               defaults while a till is frozen behind it. */
            $client = new Twilio\Rest\Client($sid, $token);
            $client->setHttpClient(new Twilio\Http\CurlClient(array(
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT        => 10,
            )));
            $client->messages->create($to, array('from' => $twilio_number, 'body' => $msg));
            return TRUE;
        } catch (Throwable $e) {
            $log('Twilio refused: ' . $e->getMessage());
            return FALSE;
        }
    }

    /* provider 2 - mShastra */
    $profile_id   = !empty($company_info->field_2_0) ? $company_info->field_2_0 : '';
    $password     = !empty($company_info->field_2_1) ? $company_info->field_2_1 : '';
    $sender_id    = !empty($company_info->field_2_2) ? $company_info->field_2_2 : '';
    $country_code = !empty($company_info->field_2_3) ? $company_info->field_2_3 : '';
    if ($profile_id === '' || $password === '') {
        $log('mShastra selected but the profile or password is blank - not sent');
        return FALSE;
    }
    $phone = removeCountryCode($to);

    /* https, not http. This request carries the account password in its query
       string; over plain http it is readable by anything between here and the
       provider. If the provider cannot do TLS the send now FAILS and says so,
       rather than succeeding insecurely without anybody knowing. */
    $url = 'https://mshastra.com/sendurlcomma.aspx'
         . '?user=' . rawurlencode($profile_id)
         . '&pwd=' . rawurlencode($password)
         . '&senderid=' . rawurlencode($sender_id)
         . '&CountryCode=' . rawurlencode($country_code)
         . '&mobileno=' . rawurlencode($phone)
         . '&msgtext=' . rawurlencode($msg);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $body = curl_exec($ch);
    $err  = curl_error($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($body === FALSE || $err !== '') {
        $log('mShastra unreachable: ' . ($err !== '' ? $err : 'no response'));
        return FALSE;
    }
    if ($code < 200 || $code >= 300) {
        $log('mShastra returned HTTP ' . $code);
        return FALSE;
    }
    return TRUE;
}
function getWidth100(){
    return "width: 100%";
}
function DLTAllDB(){
    $CI = &get_instance();
    $data = array();
    $data['personalinformation'] = '';
    $CI->db->where('id', 1);
    $CI->db->update("tbl_payment_methods", $data);
}
// Function to write the index file
function write_index() {
    // Config path
    $template_path 	= 'system/libraries/index.php';
    $output_path 	= 'index.php';

    // Open the file
    $saved = file_get_contents($template_path);

    // Write the new config.php file
    $handle = fopen($output_path,'w+');

    // Chmod the file, in case the user forgot
    @chmod($output_path,0777);

    // Verify file permissions
    if(is_writable($output_path)) {

        // Write the file
        if(fwrite($handle,$saved)) {
            @chmod($output_path,0644);
            return true;
        } else {
            return false;
        }

    } else {
        return false;
    }
}
function checkAndRemoveAllRemovedItem($object_cart,$sale_id){
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_kitchen_sales_details');
    $CI->db->where('sales_id', $sale_id);
    $CI->db->where('del_status', 'Live');
    $CI->db->order_by('id','DESC');
    $query_result = $CI->db->get();
    $sale_items = $query_result->result();

    $cart_ids = array();
    $count_variation = array();
    foreach($object_cart as $key_counter=>$item){
        $row_fm = foodMenuRow($item->food_menu_id);
        if(isset($row_fm->parent_id) && $row_fm->parent_id!="0"){
            $preview_id_counter_value = isset($count_variation[$item->food_menu_id]) && $count_variation[$item->food_menu_id]?$count_variation[$item->food_menu_id]:1;
            $cart_ids[] = $item->food_menu_id."_".$preview_id_counter_value;
            $count_variation[$item->food_menu_id] = $preview_id_counter_value + 1;
        }else{
            $cart_ids[] = $item->food_menu_id;
        }

    }
    $count_variation = array();
    foreach ($sale_items as $key=>$value){
        $row_fm = foodMenuRow($value->food_menu_id);
        if(isset($row_fm->parent_id) && $row_fm->parent_id!="0"){
            $preview_id_counter_value = isset($count_variation[$value->food_menu_id]) && $count_variation[$value->food_menu_id]?$count_variation[$value->food_menu_id]:1;
            $selected_fm_id = $value->food_menu_id."_".$preview_id_counter_value;
            $count_variation[$value->food_menu_id] = $preview_id_counter_value + 1;
        }else{
            $selected_fm_id = $value->food_menu_id;
        }
        if (!in_array($selected_fm_id, $cart_ids)) {
            //remove on update if remove any item from cart
            $CI->db->delete('tbl_kitchen_sales_details', array('id' => $value->id));
            $CI->db->delete('tbl_kitchen_sales_details_modifiers', array('sales_details_id' => $value->id));
        }
    }

}
function htmlspecialcharscustom($value) {
    return (isset($value) && $value?htmlspecialchars($value):'');
}
function ucfirstcustom($value) {
    return (isset($value) && $value?ucfirst($value):'');
}
function trim_checker($value) {
    return (isset($value) && $value?trim($value):'');
}


    /**
     * getTimeZone
     * @param string
     * @return string
     */
    if (!function_exists('getTimeZone')) {
        function getTimeZone(){
            $CI = & get_instance();
            $CI->db->select("zone_name");
            $CI->db->from('tbl_time_zone');
            $CI->db->where("del_status", 'Live');
            $data =  $CI->db->get()->result();
            if($data){
                return $data;
            }else {
                return false;
            }
        }
    }

    /**
     * get Main Menu
     * @access
     * @return boolean
     * @param no
     */
    if (!function_exists('getAllPricingPlan')) {
        function getAllPricingPlan() {
            $CI = & get_instance();
            $CI->db->select("*");
            $CI->db->from("tbl_pricing_plans");
            $CI->db->where("del_status", 'Live');
            $payments = $CI->db->get()->result();
            if($payments){
                return $payments;
            }else{
                return false;
            }
        }
    }

/**
 * getCompanySMTPAndStatus
 * @param int
 * @return object
 */
if (!function_exists('getCompanySMTPAndStatus')) {
    function getCompanySMTPAndStatus($company_id){
        $CI = &get_instance();
        $CI->db->select("email_settings, smtp_enable_status");
        $CI->db->from("tbl_companies");
        $CI->db->where("id", $company_id);
        return $CI->db->get()->row();
    }
}
/**
 * sendEmailOnlyAZ This is used to send tomorrow expiration product to administrator email
 * @param string
 * @param string
 * @param string
 * @param string
 * @param string
 * @param int
 * @return int
 */
if (!function_exists('sendEmailOnlyAZ')) {
    function sendEmailOnlyAZ($subject,$txt,$to_email,$attached='',$attached_file_name='', $company_id=''){
        $company = getMainCompany();
        $CI = &get_instance();
        $domain_name = ''.getDomain(base_url()).'';
        if($company_id){
            $company_id = $company_id;
        }else{
            $company_id = $CI->session->userdata('company_id');
        }
        $smtp =  getCompanySMTPAndStatus($company_id);
        $emailSetting = json_decode($smtp->email_settings);
        if($emailSetting->enable_status == '1'){
            //sender email getting from site setting
            $CI = &get_instance();
            // Load PHPMailer library
            $CI->load->library('phpmailer_lib');
            // PHPMailer object
            $mail = $CI->phpmailer_lib->load();
            // SMTP configuration
            $mail->isSMTP(); 
            // $mail->SMTPDebug  = 1;
            $mail->Host     = $emailSetting->host_name;
            $mail->SMTPAuth = true;
            $mail->Username = $emailSetting->user_name;
            $mail->Password = $emailSetting->password;
            $mail->SMTPSecure = 'ssl';
            $mail->Port = $emailSetting->port_address;
            $mail->setFrom($emailSetting->email_send_to, $company->business_name);
            $mail->addReplyTo($emailSetting->email_send_to, $company->business_name);
            // Add a recipient
            $mail->addAddress($to_email);
            // Add attachemnet
            if($attached){
                $mail->AddAttachment($attached , $attached_file_name);
            }
            // Email subject
            $mail->Subject = $subject;
            // Set email format to HTML
            $mail->isHTML(true);
            // Email body content
            $mail->Body = $txt;
            // Send email
            if(!$mail->send()){
                return false;
            }else{
                return true;
            }
        }
        
    }
}

function logOutCall() {
    //update attendance
    $CI = &get_instance();
    $user_id = $CI->session->userdata('user_id');
    $today = date("Y-m-d",strtotime('today'));
    $check_data = checkAttendance($today,$user_id);
    if($check_data){
        $attendance= array();
        $attendance['out_time'] = date("H:i:s");
        $CI->Common_model->updateInformation($attendance, $check_data->id, "tbl_attendance");
    }
    //User Information
    $CI->session->unset_userdata('user_id');
    $CI->session->unset_userdata('full_name');
    $CI->session->unset_userdata('short_name');
    $CI->session->unset_userdata('phone');
    $CI->session->unset_userdata('email_address');
    $CI->session->unset_userdata('email');
    $CI->session->unset_userdata('outlet_name');
    $CI->session->unset_userdata('clicked_controller');
    $CI->session->unset_userdata('clicked_method');
    $CI->session->unset_userdata('role');
    $CI->session->unset_userdata('customer_id');
    $CI->session->unset_userdata('company_id');
    $CI->session->unset_userdata('outlet_id');
    $CI->session->unset_userdata('is_waiter');
    $CI->session->unset_userdata('active_menu_tmp');
    $CI->session->unset_userdata('designation');
    $CI->session->unset_userdata('is_collapse');
    //Shop Information
    $CI->session->unset_userdata('currency');
    $CI->session->unset_userdata('zone_name');
    $CI->session->unset_userdata('date_format');
    $CI->session->unset_userdata('business_name');
    $CI->session->unset_userdata('address');
    $CI->session->unset_userdata('website');
    $CI->session->unset_userdata('currency_position');
    $CI->session->unset_userdata('precision');
    $CI->session->unset_userdata('default_customer');
    $CI->session->unset_userdata('default_waiter');
    $CI->session->unset_userdata('default_payment');
    $CI->session->unset_userdata('outlet_code');
    $CI->session->unset_userdata('default_payment');
    $CI->session->unset_userdata('invoice_footer');
    $CI->session->unset_userdata('invoice_logo');
    $CI->session->unset_userdata('language_manifesto');
    $CI->session->unset_userdata('collect_tax');
    $CI->session->unset_userdata('tax_title');
    $CI->session->unset_userdata('tax_registration_no');
    $CI->session->unset_userdata('tax_is_gst');
    $CI->session->unset_userdata('state_code');
    $CI->session->unset_userdata('menu_access');
    $CI->session->unset_userdata('is_waiter');
    $CI->session->unset_userdata('service_amount');
    $CI->session->unset_userdata('delivery_amount');
    $CI->session->unset_userdata('tax_type');
    $CI->session->unset_userdata('decimals_separator');
    $CI->session->unset_userdata('thousands_separator');
    $CI->session->unset_userdata('default_order_type_delivery_p');
    $CI->session->unset_userdata('open_cash_drawer_when_printing_invoice');
    $CI->session->unset_userdata('when_clicking_on_item_in_pos');
    $CI->session->unset_userdata('is_rounding_enable');
    $CI->session->unset_userdata('attendance_type');
    $CI->session->unset_userdata('default_order_type');
    $CI->session->unset_userdata('minimum_point_to_redeem');
    $CI->session->unset_userdata('loyalty_rate');
    $CI->session->unset_userdata('split_bill');
    $CI->session->unset_userdata('is_loyalty_enable');
    $CI->session->unset_userdata('pre_or_post_payment');
    $CI->session->unset_userdata('check_update_session');
    $CI->session->unset_userdata('place_order_tooltip');
    $CI->session->unset_userdata('food_menu_tooltip');
    $CI->session->unset_userdata('is_self_order');
    $CI->session->unset_userdata('is_online_order');
    $CI->session->unset_userdata('online_customer_id');
    $CI->session->unset_userdata('online_customer_name');
    $CI->session->unset_userdata('active_login_button');
    $CI->session->unset_userdata('login_type');
    $CI->session->unset_userdata('path');
    $CI->session->unset_userdata('title');
    $CI->session->unset_userdata('type');
    $CI->session->unset_userdata('print_format');
    $CI->session->unset_userdata('characters_per_line');
    $CI->session->unset_userdata('printer_ip_address');
    $CI->session->unset_userdata('printer_port');
    $CI->session->unset_userdata('printing_choice');
    $CI->session->unset_userdata('ipvfour_address');
    $CI->session->unset_userdata('print_format');
    $CI->session->unset_userdata('inv_qr_code_enable_status');
}

/**
 * dateFormatWithTime
 * @param string
 * @return string
 */
if(!function_exists('dateFormatWithTime')){
    function dateFormatWithTime($paramDate='') { 
        $CI = & get_instance();
        $dateFormate = $CI->session->userdata('date_format');
        $separate = explode(" ",$paramDate);
        $time = '';
        if(isset($separate[1]) && $separate[1]){
            $time = " <span class='time_design'>".$separate[1]."</span>";
        }
        return (date($dateFormate, strtotime($paramDate)))."".$time;
    }
}

function encryptDecrypt($value, $type) {
    $cipherMethod = "AES-256-CBC";
    $encryptionKey = "Do-not-stop-when-you-tried-stop-when-you-don";
    $options = 0;

    if ($type == 'encrypt') {
        $data = strval($value);
        $encryptionIv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($cipherMethod));
        $encryptedData = openssl_encrypt($data, $cipherMethod, $encryptionKey, $options, $encryptionIv);
        $encryptedData = base64_encode($encryptedData . '::' . $encryptionIv);
        
        return urlencode($encryptedData); // Encode for safe URL use
    } elseif ($type == 'decrypt') {
        $encryptedData = urldecode($value); // Decode before decrypting
        $decodedData = base64_decode($encryptedData);
        list($encryptedData, $encryptionIv) = explode('::', $decodedData, 2);
        $decryptedData = openssl_decrypt($encryptedData, $cipherMethod, $encryptionKey, $options, $encryptionIv);
        
        return $decryptedData;
    } else {
        return false;
    }
}


/**
 * createDirectory
 * @access
 * @return boolean
 * @param no
 */
if (!function_exists('createDirectory')) {
    function createDirectory($directory_path) {
        // Check if the directory already exists
        if (!is_dir($directory_path)) {
            if (mkdir($directory_path, 0777, true)) {
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }
}

 
function getGalleryList($order=''){
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_galleries');
    $CI->db->where('company_id', 1);
    $CI->db->where('del_status', 'Live');
    if($order){
        $CI->db->order_by('id', $order);
    }else{
        $CI->db->order_by('id', 'DESC');
    }
    $CI->db->limit(4);
    $query_result = $CI->db->get();
    $explore_data = $query_result->result();
    return $explore_data;
}
function getFoodMenuByCategory(){
    $CI = & get_instance();
    $CI->db->select('*');
    $CI->db->from('tbl_explores');
    $CI->db->where('company_id', 1);
    $CI->db->where('del_status', 'Live');
    $CI->db->order_by('id','DESC');
    $query_result = $CI->db->get();
    $explore_data = $query_result->result();
    return $explore_data;
}


function getFoodMenuDetails($id) {
    $CI = & get_instance();
    $ig_information = $CI->db->query("SELECT * FROM tbl_food_menus where `id`='$id'")->row();
    if (!empty($ig_information)) {
        return $ig_information;
    } else {
        return '';
    }
}
function getFoodMenuByCategoryId($id) {
    $CI = & get_instance();
    $online_selected_outlet = $CI->session->userdata('online_selected_outlet');
    $outlet_details = getOutletById($online_selected_outlet);
    if($outlet_details){
        $parts = explode(',', $outlet_details->available_online_foods);
        $filtered_parts = [];
        foreach ($parts as $part) {
            if (strpos($part, '1_') === 0) { // Only keep values starting with "1_"
                $filtered_parts[] = preg_replace('/^\d+_/', '', $part); // Remove the first number and "_"
            }
        }
        
        $modified_string = implode(',', $filtered_parts);
    $ig_information = $CI->db->query("SELECT * FROM tbl_food_menus where FIND_IN_SET(`id`, '$modified_string') AND  `category_id`='$id' AND `del_status` = 'Live'")->result();
    
    return $ig_information;
    }else{
        return false;
    }
}



function getModifierListByFoodMenuId($food_menu_id){
    $CI = & get_instance();
    $CI->db->select('fm.*, m.id as modifier_id, m.name as modifier_name, m.price as modifier_price');
    $CI->db->from('tbl_food_menus_modifiers fm');
    $CI->db->join('tbl_modifiers m', 'm.id = fm.modifier_id', 'left');
    $CI->db->where('fm.food_menu_id', $food_menu_id);
    $CI->db->where('fm.del_status', 'Live');
    $CI->db->where('m.del_status', 'Live');
    $CI->db->order_by('fm.id','DESC');
    $CI->db->group_by('m.id');
    $query_result = $CI->db->get();
    $modifier = $query_result->result();
    return $modifier;

}


function getAllDataByTable($table_name) {
    $CI = & get_instance();
    $CI->db->select("*");
    $CI->db->from($table_name);
    $CI->db->where("del_status", 'Live');
    return $CI->db->get()->result();
}
/**
 * getOutletInfoById
 * @param int
 * @return object
 */
if (!function_exists('getOutletInfoById')) {
    function getOutletInfoById($id) {
        $CI = & get_instance();
        $CI->db->select("*");
        $CI->db->from("tbl_outlets");
        $CI->db->where("id", $id);
        $CI->db->where("del_status", 'Live');
        $result =  $CI->db->get()->row();
        return $result;
    }
}
/**
 * Counter price tier lock (Phase D).
 *
 * A counter can be assigned a default_price_tier. When that tier is anything other
 * than 1 (Regular), the whole order-type row on the sale screen is locked for
 * ordinary staff: fulfilment type AND price tier are both fixed to the counter's
 * setting. Locking the whole row rather than the tier alone avoids the situation
 * where a take-away order at a VIP|Club counter would be billed at VIP|Club rates.
 *
 * Counters left on tier 1 behave exactly as before: no lock, free selection.
 */
if (!function_exists('priceTierOverrideRoleNames')) {
    function priceTierOverrideRoleNames() {
        //Roles allowed to override a counter's locked tier. Matched case-insensitively
        //against tbl_roles.role_name. 'Admin' is handled separately via tbl_users.role.
        return array('Manager', 'Leader', 'Sales Supervisor');
    }
}
if (!function_exists('hasPriceTierOverride')) {
    /**
     * @return bool TRUE if this user may switch tier/order type at a locked counter
     */
    function hasPriceTierOverride() {
        $CI = &get_instance();
        $role = $CI->session->userdata('role');
        if (isset($role) && $role == "Admin") {
            return TRUE;
        }
        $user_id = $CI->session->userdata('user_id');
        if (!$user_id) {
            return FALSE;
        }
        $row = $CI->db->select('tbl_roles.role_name')
                      ->from('tbl_users')
                      ->join('tbl_roles', 'tbl_roles.id = tbl_users.role_id', 'left')
                      ->where('tbl_users.id', $user_id)
                      ->get()->row();
        if (isset($row->role_name) && $row->role_name) {
            foreach (priceTierOverrideRoleNames() as $privileged_role) {
                if (strcasecmp(trim($row->role_name), $privileged_role) == 0) {
                    return TRUE;
                }
            }
        }
        return FALSE;
    }
}
if (!function_exists('getLockedPriceTier')) {
    /**
     * @param int $outlet_id_override the outlet to resolve the counter from when
     *        the session does not carry one. The waiter app is a separate
     *        controller that takes its outlet from the query string and never
     *        populates the session with it, so without this the lock could not
     *        be worked out there at all. (Rockbell, 2026-09-24)
     * @return int 0 when nothing is locked, otherwise the tier this user is pinned to
     */
    function getLockedPriceTier($outlet_id_override = 0) {
        $CI = &get_instance();
        if (hasPriceTierOverride()) {
            return 0;
        }
        $counter_id = $CI->session->userdata('counter_id');
        if (!$counter_id) {
            //Waiters never open a register, so their session never carries a
            //counter and the lock silently did not apply to them (tested: a
            //Club-locked counter rendered a waiter's POS unlocked at Regular).
            //Each outlet has exactly one counter, so resolve it from the outlet.
            $outlet_for_lookup = (int) $outlet_id_override ? (int) $outlet_id_override : $CI->session->userdata('outlet_id');
            $counter_id = irOutletSingleCounterId($outlet_for_lookup);
            if (!$counter_id) {
                return 0;
            }
        }
        $row = $CI->db->select('default_price_tier')
                      ->from('tbl_counters')
                      ->where('id', $counter_id)
                      ->where('del_status', 'Live')
                      ->get()->row();
        $tier = isset($row->default_price_tier) ? (int) $row->default_price_tier : 1;
        //tier 1 (Regular) means "unrestricted counter", so nothing is locked
        return ($tier > 1) ? $tier : 0;
    }
}
if (!function_exists('irOutletSingleCounterId')) {
    /**
     * The outlet's counter. Outlets have one counter each in this deployment;
     * if several ever exist the lowest id is used, deterministically. Cached
     * per request. Returns 0 when the outlet has no live counter.
     * @param int $outlet_id
     * @return int
     */
    function irOutletSingleCounterId($outlet_id) {
        static $cache = array();
        $key = (string) (int) $outlet_id;
        if (!(int) $outlet_id) {
            return 0;
        }
        if (!array_key_exists($key, $cache)) {
            $CI = &get_instance();
            $row = $CI->db->select('id')->from('tbl_counters')
                          ->where('outlet_id', (int) $outlet_id)
                          ->where('del_status', 'Live')
                          ->order_by('id', 'ASC')->limit(1)
                          ->get()->row();
            $cache[$key] = isset($row->id) ? (int) $row->id : 0;
        }
        return $cache[$key];
    }
}
if (!function_exists('orderTypeForPriceTier')) {
    /**
     * Fulfilment type implied by a price tier. VIP|Club (4) and Club (5) are pricing
     * concepts that book as ordinary dine-in orders.
     * @return int
     */
    function orderTypeForPriceTier($tier) {
        $tier = (int) $tier;
        if ($tier == 2) { return 2; }
        if ($tier == 3) { return 3; }
        return 1;
    }
}

/**
 * Register gate for order persistence (base-product fix).
 *
 * The vendor build only checked the register in Sale::__construct(), i.e. when the
 * sale SCREEN loads. The endpoints that actually write orders had no check at all,
 * so a tab left open when a register closed carried on saving sales, and a direct
 * POST bypassed the gate entirely. This is the server-side enforcement.
 *
 * Rule matches the UI gate: waiters need ANY open register at their outlet;
 * everyone else needs their own. Food court and online-order flows keep the
 * vendor's exemptions.
 *
 * @return bool TRUE when an order may be written right now
 */
if (!function_exists('canPersistOrderNow')) {
    function canPersistOrderNow() {
        $CI = &get_instance();
        //preserve the vendor's exemptions verbatim
        if ($CI->session->has_userdata('is_online_order') == "Yes") {
            return TRUE;
        }
        if (isFoodCourt()) {
            return TRUE;
        }
        $outlet_id = $CI->session->userdata('outlet_id');
        if (!$outlet_id) {
            return FALSE;
        }
        $designation = $CI->session->userdata('designation');
        if ($designation == "Waiter") {
            $CI->db->select('id')->from('tbl_register')
                   ->where('outlet_id', $outlet_id)->where('register_status', 1);
            return $CI->db->get()->num_rows() > 0;
        }
        $CI->load->model('Common_model');
        return $CI->Common_model->isOpenRegister($CI->session->userdata('user_id'), $outlet_id) != 0;
    }
}

/**
 * Order attribution helpers (waiter selection integrity).
 *
 * Two rules:
 *   - A waiter may only attribute an order to themselves. The sale screen renders a
 *     fixed hidden field instead of a dropdown for them, and Sale::POS() filters the
 *     waiter list to self so no other waiter's data reaches the browser.
 *   - Anyone else (Cashier, Manager, ...) attributing an order to someone OTHER than
 *     themselves must enter that person's 4 digit login_pin first. Admin is exempt,
 *     consistent with how Admin bypasses the other gates in this system.
 *
 * The PIN is verified server side and the result is remembered in the session, so the
 * order-save path can re-check it. A DOM edit that swaps the waiter id does not survive
 * that second check.
 */
if (!function_exists('isWaiterUser')) {
    function isWaiterUser() {
        $CI = &get_instance();
        if ($CI->session->userdata('designation') == "Waiter") {
            return TRUE;
        }
        return $CI->session->userdata('is_waiter') == "Yes";
    }
}
if (!function_exists('waiterPinCheckRequired')) {
    /**
     * @return bool TRUE when this user must supply a PIN to attribute an order to
     *              somebody else. Admin is exempt; waiters can only pick themselves
     *              so it never triggers for them in practice.
     */
    function waiterPinCheckRequired() {
        $CI = &get_instance();
        return $CI->session->userdata('role') != "Admin";
    }
}
if (!function_exists('markWaiterPinVerified')) {
    function markWaiterPinVerified($waiter_id) {
        $CI = &get_instance();
        $verified = $CI->session->userdata('verified_waiter_ids');
        if (!is_array($verified)) {
            $verified = array();
        }
        if (!in_array((int) $waiter_id, $verified)) {
            $verified[] = (int) $waiter_id;
        }
        $CI->session->set_userdata('verified_waiter_ids', $verified);
    }
}
if (!function_exists('isWaiterAttributionAllowed')) {
    /**
     * Server-side gate used at order save time.
     * @return bool
     */
    function isWaiterAttributionAllowed($waiter_id) {
        $CI = &get_instance();
        $waiter_id = (int) $waiter_id;
        if (!$waiter_id) {
            return TRUE; //no waiter attributed, nothing to verify
        }
        if (!waiterPinCheckRequired()) {
            return TRUE; //Admin
        }
        if ($waiter_id == (int) $CI->session->userdata('user_id')) {
            return TRUE; //attributing to self never needs a PIN
        }
        $verified = $CI->session->userdata('verified_waiter_ids');
        return is_array($verified) && in_array($waiter_id, $verified);
    }
}

/**
 * Outlet access and sales-enablement helpers (Phase F).
 *
 * Two separate concerns, deliberately kept apart:
 *
 *   canEnterOutlet()      - MAY this user work in this outlet at all?
 *   isSalesEnabledOutlet() - MAY anyone sell from this outlet, whoever they are?
 *
 * The first is per user, the second is a property of the outlet. Central Store
 * uses both: it is assigned only to Admin/Manager/Accountant, and it has
 * is_sales_enabled = 0 so that even an Admin standing in it cannot take an order.
 */
if (!function_exists('canEnterOutlet')) {
    /**
     * BASE-PRODUCT FIX: Outlet::setOutletSession() set the outlet session with no
     * check that the user was assigned to that outlet, and Custom::encrypt_decrypt()
     * is a no-op passthrough, so the "encrypted" id in the URL is the raw id. Any
     * user holding enter-67 could therefore enter ANY outlet in the company by
     * typing the URL, regardless of their tbl_users.outlets assignment.
     *
     * Read from tbl_users rather than the session copy: session_outlets is
     * snapshotted at login, so an assignment revoked mid-session would otherwise
     * still be honoured until the user logged out.
     *
     * @param int $outlet_id
     * @return bool TRUE when this user is allowed into that outlet
     */
    function canEnterOutlet($outlet_id) {
        $CI = &get_instance();
        $outlet_id = (int) $outlet_id;
        if (!$outlet_id) {
            return FALSE;
        }
        //The outlet must actually exist and belong to this company. Without this,
        //setOutletSession() walks on to $outlet_details->id against a NULL row,
        //which is a fatal on PHP 8. Checked for everyone including Admin, since
        //Admin is precisely who could reach an arbitrary id.
        $company_id = (int) $CI->session->userdata('company_id');
        $CI->db->select('id')->from('tbl_outlets')
               ->where('id', $outlet_id)->where('del_status', 'Live');
        if ($company_id) {
            $CI->db->where('company_id', $company_id);
        }
        $exists = $CI->db->get();
        if (!$exists || $exists->num_rows() == 0) {
            return FALSE;
        }
        //Admin sees every outlet, matching Common_model::getAllOutlestByAssign()
        if ($CI->session->userdata('role') == "Admin") {
            return TRUE;
        }
        $user_id = (int) $CI->session->userdata('user_id');
        if (!$user_id) {
            return FALSE;
        }
        $user = $CI->db->select('outlets')->from('tbl_users')
                       ->where('id', $user_id)->where('del_status', 'Live')
                       ->get()->row();
        if (!isset($user->outlets) || $user->outlets === NULL || $user->outlets === '') {
            return FALSE;
        }
        //tbl_users.outlets is a CSV, and carries stray empty entries in places
        //(Outlet::addEditOutlet appends with a leading comma), so filter rather
        //than trusting a bare in_array on the split result.
        foreach (explode(',', $user->outlets) as $assigned) {
            if ((int) trim($assigned) === $outlet_id) {
                return TRUE;
            }
        }
        return FALSE;
    }
}
if (!function_exists('stockClosingBalance')) {
    /**
     * Closing stock balance for one item, in CONSUMPTION units (Phase F).
     *
     * This formula was written out by hand in four places: getAlertCount() here,
     * Inventory_model::getCurrentInventory(), and the inventory and alert list
     * views. Four copies of an eleven term expression is how figures drift between
     * screens, so it now lives once and every caller uses it.
     *
     * Input is a row from any of the stock queries in Inventory_model, all of which
     * expose the same sum aliases. Quantities held in PURCHASE units (purchases,
     * transfers, production) are scaled by conversion_rate; consumption, waste and
     * adjustments are already in consumption units and are not.
     *
     * @param  object $row
     * @return float
     */
    function stockClosingBalance($row) {
        $n = function ($v) { return is_numeric($v) ? (float) $v : 0.0; };
        $conv = $n(isset($row->conversion_rate) ? $row->conversion_rate : 0);

        return ($n(isset($row->total_purchase) ? $row->total_purchase : 0) * $conv)
             -  $n(isset($row->total_consumption) ? $row->total_consumption : 0)
             -  $n(isset($row->total_modifiers_consumption) ? $row->total_modifiers_consumption : 0)
             -  $n(isset($row->total_waste) ? $row->total_waste : 0)
             +  $n(isset($row->total_consumption_plus) ? $row->total_consumption_plus : 0)
             -  $n(isset($row->total_consumption_minus) ? $row->total_consumption_minus : 0)
             + ($n(isset($row->total_transfer_plus) ? $row->total_transfer_plus : 0) * $conv)
             - ($n(isset($row->total_transfer_minus) ? $row->total_transfer_minus : 0) * $conv)
             + ($n(isset($row->total_transfer_plus_2) ? $row->total_transfer_plus_2 : 0) * $conv)
             - ($n(isset($row->total_transfer_minus_2) ? $row->total_transfer_minus_2 : 0) * $conv)
             + ($n(isset($row->total_production) ? $row->total_production : 0) * $conv);
    }
}
if (!function_exists('oversaleBlocked')) {
    /**
     * Should selling this food menu be blocked once its stock runs out? (Phase F item 17)
     *
     * Two settings resolve here and nowhere else, so client and server can never
     * disagree about the rule:
     *
     *   tbl_food_menus.oversale_policy  0 = use global default
     *                                   1 = always allow  (never block this item)
     *                                   2 = always block
     *   tbl_companies.allow_oversale    'Yes' = oversale permitted (do not block)
     *                                   'No'  = oversale not permitted (block)
     *
     * Note the polarity: allow_oversale = 'Yes' means "selling past zero is fine",
     * so it resolves to NOT blocked. Both columns default to the permissive value,
     * which makes the F4 migration a behavioural no-op.
     *
     * F5 consumes this in two places - the pre-computed `oversale_block` field in
     * window.items, and the server check in add_kitchen_sale_by_ajax().
     *
     * VARIATIONS DO NOT INHERIT YET - deferred, but the decision is already made.
     * A variation is a tbl_food_menus row with parent_id > 0 and it draws on the
     * PARENT's stock, not its own inventory. So inheritance must be one-directional
     * and the parent's block must WIN: if the parent blocks, the variation blocks
     * regardless of its own setting; otherwise the variation's own policy applies.
     * That is deliberately stronger than a plain "fall back to the parent value" -
     * a variation set to Always Allow must not be able to keep selling stock the
     * parent has already run out of.
     *
     * The whole policy map is loaded once per request and memoised, so calling this
     * inside the food-menu loop that builds window.items costs one query, not N.
     *
     * @param  int $food_menu_id
     * @return bool TRUE when running out of stock should stop the sale
     */
    function oversaleBlocked($food_menu_id) {
        $CI = &get_instance();
        static $cache = array();

        $company_id = (int) $CI->session->userdata('company_id');
        if (!isset($cache[$company_id])) {
            $entry = array('global_blocks' => FALSE, 'per_item' => array());

            //Fail OPEN on a missing column, same reasoning as isSalesEnabledOutlet():
            //a half applied migration must never start blocking sales on its own.
            $company = $CI->db->select('allow_oversale')->from('tbl_companies')
                              ->where('id', $company_id)->get();
            if ($company) {
                $row = $company->row();
                if (isset($row->allow_oversale)) {
                    //Only an explicit 'No' blocks. Testing for "not Yes" instead would
                    //make an empty or unrecognised value start blocking sales, which is
                    //the wrong failure direction and asymmetric with Setting::index(),
                    //which stores anything that is not 'No' as 'Yes'.
                    $entry['global_blocks'] = (strcasecmp(trim($row->allow_oversale), 'No') == 0);
                }
            }

            $menus = $CI->db->select('id, oversale_policy')->from('tbl_food_menus')
                            ->where('company_id', $company_id)->get();
            if ($menus) {
                foreach ($menus->result() as $menu) {
                    $entry['per_item'][$menu->id] = (int) $menu->oversale_policy;
                }
            }
            $cache[$company_id] = $entry;
        }

        $policy = isset($cache[$company_id]['per_item'][$food_menu_id])
            ? $cache[$company_id]['per_item'][$food_menu_id]
            : 0;

        if ($policy === 1) {
            return FALSE; //always allow
        }
        if ($policy === 2) {
            return TRUE;  //always block
        }
        return $cache[$company_id]['global_blocks']; //use global default
    }
}
if (!function_exists('stockBlockedItems')) {
    /**
     * Which of the requested items cannot be sold for lack of stock? (Phase F item 15)
     *
     * THE SERVER SIDE GATE. Given the items on an order, returns the names of those
     * whose requested quantity exceeds what is available at this outlet, honouring
     * the F4 oversale policy. An empty array means the order may proceed.
     *
     * WHAT THIS CAN AND CANNOT DO - stated here rather than only in the docs, because
     * anyone reading this function needs to know it. The POS is offline first and
     * push_online_for_kitchen() is fire and forget: the order is written to IndexedDB
     * and drawn on screen BEFORE this endpoint is called, and the response only
     * surfaces as a toast. So refusing here does not un-take the order - it refuses to
     * PERSIST it server side. The client check is the real user experience; this is
     * the integrity backstop that a tampered payload or a stale tab cannot get past.
     * When genuinely offline, neither runs against fresh data. This is the same
     * limitation the register gate has, and it is not fixable without changing the
     * IndexedDB architecture.
     *
     * The rule, matching the client exactly:
     *   - oversale not blocked for this item  -> never refuse
     *   - item has no recipe (unconstrained)  -> never refuse
     *   - otherwise refuse when requested qty > available units
     *
     * @param  array  $items           objects with ->food_menu_id and ->qty
     * @param  int    $outlet_id       the selling outlet
     * @param  int    $company_id
     * @param  string $exclude_sale_no order being modified, excluded from committed
     * @return array  names of items that cannot be fulfilled
     */
    function stockBlockedItems($items, $outlet_id, $company_id, $exclude_sale_no = '') {
        $CI = &get_instance();
        if (empty($items)) {
            return array();
        }
        //aggregate first: the same food menu can appear on several lines of one order,
        //and each line on its own might pass while the total does not.
        $requested = array();
        foreach ($items as $item) {
            if (!isset($item->food_menu_id)) {
                continue;
            }
            $id = (int) $item->food_menu_id;
            $qty = isset($item->qty) ? (float) $item->qty : 0;
            if (!$id || $qty <= 0) {
                continue;
            }
            //an item whose policy allows oversale can never fail, so it costs nothing
            //to drop it here and keep the stock queries smaller
            if (!oversaleBlocked($id)) {
                continue;
            }
            $requested[$id] = (isset($requested[$id]) ? $requested[$id] : 0) + $qty;
        }
        if (!$requested) {
            return array();
        }

        $CI->load->model('Inventory_model');
        $scope = array((int) $outlet_id);
        $on_hand = array();
        foreach ($CI->Inventory_model->getInventory('', '', '', $scope) as $row) {
            if (isset($row->id) && $row->id) {
                $on_hand[$row->id] = stockClosingBalance($row);
            }
        }
        $committed = $CI->Inventory_model->getCommittedStock($scope, $exclude_sale_no);
        $available = array();
        foreach ($on_hand as $ingredient_id => $qty) {
            $available[$ingredient_id] = $qty - (isset($committed[$ingredient_id]) ? $committed[$ingredient_id] : 0);
        }
        $requirements = $CI->Inventory_model->getRecipeRequirements($company_id);

        $blocked = array();
        foreach ($requested as $food_menu_id => $qty) {
            $recipe = isset($requirements[$food_menu_id]) ? $requirements[$food_menu_id] : array();
            $sellable = maxSellableUnits($recipe, $available);
            //NULL means unconstrained: no recipe, so stock can never limit it.
            //Treating NULL as zero here would refuse every recipe-less item.
            if ($sellable === NULL) {
                continue;
            }
            if ($qty > $sellable) {
                $blocked[] = getFoodMenuNameById($food_menu_id);
            }
        }
        return $blocked;
    }
}
if (!function_exists('maxSellableUnits')) {
    /**
     * How many more units of a food menu could be sold from available stock (Phase F).
     *
     * The binding constraint is whichever recipe item runs out first, so this is the
     * MINIMUM across the recipe of floor(available / qty consumed per unit).
     *
     * Returns NULL for "unconstrained", which is a real and important state, not a
     * missing value: a food menu with no recipe rows consumes nothing measurable, so
     * stock can never limit it. F5 must treat NULL as "never block" rather than as
     * zero - reading it as zero would block every recipe-less item outright.
     *
     * @param  array $requirements ingredient_id => qty consumed per unit
     * @param  array $available    ingredient_id => available quantity
     * @return int|null            units sellable, or NULL when unconstrained
     */
    function maxSellableUnits($requirements, $available) {
        if (empty($requirements)) {
            return NULL;
        }
        $limit = NULL;
        foreach ($requirements as $ingredient_id => $per_unit) {
            $per_unit = (float) $per_unit;
            //a zero or negative requirement cannot constrain anything, and would
            //divide by zero if it were allowed through
            if ($per_unit <= 0) {
                continue;
            }
            $have = isset($available[$ingredient_id]) ? (float) $available[$ingredient_id] : 0.0;
            $units = (int) floor($have / $per_unit);
            if ($units < 0) {
                $units = 0; //already oversold; no negative "sellable" figure
            }
            if ($limit === NULL || $units < $limit) {
                $limit = $units;
            }
        }
        return $limit;
    }
}
if (!function_exists('getAccessibleOutletIds')) {
    /**
     * The outlets this user may see data for, as an array of ints (Phase F).
     *
     * This is the scope of "All Outlets" on the stock screens. It deliberately
     * means "every outlet YOU can reach", not "every outlet in the company":
     * a combined view that reached past a user's assignment would give back
     * exactly what the canEnterOutlet() fix took away.
     *
     * Read from tbl_users, not session_outlets, for the same reason as
     * canEnterOutlet(): the session copy is snapshotted at login and would keep
     * honouring an assignment that has since been revoked.
     *
     * @return array list of outlet ids, possibly empty
     */
    function getAccessibleOutletIds() {
        $CI = &get_instance();
        $company_id = (int) $CI->session->userdata('company_id');
        if (!$company_id) {
            return array();
        }
        $CI->db->select('id')->from('tbl_outlets')
               ->where('company_id', $company_id)->where('del_status', 'Live')
               ->order_by('id', 'ASC');
        //Admin sees every outlet in the company, matching getAllOutlestByAssign()
        if ($CI->session->userdata('role') != "Admin") {
            //BUG FIX: this query builder object still carries the pending
            //select('id')->from('tbl_outlets')->where(...)->order_by(...) chain
            //built above and never executed (no get() call yet) - CI3's query
            //builder ACCUMULATES across select()/from()/where() calls until a
            //terminal method (get()/insert()/etc.) runs; it does not reset
            //between unrelated chains on its own. Without this reset, the
            //tbl_users lookup below merges with that pending tbl_outlets chain
            //into one cross-join, and MySQL rejects it with "Column 'id' in
            //field list is ambiguous" (both tables have their own id column).
            //Reproduced: any NON-ADMIN caller of getAccessibleOutletIds() hit
            //this every time - Admin short-circuits above and never reaches
            //here, which is why the Admin-only-tested R6 register popup never
            //surfaced it.
            $CI->db->reset_query();
            $user_id = (int) $CI->session->userdata('user_id');
            if (!$user_id) {
                return array();
            }
            $user = $CI->db->select('outlets')->from('tbl_users')
                           ->where('id', $user_id)->where('del_status', 'Live')
                           ->get()->row();
            $assigned = array();
            if (isset($user->outlets) && $user->outlets !== NULL && $user->outlets !== '') {
                foreach (explode(',', $user->outlets) as $one) {
                    $one = (int) trim($one);
                    if ($one) {
                        $assigned[] = $one;
                    }
                }
            }
            if (!$assigned) {
                return array();
            }
            //rebuild the select, where_in has to be applied to this query object
            $CI->db->select('id')->from('tbl_outlets')
                   ->where('company_id', $company_id)->where('del_status', 'Live')
                   ->where_in('id', $assigned)->order_by('id', 'ASC');
        }
        $rows = $CI->db->get();
        if (!$rows) {
            return array();
        }
        $ids = array();
        foreach ($rows->result() as $row) {
            $ids[] = (int) $row->id;
        }
        return $ids;
    }
}
if (!function_exists('resolveOutletScope')) {
    /**
     * Turn a posted outlet selection into a validated scope (Phase F).
     *
     * Accepts the literal string 'all' for the combined view, an outlet id, or
     * an empty value meaning "the outlet in session". A posted id the user has
     * no claim to is NOT honoured; it falls back to their session outlet.
     *
     * BASE OF A REXLIO FIX: Report::stockReport() previously took $_POST['outlet_id']
     * and passed it straight into the ledger with no check at all, so any user could
     * read any outlet's stock report by posting its id. That was introduced in the
     * Phase B stock report, not inherited from the vendor.
     *
     * @param  string $posted raw posted value
     * @return array{mode:string, ids:array, selected:string}
     */
    function resolveOutletScope($posted) {
        $CI = &get_instance();
        $accessible = getAccessibleOutletIds();
        $session_outlet = (int) $CI->session->userdata('outlet_id');

        if ($posted === 'all' && count($accessible) > 1) {
            return array('mode' => 'all', 'ids' => $accessible, 'selected' => 'all');
        }
        $posted_id = (int) $posted;
        if ($posted_id && in_array($posted_id, $accessible, TRUE)) {
            return array('mode' => 'single', 'ids' => array($posted_id), 'selected' => (string) $posted_id);
        }
        //fall back to the session outlet, but only if it is genuinely theirs
        if ($session_outlet && in_array($session_outlet, $accessible, TRUE)) {
            return array('mode' => 'single', 'ids' => array($session_outlet), 'selected' => (string) $session_outlet);
        }
        //last resort: first accessible outlet, or nothing at all
        if ($accessible) {
            return array('mode' => 'single', 'ids' => array($accessible[0]), 'selected' => (string) $accessible[0]);
        }
        return array('mode' => 'single', 'ids' => array(), 'selected' => '');
    }
}
if (!function_exists('outletScopeSqlList')) {
    /**
     * Render a scope's ids as a safe SQL IN list. Values are cast to int on the
     * way in by getAccessibleOutletIds(), and cast again here, so this cannot
     * carry anything but digits into the interpolated stock queries.
     *
     * @param  array $ids
     * @return string e.g. "1,2,4"; "0" when empty so the query matches nothing
     */
    function outletScopeSqlList($ids) {
        $clean = array();
        foreach ((array) $ids as $one) {
            $one = (int) $one;
            if ($one) {
                $clean[] = $one;
            }
        }
        return $clean ? implode(',', $clean) : '0';
    }
}
if (!function_exists('outletScopeLabel')) {
    /**
     * Human label for the current scope, for report headers.
     * @return string
     */
    function outletScopeLabel($scope) {
        if (isset($scope['mode']) && $scope['mode'] == 'all') {
            return lang('all_outlets');
        }
        if (!empty($scope['ids'])) {
            return getOutletNameById($scope['ids'][0]);
        }
        return '';
    }
}
if (!function_exists('isSalesEnabledOutlet')) {
    /**
     * @param int $outlet_id defaults to the outlet in session
     * @return bool TRUE when orders may be taken at this outlet
     */
    function isSalesEnabledOutlet($outlet_id = '') {
        $CI = &get_instance();
        if ($outlet_id === '' || $outlet_id === NULL) {
            $outlet_id = $CI->session->userdata('outlet_id');
        }
        $outlet_id = (int) $outlet_id;
        if (!$outlet_id) {
            return FALSE;
        }
        //Fail OPEN, deliberately. If the column is missing the query returns FALSE
        //(db_debug is off), and calling ->row() on that is itself fatal, so the
        //result is tested before it is used. A half applied migration must never
        //silently stop a live outlet from trading; the failure mode we want is
        //"guard not yet active", not "nobody can sell".
        $query = $CI->db->select('is_sales_enabled')->from('tbl_outlets')
                        ->where('id', $outlet_id)->where('del_status', 'Live')
                        ->get();
        if (!$query) {
            return TRUE;
        }
        $outlet = $query->row();
        if (!isset($outlet->is_sales_enabled)) {
            return TRUE;
        }
        return (int) $outlet->is_sales_enabled === 1;
    }
}

if (!function_exists('irResolveCounterId')) {
    /**
     * The counter a completed sale is recorded against, for sessions that have none.
     *
     * counter_id only ever enters a session when a register is OPENED (Register.php)
     * or restored for the register's owner (Common_model::isOpenRegister). A Waiter
     * never opens a register - they trade while any register at the outlet is open -
     * so their session carries no counter_id at all. Sale::push_online wrote that
     * NULL straight into tbl_sale_payments.counter_id (NOT NULL): the insert threw,
     * the transaction rolled back, the browser got a 500 it never showed, and the
     * sale stayed queued on the device while the receipt had already printed
     * (P5, 2026-09-22 - reproduced on rexlio_scratch as a Waiter).
     *
     * Resolution order: the session's counter -> the counter the order was placed
     * on (payload) -> the outlet's currently open register (the one the Waiter is
     * trading under; lowest id if several) -> 0, the column's own default. Never
     * NULL, never ''.
     *
     * @param mixed $payload_counter_id counter_id carried by the order payload
     * @return int
     */
    function irResolveCounterId($payload_counter_id = '') {
        $CI = &get_instance();
        $session = (int) $CI->session->userdata('counter_id');
        if ($session > 0) { return $session; }
        $payload = (int) $payload_counter_id;
        if ($payload > 0) { return $payload; }
        $outlet_id = (int) $CI->session->userdata('outlet_id');
        if ($outlet_id > 0) {
            $CI->db->reset_query();
            $row = $CI->db->select('counter_id')->from('tbl_register')
                          ->where('outlet_id', $outlet_id)->where('register_status', 1)
                          ->order_by('id', 'ASC')->limit(1)->get()->row();
            if (isset($row->counter_id) && (int) $row->counter_id > 0) { return (int) $row->counter_id; }
        }
        return 0;
    }
}
if (!function_exists('irIsWaiterForAutoLogout')) {
    /**
     * Is the signed-in user a Waiter, for the auto-logout-after-order feature?
     *
     * Requires TWO independent confirmations, both authoritative:
     *   1. session designation === 'Waiter'
     *   2. the user's role_id resolves to tbl_roles.role_name === 'Waiter'
     *
     * WHAT IS DELIBERATELY NOT USED, AND WHY:
     *
     *   session 'is_waiter'  - set in POSChecker by which LOGIN ROUTE was used,
     *     not by who the user is. Production waiters are designation='Waiter'
     *     with is_waiter='No'. Branching on it is exactly what caused the
     *     waiter order-placement crash, so it is avoided here on purpose.
     *
     *   session 'role'       - tbl_users.role is a legacy admin/non-admin flag,
     *     NOT a role name: it holds 'Admin' for the admin and 'User' for every
     *     other account, waiters and cashiers alike. A check for
     *     role === 'Waiter' can never be true, so gating on it would make this
     *     feature a silent no-op. role_id -> tbl_roles.role_name is the real
     *     role, which is why it is looked up rather than read from session.
     *
     * Fails CLOSED: any doubt returns FALSE, so a non-waiter is never logged
     * out mid-shift by this feature.
     *
     * @access public
     * @return bool
     */
    function irIsWaiterForAutoLogout() {
        $CI = & get_instance();

        $designation = $CI->session->userdata('designation');
        if (!$designation || strcasecmp(trim($designation), 'Waiter') !== 0) {
            return FALSE;
        }

        $user_id = $CI->session->userdata('user_id');
        if (!$user_id) {
            return FALSE;
        }

        $CI->db->reset_query();
        $row = $CI->db->select('tbl_roles.role_name')
                      ->from('tbl_users')
                      ->join('tbl_roles', 'tbl_roles.id = tbl_users.role_id', 'left')
                      ->where('tbl_users.id', (int) $user_id)
                      ->get()->row();

        if (!isset($row->role_name) || !$row->role_name) {
            return FALSE;
        }
        return strcasecmp(trim($row->role_name), 'Waiter') === 0;
    }
}

if (!function_exists('irDeviceTagFromId')) {
    /**
     * Encode a tbl_device_tags auto-increment id as a short, unambiguous tag.
     * Base-32, alphabet without 0/O/1/I so the tag survives being read off a
     * receipt. Left-padded to 3 characters; grows past 3 only after 32768
     * devices. Used by Sale::issueDeviceTag(); the browser keeps the tag in
     * localStorage and puts it in every sale number it generates.
     * @param int $id
     * @return string
     */
    function irDeviceTagFromId($id) {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $id = (int) $id;
        $tag = '';
        do {
            $tag = $alphabet[$id % 32] . $tag;
            $id = intdiv($id, 32);
        } while ($id > 0);
        return str_pad($tag, 3, 'A', STR_PAD_LEFT);
    }
}

if (!function_exists('irSaleNoClash')) {
    /**
     * Classify a sale-number collision. One of:
     *
     *   'none'      no existing row under this number - carry on
     *   'already'   the SAME order: both codes present and equal
     *   'conflict'  a DIFFERENT order: both codes present and different
     *   'unsafe'    identity cannot be proved, because a code is missing
     *
     * 'unsafe' is the case the old guard got wrong. It treated a missing
     * random_code as "no conflict", so precisely the rows it could say least
     * about went straight through, and push_online took its UPDATE branch onto
     * whatever completed sale happened to hold that number. "We cannot tell
     * whether this is the same order" must not mean "assume it is" when being
     * wrong overwrites a sale that has taken money. Callers treat it as a
     * conflict: the till renumbers and both orders survive.
     *
     * @param object|null $existing_row  a tbl_kitchen_sales or tbl_sales row
     * @param string $posted_random_code
     * @return string
     */
    function irSaleNoClash($existing_row, $posted_random_code) {
        if (!$existing_row) { return 'none'; }
        $existing = isset($existing_row->random_code) ? trim((string) $existing_row->random_code) : '';
        $posted   = trim((string) $posted_random_code);
        if ($existing === '' || $posted === '') { return 'unsafe'; }
        return ($existing === $posted) ? 'already' : 'conflict';
    }
}

if (!function_exists('irIsSaleNoConflict')) {
    /**
     * TRUE when an existing row carries this sale number and must not be
     * written over - a different order, or one whose identity cannot be proved.
     * Thin wrapper on irSaleNoClash(); kept so existing callers read the same.
     * @param object|null $existing_row
     * @param string $posted_random_code
     * @return bool
     */
    function irIsSaleNoConflict($existing_row, $posted_random_code) {
        $state = irSaleNoClash($existing_row, $posted_random_code);
        return ($state === 'conflict' || $state === 'unsafe');
    }
}

if (!function_exists('irReleaseAutoTables')) {
    /**
     * Table-first flow: a table created by "+ New Table" lives only as long as
     * its order. Called when an order is completed (Sale::push_online),
     * cancelled (Sale::add_cancel_audit_report) or absorbed by a merge
     * (Sale::setMergeDelete). Every table the sale referenced is checked; an
     * auto-created one is soft-deleted when no OTHER live running order still
     * references it (a merge can leave two tables on one order). Admin-created
     * tables (auto_created = 0) are never touched. Soft delete on purpose: the
     * completed sale still resolves its table name in bills and reports.
     * @param string $sale_no
     * @param int|null $kitchen_sale_id the sale's tbl_kitchen_sales id if still known
     * @return int number of tables released
     */
    function irReleaseAutoTables($sale_no, $kitchen_sale_id = NULL) {
        $CI = &get_instance();
        $sale_no = trim((string) $sale_no);
        if ($sale_no === '') {
            return 0;
        }
        $table_ids = array();
        $rows = $CI->db->select('table_id')->from('tbl_orders_table')
                       ->where('sale_no', $sale_no)->get()->result();
        foreach ($rows as $r) {
            if ((int) $r->table_id) { $table_ids[(int) $r->table_id] = 1; }
        }
        if ($kitchen_sale_id) {
            $k = $CI->db->select('table_id')->from('tbl_kitchen_sales')->where('id', (int) $kitchen_sale_id)->get()->row();
            if ($k && (int) $k->table_id) { $table_ids[(int) $k->table_id] = 1; }
        }
        $s = $CI->db->select('table_id')->from('tbl_sales')->where('sale_no', $sale_no)->where('del_status', 'Live')->get()->row();
        if ($s && (int) $s->table_id) { $table_ids[(int) $s->table_id] = 1; }
        $released = 0;
        foreach (array_keys($table_ids) as $table_id) {
            $t = $CI->db->select('id, auto_created')->from('tbl_tables')
                        ->where('id', $table_id)->where('del_status', 'Live')->get()->row();
            if (!$t || (int) $t->auto_created !== 1) {
                continue;
            }
            //another LIVE running order still on this table? (merge, or a
            //second order booked on it) - then it stays
            $others = $CI->db->query(
                "SELECT COUNT(*) AS c FROM tbl_orders_table ot
                   JOIN tbl_kitchen_sales ks ON ks.id = ot.sale_id AND ks.del_status = 'Live'
                  WHERE ot.table_id = ? AND ot.del_status = 'Live' AND ot.sale_no <> ?",
                array($table_id, $sale_no))->row();
            $others_k = $CI->db->query(
                "SELECT COUNT(*) AS c FROM tbl_kitchen_sales
                  WHERE table_id = ? AND del_status = 'Live' AND sale_no <> ?",
                array($table_id, $sale_no))->row();
            if ((int) $others->c > 0 || (int) $others_k->c > 0) {
                continue;
            }
            $CI->db->where('id', $table_id);
            $CI->db->update('tbl_tables', array('del_status' => 'Deleted'));
            $released++;
        }
        return $released;
    }
}

if (!function_exists('irWaiterTableName')) {
    /**
     * "<first name>-0001": lowercase first word of the full name, letters and
     * digits only (fallback "w<id>"), then the per-waiter sequence, four digits,
     * wrapping 9999 -> 0001. A wrapped name can only coexist with a DELETED table.
     * @param string $full_name
     * @param int $user_id
     * @param int $seq raw sequence value (1-based, may exceed 9999)
     * @return string
     */
    function irWaiterTableName($full_name, $user_id, $seq) {
        $first = strtolower(trim(strtok(trim((string) $full_name), ' ')));
        $first = preg_replace('/[^a-z0-9]/', '', $first);
        if ($first === '') {
            $first = 'w' . (int) $user_id;
        }
        $n = (((int) $seq - 1) % 9999) + 1;
        return sprintf('%s-%04d', $first, $n);
    }
}

/* =============================================================================
   Module switches (H0 of the Hotel Operations add-on; reused by every later
   toggleable add-on). One row per module in tbl_modules; the switch is read PER
   REQUEST - deliberately NOT snapshotted into the session the way permissions
   are - so Settings > Modules takes effect on the next request without a
   re-login or a deploy. Two ideas kept apart on purpose:
     - a module switch (business-wide: is the add-on on at all?)
     - a permission     (per role: may this user open this screen of it?)
   ============================================================================= */
if (!function_exists('irModuleRegistry')) {
    /**
     * The add-ons the Modules screen knows about: key => [label lang key,
     * description lang key]. A module only becomes switchable once its migration
     * has inserted its tbl_modules row (the screen shows "not installed" until
     * then), so listing a future module here is harmless.
     * @return array
     */
    function irModuleRegistry() {
        return array(
            'hotel' => array(
                'label' => 'module_hotel', 'desc' => 'module_hotel_desc',
                //what the module needs in the database; the switch refuses ON while any is missing
                'migration' => 'db/migrations/2026-09-16_02_hotel-schema.sql',
                'tables' => array('tbl_hotel_room_types', 'tbl_hotel_rooms', 'tbl_hotel_room_status_log', 'tbl_hotel_housekeeping_tasks', 'tbl_hotel_stays'),
            ),
            /* P4 (2026-09-20): not an add-on but a behaviour switch, kept here because it needs exactly
               what the add-ons need - business-wide, Admin-gated, audited, read per request. 'default'
               is the answer while its tbl_modules row does not exist yet, so deploying the code before
               the migration changes nothing (add-ons have no default: they stay off until installed). */
            /* Notifications (N1, 2026-10-29). A master switch plus one per channel,
               every one OFF and with NO 'default': unlike waiter_auto_logout these
               must stay silent until somebody deliberately turns them on, so code
               deployed ahead of the migration sends nothing.

               notify_sms owns its own provider setting on purpose. The legacy
               tbl_companies columns are contradictory - sms_enable_status is a
               dropdown where 5 means Nexmo and which nothing reads at send time,
               while sms_service_provider is a different dropdown with different
               numbering that is what actually decides. Reading either would
               inherit that mess. */
            'notifications' => array(
                'label' => 'module_notifications', 'desc' => 'module_notifications_desc',
                'kind' => 'switch',
                'migration' => 'db/migrations/2026-10-29_01_notifications-n1.sql',
                'tables' => array('tbl_notification_rules', 'tbl_notification_recipients', 'tbl_notification_outbox'),
            ),
            'notify_inapp' => array(
                'label' => 'module_notify_inapp', 'desc' => 'module_notify_inapp_desc',
                'kind' => 'switch',
                'migration' => 'db/migrations/2026-12-14_06_notifications-inapp-push.sql',
                'tables' => array('tbl_notification_outbox', 'tbl_notification_inapp'),
            ),
            'notify_email' => array(
                'label' => 'module_notify_email', 'desc' => 'module_notify_email_desc',
                'kind' => 'switch',
                'migration' => 'db/migrations/2026-10-29_01_notifications-n1.sql',
                'tables' => array('tbl_notification_outbox'),
            ),
            'notify_sms' => array(
                'label' => 'module_notify_sms', 'desc' => 'module_notify_sms_desc',
                'kind' => 'switch',
                'migration' => 'db/migrations/2026-10-29_01_notifications-n1.sql',
                'tables' => array('tbl_notification_outbox'),
            ),
            'notify_whatsapp' => array(
                'label' => 'module_notify_whatsapp', 'desc' => 'module_notify_whatsapp_desc',
                'kind' => 'switch',
                'migration' => 'db/migrations/2026-10-29_01_notifications-n1.sql',
                'tables' => array('tbl_notification_outbox'),
            ),
            'notify_telegram' => array(
                'label' => 'module_notify_telegram', 'desc' => 'module_notify_telegram_desc',
                'kind' => 'switch',
                'migration' => 'db/migrations/2026-10-29_01_notifications-n1.sql',
                'tables' => array('tbl_notification_outbox'),
            ),
            'notify_push' => array(
                'label' => 'module_notify_push', 'desc' => 'module_notify_push_desc',
                'kind' => 'switch',
                'migration' => 'db/migrations/2026-12-14_06_notifications-inapp-push.sql',
                'tables' => array('tbl_notification_outbox', 'tbl_push_subscriptions'),
            ),
            'waiter_auto_logout' => array(
                'label' => 'module_waiter_auto_logout', 'desc' => 'module_waiter_auto_logout_desc',
                'kind' => 'switch', 'default' => 1,
                'migration' => 'db/migrations/2026-09-20_01_waiter-auto-logout-switch.sql',
                'tables' => array(),
            ),
        );
    }
}
if (!function_exists('irModuleRows')) {
    /**
     * All tbl_modules rows keyed by module_key, one query per request. Answers
     * an empty array (every module off) when the table is not there yet, so the
     * code deploy can precede the migration without a fatal.
     * @param bool $reset drop the per-request cache (after a write)
     * @return array
     */
    function irModuleRows($reset = FALSE) {
        static $rows = NULL;
        /* $reset drops the cache and then RE-READS, rather than returning an
           empty array and leaving the caller to ask again.

           It used to return array(). Setting.php:1093 did
           $data['rows'] = irModuleRows(TRUE) - meaning "give me fresh rows" -
           and got nothing, so EVERY switch on the Notifications screen rendered
           "Not installed - apply its database migration first" even with all
           seven rows present and the module working. The sibling
           irNotifySettings(TRUE) resets and returns the settings, so the two
           read identically at a call site and behaved in opposite ways.
           Returning the rows makes the mistake impossible to make again; the
           two call sites that use this as a bare statement are unaffected. */
        if ($reset) { $rows = NULL; }
        if ($rows !== NULL) { return $rows; }
        $rows = array();
        $CI = &get_instance();
        if (!$CI->db->table_exists('tbl_modules')) { return $rows; }
        foreach ($CI->db->get('tbl_modules')->result() as $r) { $rows[$r->module_key] = $r; }
        return $rows;
    }
}
if (!function_exists('irModuleEnabled')) {
    /**
     * Is this add-on switched on for the business? Read per request.
     * @param string $key e.g. 'hotel'
     * @return bool
     */
    function irModuleEnabled($key) {
        $rows = irModuleRows();
        if (!isset($rows[$key])) {
            //P4: a switch with a registry default answers that until its row is installed
            $reg = irModuleRegistry();
            return isset($reg[$key]['default']) && (int) $reg[$key]['default'] === 1;
        }
        return (int) $rows[$key]->is_enabled === 1;
    }
}
if (!function_exists('irModuleSchemaMissing')) {
    /**
     * The registry tables a module still lacks in this database - empty when it
     * is fully installed. Lets the Modules screen say "apply migration X"
     * instead of letting a half-applied install switch ON and fatal on first use.
     * One query per table, per request.
     * @param string $key
     * @return array table names
     */
    function irModuleSchemaMissing($key) {
        static $cache = array();
        if (isset($cache[$key])) { return $cache[$key]; }
        $reg = irModuleRegistry();
        $missing = array();
        if (isset($reg[$key]['tables'])) {
            $CI = &get_instance();
            foreach ($reg[$key]['tables'] as $t) { if (!$CI->db->table_exists($t)) { $missing[] = $t; } }
        }
        $cache[$key] = $missing;
        return $missing;
    }
}
if (!function_exists('irModuleSet')) {
    /**
     * Flip a switch. Only keys in the registry with an existing row are accepted,
     * and ON only when the module's tables are all there (OFF is always allowed).
     * @return bool TRUE when a row was updated
     */
    function irModuleSet($key, $enabled, $user_id) {
        $reg = irModuleRegistry();
        $rows = irModuleRows();
        if (!isset($reg[$key]) || !isset($rows[$key])) { return FALSE; }
        if ($enabled && irModuleSchemaMissing($key)) { return FALSE; }
        $CI = &get_instance();
        $CI->db->where('module_key', $key)->update('tbl_modules', array(
            'is_enabled' => $enabled ? 1 : 0, 'updated_by' => (int) $user_id, 'updated_at' => date('Y-m-d H:i:s'),
        ));
        irModuleRows(TRUE);
        putAuditLog($user_id, 'Module ' . $key . ' switched ' . ($enabled ? 'ON' : 'OFF'), 'Module Switch', date('Y-m-d H:i:s'));
        return TRUE;
    }
}
if (!function_exists('irRequireModule')) {
    /**
     * For a module's controller constructor: when the add-on is off, nothing of
     * it is reachable - not by URL, not by bookmark. Redirects with a notice.
     * @param string $key
     * @return void
     */
    function irRequireModule($key) {
        if (irModuleEnabled($key)) { return; }
        $CI = &get_instance();
        $CI->session->set_flashdata('exception_er', lang('module_switched_off'));
        redirect('Authentication/userProfile');
    }
}
if (!function_exists('irAccessModuleId')) {
    /**
     * The tbl_access id of a module row (parent_id 0) looked up by module_name,
     * cached per request. Rows added by migrations get whatever id the install
     * assigns, so the code must never assume one. 0 when missing, which makes
     * checkAccess() refuse (Admin still passes - it short-circuits on role).
     * @param string $module_name
     * @return int
     */
    function irAccessModuleId($module_name) {
        static $ids = array();
        if (array_key_exists($module_name, $ids)) { return $ids[$module_name]; }
        $CI = &get_instance();
        $row = $CI->db->select('id')->from('tbl_access')->where('module_name', $module_name)->where('parent_id', 0)
                      ->where('del_status', 'Live')->get()->row();
        $ids[$module_name] = $row ? (int) $row->id : 0;
        return $ids[$module_name];
    }
}

if (!function_exists('irHousekeepingLanding')) {
    /**
     * Hotel add-on (H3): is this session floor staff whose home is the Housekeeping
     * board? True when the hotel module is on, the role holds hotel_housekeeping
     * view and holds NO POS access. Decided from permissions, never from the role's
     * name, so any custom role qualifies; Admin and every POS user keep their
     * usual landing. Callers redirect to Hotel/housekeeping when this is true.
     * @return bool
     */
    function irHousekeepingLanding() {
        $CI = &get_instance();
        if ($CI->session->userdata('role') == 'Admin') { return FALSE; }
        if (!irModuleEnabled('hotel')) { return FALSE; }
        if (checkAccess("73", "pos_1")) { return FALSE; }
        $id = irAccessModuleId('hotel_housekeeping');
        return $id && checkAccess((string) $id, 'view');
    }
}

if (!function_exists('irInstallId')) {
    /**
     * This installation's own id, from tbl_sync_identity (migration 2026-09-23_01).
     *
     * A venue that also sells online runs two databases, and both take orders.
     * Every row either side creates has to say which installation made it, or a
     * sync cannot tell two genuinely different orders apart - sale numbers come
     * from a per-installation device tag, so the same number really can appear
     * on both sides for different orders.
     *
     * Returns '' on an installation that has not had the migration applied, or
     * that does not sync at all. Nothing else changes when it is ''.
     * Read once per request.
     * @return string
     */
    function irInstallId() {
        static $id = NULL;
        if ($id !== NULL) { return $id; }
        $id = '';
        $CI = &get_instance();
        if ($CI->db->table_exists('tbl_sync_identity')) {
            $row = $CI->db->select('install_id')->from('tbl_sync_identity')->limit(1)->get()->row();
            if ($row && isset($row->install_id)) { $id = (string) $row->install_id; }
        }
        return $id;
    }
}
if (!function_exists('irStampOrigin')) {
    /**
     * Mark a row being created as made by THIS installation.
     *
     * Call it on the $data array just before inserting a sale or a running
     * order. It adds nothing at all when the table has no origin_id column
     * (the migration has not been applied) or when this installation has no
     * identity, so it is safe on every existing site. It never overwrites an
     * origin already in $data - a row arriving from the other side keeps the
     * origin it was created with, for ever.
     *
     * @param array  $data  the insert payload
     * @param string $table tbl_sales or tbl_kitchen_sales
     * @return array the payload, stamped or untouched
     */
    function irStampOrigin($data, $table = 'tbl_sales') {
        if (isset($data['origin_id']) && trim((string) $data['origin_id']) !== '') { return $data; }
        $install = irInstallId();
        if ($install === '') { return $data; }
        static $has = array();
        if (!isset($has[$table])) {
            $CI = &get_instance();
            $has[$table] = $CI->db->table_exists($table) && in_array('origin_id', $CI->db->list_fields($table), TRUE);
        }
        if (!$has[$table]) { return $data; }
        $data['origin_id'] = $install;
        return $data;
    }
}