<?php
$draw        = $_POST['draw'];
$rowStart    = $_POST['start'];
$rowperpage  = $_POST['length']; // Rows display per page
$columnIndex = $_POST['order'][0]['column']; // Column index
$columnName1 = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder = $_POST['order'][0]['dir']; // asc or desc
$searchValue = $_POST['search']['value'];
$obj=new stdClass();
include_once '../config/core.php';
$inputData = getInputs();
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
include_once '../objects/employee.php';
$admin = new Employee($db);
$stateId = $_GET['state_id'];
if($stateId != '0'){
    $stateQuery = " AND `employees`.`state_id` IN ('".$stateId."')";
}else{
    $stateQuery = " ";
}
 ## Search 
 $searchQuery = " ";
 if($searchValue != ''){
     $searchQuery = " AND ( 
     `employees`.`name` LIKE '%".$searchValue."%' OR 
     `sales_rep__leave`.`reason` LIKE '%".$searchValue."%' 
     ) ";
 }
 # Total number of records without filtering
$stmt=$admin->countLeave();
$totalRecords = $stmt->rowCount();
 ## filet query values
 $admin->searchQuery    = $searchQuery;
 $admin->stateQuery    = $stateQuery;
 $admin->rowStart       = $rowStart;
 $admin->rowperpage     = $rowperpage;
 switch ($columnName1) {
     case "employee_name":
         $columnName = "`employees`.`name`";
     break;
     default:    $columnName = "`sales_rep__leave`.`id`";
 }
 $admin->columnName     = $columnName;
 $admin->columnSortOrder= $columnSortOrder;
 ## filer count check
 $stmt = $admin->leaveFilter();
 $totalRecordwithFilter = $stmt->rowCount();
 ## pick limit datas
$stmt = $admin->leaveManagement();
$data = $admin->readLeaveMangement($stmt);
# Response
$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);
echo json_encode($response);
$db = null;


?>