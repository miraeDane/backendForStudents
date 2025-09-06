<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
require_once 'connect.php';

$collegeSQL = "SELECT * FROM colleges";
$prep = $conn->prepare($collegeSQL);
$prep->execute();
$collegeresult = $prep->fetchAll(PDO::FETCH_ASSOC);


$programSQL = "SELECT * FROM programs";
$stmt = $conn->prepare($programSQL);
$stmt->execute();
$programresult = $stmt->fetchAll(PDO::FETCH_ASSOC);


$deptSQL = "SELECT * FROM departments";
$stmt = $conn->prepare($deptSQL);
$stmt->execute();
$deptresult = $stmt->fetchAll(PDO::FETCH_ASSOC);

$studentSQL = 'SELECT s.studid, s.studfirstname, s.studlastname, LEFT(s.studmidname, 1) AS "studmidinitial", p.progfullname, c.collshortname, s.studyear
FROM students s
JOIN programs p ON s.studprogid = p.progid 
   JOIN colleges c ON s.studcollid = c.collid
';
$stmt = $conn->prepare($studentSQL);
$stmt->execute();
$studentresult = $stmt->fetchAll(PDO::FETCH_ASSOC);


$studentId = isset($_GET['studid']) ? $_GET['studid'] : null;

$studentSQL = 'SELECT s.studid, s.studfirstname, s.studlastname, studmidname, s.studprogid, s.studcollid, s.studyear
FROM students s
JOIN programs p ON s.studprogid = p.progid 
JOIN colleges c ON s.studcollid = c.collid
WHERE s.studid = :studentId'; 

$stmt = $conn->prepare($studentSQL);
$stmt->bindParam(':studentId', $studentId); 
$stmt->execute();
$studentDetail = $stmt->fetchAll(PDO::FETCH_ASSOC);


$collegeId = isset($_GET['collid']) ? $_GET['collid'] : null;

$collegeSQL = 'SELECT c.collid, c.collfullname, c.collshortname
FROM colleges c
WHERE c.collid = :collid'; 

$stmt = $conn->prepare($collegeSQL);
$stmt->bindParam(':collid', $studentId); 
$stmt->execute();
$collegeDetail = $stmt->fetchAll(PDO::FETCH_ASSOC);


$programId = isset($_GET['progid']) ? $_GET['progid'] : null;

$programSQL = 'SELECT p.progid, p.progfullname, p.progshortname, p.progcollid, p.progcolldeptid
FROM programs p
WHERE p.progid = :progid'; 

$stmt = $conn->prepare($programSQL);
$stmt->bindParam(':progid', $programId); 
$stmt->execute();
$programDetail = $stmt->fetchAll(PDO::FETCH_ASSOC);


$departmentId = isset($_GET['deptid']) ? $_GET['deptid'] : null;

$departmentSQL = 'SELECT d.deptid, d.deptfullname, d.deptshortname, d.deptcollid
FROM departments d
WHERE d.deptid = :deptid'; 

$stmt = $conn->prepare($departmentSQL);
$stmt->bindParam(':deptid', $departmentId); 
$stmt->execute();
$departmentDetail = $stmt->fetchAll(PDO::FETCH_ASSOC);
 


$data = [
    'collegeresult' => $collegeresult,
    'programsresult' => $programresult,
    'departmentsresult' => $deptresult,
    'studentresult' => $studentresult,
    'studentDetail' => $studentDetail,
    'collegeDetail' => $collegeDetail,
    'programDetail' => $programDetail,
    'departmentDetail' => $departmentDetail

];

header('Content-Type: application/json');
echo json_encode($data);

?>