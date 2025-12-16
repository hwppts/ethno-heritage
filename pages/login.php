<?php
session_start();
require_once '../includes/db_connect.php';

$message = "";
if (isset($_SESSION['login_error'])) {
    $message = "<span style='color:red; font-weight:bold;'>" . $_SESSION['login_error'] . "</span>";
    unset($_SESSION['login_error']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role']; 
            
            header("Location: index.php");
            exit;
        } else {
            $message = "<span style='color:red'>Невірний пароль!</span>";
        }
    } else {
        $message = "<span style='color:red'>Користувача не знайдено!</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід - EthnoСпадщина</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="brand-container">
            <img src="../uploads/logo_ethno.jpg" alt="Logo" class="logo-img">
            <div class="brand-text">
                <div class="main-title"><span class="font-ethno">Ethno</span><span class="font-heritage">Спадщина</span></div>
                <div class="subtitle">Осередок історичної спадщини</div>
            </div>
        </a>
        <div class="menu">
            <a href="register.php" class="btn btn-register">Реєстрація</a>
        </div>
    </nav>

    <section class="auth-section">
        <div class="auth-card">
            <h2>Вхід у систему</h2>
            
            <?php if($message) echo "<p style='margin-bottom:15px;'>$message</p>"; ?>

            <form method="post">
                <input type="text" name="username" class="auth-input" placeholder="Ваш логін" required>
                <input type="password" name="password" class="auth-input" placeholder="Ваш пароль" required>
                <button type="submit" class="btn-submit">Увійти</button>
            </form>

            <div class="auth-link">Ще не зареєстровані? <a href="register.php">Створити акаунт</a></div>
        </div>
    </section>

</body>
</html>