<?php
// include the databdade
include 'Db.php';
// lets the browser know it is dealing wirh json data
header('Content-Type: application/json');
// gets the data from the sql database
// gets the names from the columns
$beats = $pdo->query('SELECT * FROM beats')->fetchAll(PDO::FETCH_ASSOC);
// outputs the above in json format
echo json_encode($beats);
