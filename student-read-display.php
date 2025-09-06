<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once 'connect.php';

try {
    $query = 'SELECT s.studid, s.studfirstname, s.studlastname, p.progfullname, c.collshortname, s.studyear
     FROM students s;
     JOIN programs p ON s.studprogid = p.progid 
        JOIN colleges c ON s.studcollid = c.collid" 
     ';

    $queryStatement = $conn->prepare($query);

    $queryStatement->execute();

    echo json_encode($queryStatement->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $error){
     echo $error->getMessage();
}