<?php
ini_set('memory_limit', '2048M'); 
ini_set('max_execution_time', '300'); 
// exceution time
error_reporting(0); 


$draw = isset($_POST['draw']) ? $_POST['draw'] : 0;
$rowStart = isset($_POST['start']) ? $_POST['start'] : 0;
$rowperpage = isset($_POST['length']) ? $_POST['length'] : 10;

$columnIndex = $_POST['order'][0]['column']; 
$columnName1 = $_POST['columns'][$columnIndex]['data']; 
$columnSortOrder = $_POST['order'][0]['dir']; 
$searchValue = $_POST['search']['value'];

## oops connectivity
$obj=new stdClass();
include_once '../config/core.php';
$inputData = getInputs();

if($_GET['v_id'] == $verification_code){
    include_once '../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    include_once '../objects/order.php';
    $order = new Order($db);
    
    $stateId = $_GET["state_id"];
    $region_change=$_GET["region_token"];
    $dist_change=$_GET["dist_token"];
    
    if($_GET["order_by"] == 'Salesrep'){
        $order->order_by  = "AND `orders`.`sales_rep_token` != ' '";      
     }else if($_GET["order_by"] == 'Salesman'){
        $order->order_by  = "AND `orders`.`employee_token` != '$dist_change' ";    
     }else if($_GET["order_by"] == 'Distributor'){
       $order->order_by   = "AND `orders`.`employee_token` = '$dist_change' AND `orders`.`sales_rep_token` = ''";      
     }
     
    if($stateId != '0'&& $region_change == '' && $dist_change == ''){
        $stateQuery = " AND `distributor`.`state_id` IN ('".$stateId."')";
    }else if ($stateId != '0' && $region_change != '0' && $dist_change != '0') {
        $stateQuery = " AND `distributor`.`state_id` IN ('".$stateId."') AND `distributor`.`region_id` IN ('".$region_change."') AND `distributor`.`token` IN ('".$dist_change."') ";
    }
    else{
        $stateQuery = " ";
    }
    
    ## Search 
    $searchQuery = " ";
    if($searchValue != ''){
        $searchQuery = " AND ( 
        `orders`.`order_number` LIKE '%$searchValue%' OR 
        `shop`.`name` LIKE '%$searchValue%' OR 
        `salesman`.`name` LIKE '%$searchValue%' OR 
        `distributor`.`name` LIKE '%$searchValue%' OR 
        `orders`.`items` LIKE '%$searchValue%' OR 
        `orders`.`delivery` LIKE '%$searchValue%' OR
        `orders`.`date_time` LIKE '%$searchValue%' OR
        `orders`.`delivered_on` LIKE '%$searchValue%'
        ) ";
    }
    
    $from_date         = date("Y-m-d 00:00:00", strtotime($_GET['from_date'])); 
    $to_date           = date("Y-m-d 23:59:59", strtotime($_GET['to_date']));
    $dateQuery = " ";
    if($_GET['from_date']!="" && $_GET['to_date']!=""){
        $dateQuery = " AND  
            date(`orders`.`date_time`) BETWEEN '$from_date' AND '$to_date' ";
    }
    $order->stateQuery    = $stateQuery;
    
    $stmt=$order->orderCheckCount();
    $totalRecords = $stmt->rowCount();
    
    $order->dateQuery    = $dateQuery;
    $order->searchQuery    = $searchQuery;
    $order->rowStart       = $rowStart;
    $order->rowperpage     = $rowperpage;
    
    switch ($columnName1) {  
        case "order_number":
            $columnName = "`orders`.`order_number`";
        break;
        case "distributor_name":
            $columnName = "`distributor`.`name`";
        break;
        case "date_time":
            $columnName = "`orders`.`date_time`";
        break;
        case "shop_name":
            $columnName = "`shop`.`name`";
        break;
        case "sales_man":
            $columnName = "`salesman`.`name`";
        break;
        case "items":
            $columnName = "`orders`.`items`";
        break;
        case "delivery":
            $columnName = "`orders`.`delivery`";
        break;
        case "delivered_on":
            $columnName = "`orders`.`delivered_on`";
        break;    
        default:    $columnName = "`orders`.`id`";
    }
    
    $order->columnName     = $columnName;
    $order->columnSortOrder= $columnSortOrder;
    
    if($dateQuery != " "){
        $stmt = $order->orderCheckFilterNew();
        $totalRecordwithFilter = $stmt->rowCount();
    }
    if($searchQuery != " "){
        $stmt1 = $order->orderCheckFilterSearchNew();
        $totalRecordwithFilter = $stmt1->rowCount();  
    }
    if($searchQuery == " " && $dateQuery == " "){
        $stmt2 = $order->orderCheckFilterNew();
        $totalRecordwithFilter = $stmt2->rowCount();  
    }
    
    $stmt = $order->serverOrderCheckNew();
    $data = $order->serverReadOrderNew($stmt);
    
 
    $response = array(
        "draw" => intval($draw),
        "iTotalRecords" => $totalRecords,
        "iTotalDisplayRecords" => $totalRecordwithFilter,
        "aaData" => $data
    );
    
    header('Content-Type: application/json');
    echo json_encode($response);
}
?>