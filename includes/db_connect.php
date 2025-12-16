<?php
$servername = "127.0.0.1"; 
$username = "ethno_user";   
$password = "pass123";      
$dbname = "ethno_heritage"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>