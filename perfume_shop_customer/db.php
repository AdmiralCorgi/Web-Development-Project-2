<?php
$host = "127.0.0.1";
$user = "root";     
$pass = "";         
$db   = "perfume_shop";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>