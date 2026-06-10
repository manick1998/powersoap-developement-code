<?php
// required headers
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include_once '../config/database.php';
include_once '../objects/employee_distributor.php';
include_once '../config/core_distributor.php';
$input_data = json_decode(file_get_contents("php://input"));
$database = new Database();
$db = $database->getConnection();
$employee = new Employee($db);
$obj = new stdClass;
    $employee->emaiId = $input_data->email;
    $query=mysqli_query($link,"SELECT mobile_number FROM `employees` WHERE email_id='$input_data->email'");
    $row22=mysqli_fetch_assoc($query);
    $mobile=$row22["mobile_number"];
    if($input_data->type == "email_id"){
        $stmt1 = $employee->employeeEmaiIdCheck();
        $num = $stmt1->rowCount();
        if($num == 1){
            require '../../../PHPMailer/PHPMailerAutoload.php'; 
            $fourRandomDigit = mt_rand(1000,9999); 
            $check = email($input_data->email,$fourRandomDigit);
                if($employee->insertOTP($fourRandomDigit)){
                    $query=mysqli_query($link,"SELECT otp FROM `employees` WHERE email_id='$input_data->email'");
                    $row22=mysqli_fetch_assoc($query);
                    $otp1=$row22["otp"];
                    $employee->sendOTP($mobile,$otp1);
                    $obj->status_code = 200;
                    $obj->header = "Success";
                    $obj->message = "Otp Created Successfully"; 
                }else{
                    $obj->status_code = 400;
                    $obj->header = "Error";
                    $obj->message = "Otp not Created"; 
                }
        }else{ 
            $obj->status_code = 400;
            $obj->header = "Error";
            $obj->message = "Provide Valid Email Id";
        }    
    }else if($input_data->type == "otp_verify"){
        $employee->otp = $input_data->opt;
        $stmt = $employee->verifyOtp();
        $num = $stmt->rowCount();
        if($num == 1){
            $removeOtp = '';    
            if($employee->insertOTP($removeOtp)){ 
                $obj->status_code = 200;
                $obj->header = "Success";
                $obj->message = "Otp Created Successfully";
            }
        }else{
            $obj->status_code = 400;
            $obj->header = "Error";
            $obj->message = "Provide the valid otp received on your mail"; 
        }
    }else if($input_data->type == "change_password"){
        $employee_password = hash('sha512', $input_data->password);
        $employee->password = $employee_password;
        if($employee->updateEmployeePassword()){
             $obj->status_code = 200;
             $obj->header = "Success";
             $obj->message = "New Password Created Successfully";
        }else{
            $obj->status_code = 400;
            $obj->header = "Error";
            $obj->message = "Password not updated"; 
        }
    } else {
        $obj->status_code = 400;
        $obj->header = "Error";
        $obj->message = "Error in type";
    }
echo json_encode($obj);
?>
