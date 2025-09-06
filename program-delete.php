<?php
require_once 'connect.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


$progid = $_GET['progid'];

// $requestBody = file_get_contents('php://input'); 
// $deleteData = json_decode($requestBody, true);

$message = [];

        $deleteSQL = 'DELETE FROM programs WHERE progid = ?;';

        $removeStatement = $conn->prepare($deleteSQL);

        $removeStatement->bindParam(1, $progid,PDO::PARAM_INT);

        $removeStatement->execute();
       
       

        // if($removeStatement->rowCount() > 0){
        //     $message['status'] = "Successfully removed student information from file.";
        //     $message['code'] = 200;
        // } else {
        //     $message['status'] = 'Unsuccessfull removal was experienced.';
        //     $message['code'] = 400;
        // }

echo json_encode($message);
?>
