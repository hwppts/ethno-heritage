<?php
require_once '../includes/db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $secret_code = trim($_POST['secret_code']);
    

    if ($secret_code === "ethno2024") {
        $role = 'admin';
        $researcher_id = 1; 
    } else {
        $role = 'user';
        $researcher_id = NULL;
    }

    if (!empty($username) && !empty($password)) {
        $check = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();
        
        if ($check->num_rows > 0) {
            $message = "<span style='color:red'>Такий логін вже існує!</span>";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO users (username, password_hash, role, researcher_id) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $username, $password_hash, $role, $researcher_id);

            if ($stmt->execute()) {
                $roleName = ($role === 'admin') ? "Дослідника" : "Користувача";
                $message = "<span style='color:green'>Акаунт $roleName створено! <a href='login.php'>Увійти</a></span>";
            } else {
                $message = "<span style='color:red'>Помилка реєстрації.</span>";
            }
        }
    } else {
        $message = "<span style='color:red'>Заповніть логін і пароль!</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Реєстрація - EthnoСпадщина</title>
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
            <a href="login.php" class="btn btn-login">Вхід</a>
        </div>
    </nav>

    <section class="auth-section">
        <div class="auth-card">
            <h2>Реєстрація</h2>
            <?php if($message) echo "<p>$message</p>"; ?>

            <form method="post">
                <input type="text" name="username" class="auth-input" placeholder="Вигадайте логін" required>
                <input type="password" name="password" class="auth-input" placeholder="Вигадайте пароль" required>
                
                <hr style="border: 0; border-top: 1px solid #ddd; margin: 15px 0;">
                <p style="font-size: 12px; color: #666; margin-bottom: 5px;">Тільки для працівників:</p>
                <input type="password" name="secret_code" class="auth-input" placeholder="Код дослідника (необов'язково)">
                
                <button type="submit" class="btn-submit">Створити акаунт</button>
            </form>

            <div class="auth-link">Вже є акаунт? <a href="login.php">Увійти тут</a></div>
        </div>
    </section>

</body>
</html>