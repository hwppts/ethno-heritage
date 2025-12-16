<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Доступ заборонено");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "UPDATE artifacts SET is_deleted = 0 WHERE artifact_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: archive.php"); 
    } else {
        echo "Помилка відновлення: " . $conn->error;
    }
}
?>