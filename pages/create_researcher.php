<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Доступ заборонено! Тільки для дослідників.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $last_name = trim($_POST['last_name']);
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $position = trim($_POST['position']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if (!empty($last_name) && !empty($first_name) && empty($message)) {
        $sql = "INSERT INTO researchers (last_name, first_name, middle_name, position, email, phone, is_deleted)
                VALUES (?, ?, ?, ?, ?, ?, 0)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssss",
            $last_name,
            $first_name,
            $middle_name,
            $position,
            $email,
            $phone
        );

        if ($stmt->execute()) {
            header("Location: researchers.php");
            exit;
        } else {
            $message = "<p style='color:red'>Помилка бази даних: " . $conn->error . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати дослідника</title>
    <link rel="stylesheet" href="../styles/index.css?v=4">
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="brand-container">
            <img src="../uploads/logo_ethno.jpg" alt="Logo" class="logo-img">
            <div class="brand-text">
                <div class="main-title">EthnoСпадщина</div>
            </div>
        </a>
        <div class="menu">
            <a href="researchers.php" style="color: #5D4037;">⬅ Скасувати</a>
        </div>
    </nav>

    <section class="auth-section">
        <div class="auth-card" style="max-width: 600px;">
            <h2>👤 Новий дослідник</h2>
            <?php echo $message; ?>

            <form method="post">
                
                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label style="display:block; text-align:left;">Прізвище:</label>
                        <input type="text" name="last_name" class="auth-input" required>
                    </div>
                    <div style="flex:1;">
                        <label style="display:block; text-align:left;">Ім'я:</label>
                        <input type="text" name="first_name" class="auth-input" required>
                    </div>
                </div>
                
                <label style="display:block; text-align:left;">По батькові:</label>
                <input type="text" name="middle_name" class="auth-input">

                <label style="display:block; text-align:left;">Посада:</label>
                <input type="text" name="position" class="auth-input" placeholder="Напр: Етнограф, Фотограф">

                <label style="display:block; text-align:left;">Email:</label>
                <input type="email" name="email" class="auth-input">

                <label style="display:block; text-align:left;">Телефон:</label>
                <input type="text" name="phone" class="auth-input" placeholder="+380...">

                <button type="submit" class="btn-submit">Додати колегу</button>
            </form>
        </div>
    </section>

</body>
</html>