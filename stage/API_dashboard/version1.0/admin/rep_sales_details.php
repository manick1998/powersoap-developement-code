<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include_once '../config/database.php';
include_once '../objects/employee.php';
$data = json_decode(file_get_contents("php://input"));
$database = new Database();
$db = $database->getConnection();
$emp = new Employee($db);
$obj = new stdClass;
$date = date("Y-m-d");

if ($data->type == "sales_details") {
    $emp->rep_token = $data->rep_token;
    $func = $emp->rep_sales_details($date);
    $count = $func->rowCount();
    if ($count == 0) {
       $obj->status_code = '400';
       $obj->message = 'erroe';
    }
    else{
        $data = $emp->rep_sales_details_read($func);
        $total_shop = $emp->total_number_shop($date);
        $total_shop_read = $emp->total_number_shop_read($total_shop);
        $total_shop_order_taken= $emp->total_taken_shop_order($date);
        $order_taken_total = $emp->total_taken_shop_order_read($total_shop_order_taken);
        $total_take_order_no_order = $emp->take_order_no_order($date);
        $total_take_order_no_order_read = $emp->take_order_no_order_read($total_take_order_no_order);
        $obj->status_code = '200';
        $obj->message = 'success';
        $obj->deatils = $data;
        $obj->total_shop_read = $total_shop_read;
        $obj->order_taken_total = $order_taken_total;
        $obj->total_take_order_no_order_read = $total_take_order_no_order_read;
    }
    
}elseif ($data->type == "allocate_distributor"){
    $emp->rep_token = $data->rep_token;
    $distributor = $emp->allocted_distributor($date);
    $distributor1 = $emp->allocted_distributor_area($date);
    $distributor2 = $emp->allocted_distributor_state($date);
    $count1 = $distributor->rowCount();
    if ($count1 == 0) {
       $obj->status_code = '400';
       $obj->message = 'erroe';
    }
    else{
        $distributor_details = $emp->allocted_distributor_read($distributor);
        $distributor_details1 = $emp->allocted_distributor_area_read($distributor1);
        $distributor_details2 = $emp->allocted_distributor_state_read($distributor2);
        $obj->status_code = '200';
        $obj->message = 'success';
        $obj->distributor_data = $distributor_details;
        $obj->distributor_data1 = $distributor_details1;
       $obj->distributor_data2 = $distributor_details2;
    }
}
echo json_encode($obj);
$db = null;

?>