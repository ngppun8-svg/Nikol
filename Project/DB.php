<?php
$severname = "localhost";
$username = "root";
$password = "";
$dbname = "nikol";

try {
    $conn = new mysqli($severname,$username,$password,$dbname);
    echo"sql is connected successfully";
} catch(Exception $e) {
    echo"error detected";
}
?>