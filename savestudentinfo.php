<?php
require_once 'connect.php';


// header("Access-Control-Allow-Origin: *");
// header("Access-Control-Allow-Credentials: true"); 
// header("Access-Control-Allow-Methods: PUT, GET, POST, OPTIONS, DELETE");
// header('Content-Type: application/json; charset=UTF-8');
// header("Access-Control-Allow-Headers: Origin, X-Requested-Width, Content-Type, Accept");


// $method = $_SERVER['REQUEST_METHOD'];

// if($method == 'OPTIONS'){
//     die();
// }


//     if ($method === "POST") {
   
//     $postdata = file_get_contents("php://input");
//     $request = json_decode($postdata,true);

//     // $studid = $request->studid;
//     // $studfirstname = $request->studfirstname;
//     // $studmidname = $request->studmidname;
//     // $studlastname = $request->studlastname;
//     // $studprogid = $request->studprogid;
//     // $studcollid = $request->studcollid;
//     // $studyear = $request->studyear;

//     $datasql = ("INSERT INTO students(studid, studfirstname, studlastname, studmidname, studprogid, studcollid, studyear) 
//         VALUES (:studid, :studfirstname, :studlastname, :studmidname, :studprogid, :studcollid, :studyear)");

//     // $stmt = $conn->prepare($datasql);
//     // $stmt->bindparam("1", $studid);
//     // $stmt->bindparam("2", $studfirstname);
//     // $stmt->bindparam("3", $studlastname);
//     // $stmt->bindparam("4", $studmidname);
//     // $stmt->bindparam("5", $studprogid);
//     // $stmt->bindparam("6", $studcollid);
//     // $stmt->bindparam("7", $studyear);

//     $stmt = $conn->prepare($datasql);

//     $stmt->bindValue(':studid', $studid, PDO::PARAM_STR);
//     $stmt->bindValue(':studfirstname', $studfirstname, PDO::PARAM_STR);
//     $stmt->bindValue(':studlastname', $studlastname, PDO::PARAM_STR);
//     $stmt->bindValue(':studmidname', $studmidname, PDO::PARAM_STR);
//     $stmt->bindValue(':studprogid', $studprogid, PDO::PARAM_STR);
//     $stmt->bindValue(':studcollid', $studcollid, PDO::PARAM_STR);
//     $stmt->bindValue(':studyear', $studyear, PDO::PARAM_STR);

//     // $stmt->execute([$studid, $studfirstname, $studlastname, $studmidname, $studprogid, $studcollid, $studyear]);

//     $stmt->execute();
//     $rowsInserted = $dbStatment->rowCount();

//     if ($stmt->execute()) {

       
//         http_response_code(201);
//         $data=array('message'=>'success');
//         echo json_encode($data);
        
//     } else {
//         $data=array('message'=>'failed');
//         echo json_encode($data);
//     }
// } else {
//     echo json_encode(array('success' => false, 'message' => 'Invalid request method.'));

// }


// kang_sir,
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


// require_once '../db.php';

$requestBody = file_get_contents('php://input');
$studentInsertData = json_decode($requestBody,true);

$message = [];

function validDataInputs($values){

    $idPattern = "/^[1-9][\d]*$/";
    $yearPattern = "/^[1-5]+$/";
    $namePattern = "/^[A-z\s\'\-]+$/";
 
    $validBag = [];
 
    $valueBag = count($values);
 
    foreach($values as $key=>$value){
             if($key === 'studid'){
                 (preg_match($idPattern, $value)) ? $validBag[] = true : $validBag[] = false;
                 $message['errors'][$key] = 'Only numbers not starting with a zero are accepted.';
             } elseif($key === 'studyear'){
                 (preg_match($yearPattern, $value)) ? $validBag[] = true : $validBag[] = false;
                 $message['errors'][$key] = 'Only numbers from 1 to 5 are accepted.';
             } elseif($key === 'studprogid' || $key === 'studcollid'){
                 (preg_match('/^[\d]+$/', $value)) ? $validBag[] = true : $validBag[] = false;
             } else {
                 (preg_match($namePattern,$value)) ? $validBag[] = true : $validBag[] = false;
                 $message['errors'][$key] = 'Only characters, spaces, apostrophies and hyphens are accepted.';
             }
    }
 
 //    var_dump($validBag);
 
    $counter = 0;
 
    foreach($validBag as $validItem){
        if($validItem){
          $counter++;
        }
    }
 
    return ($counter === $valueBag) ? true : false;
 }
 
 function find($id, $conn){
    $search = 'SELECT studid FROM students WHERE studid = ?;';
 
    $searchStatement = $conn->prepare($search);
    $searchStatement->bindParam(1,$id,PDO::PARAM_INT);
    $searchStatement->execute();
 
    return $searchStatement->rowCount();
 }
 
 if(validDataInputs($studentInsertData)){
 
     // echo 'All inputs are valid.';
     if(find($studentInsertData['studid'], $conn) > 0){
         $message['status'] = 'Student record already exists in the system.';
         $message['code'] = 300;
     } else {
         $sql = 'INSERT INTO students VALUES(?,?,?,?,?,?,?);';
 
         $dbStatment = $conn->prepare($sql);
 
         $dbStatment->bindParam(1,$studentInsertData['studid'],PDO::PARAM_INT);
         $dbStatment->bindParam(2,$studentInsertData['studfirstname'],PDO::PARAM_STR);
         $dbStatment->bindParam(3,$studentInsertData['studlastname'],PDO::PARAM_STR);
         $dbStatment->bindParam(4,$studentInsertData['studmidname'],PDO::PARAM_STR);
         $dbStatment->bindParam(5,$studentInsertData['studprogid'],PDO::PARAM_INT);
         $dbStatment->bindParam(6,$studentInsertData['studcollid'],PDO::PARAM_INT);
         $dbStatment->bindParam(7,$studentInsertData['studyear'],PDO::PARAM_INT);
 
         $dbStatment->execute();
 
         $rowsInserted = $dbStatment->rowCount();
 
         if($rowsInserted > 0){
             $message['status'] = 'Student Entry has been added.';
             $message['code'] = 200;
         }
     }
 } else {
     $message['status'] = 'There are some invalid input values.';
     $message['code'] = 400;
 }
 
 echo json_encode($message);
?>