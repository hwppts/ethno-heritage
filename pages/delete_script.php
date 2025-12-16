<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Доступ заборонено! Тільки для дослідників.");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "UPDATE artifacts SET is_deleted = 1 WHERE artifact_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: artifacts.php"); 
        exit;
    } else {
        echo "Помилка видалення: " . $conn->error;
    }
} else {
    header("Location: artifacts.php");
    exit;
}
?>