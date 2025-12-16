<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['login_error'] = "Ви не авторизований користувач! <br>Увійдіть або зареєструйтеся.";
    header("Location: login.php");
    exit;
}

$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? $_SESSION['username'] : 'Гість';

$sql = "SELECT d.*, a.name AS artifact_name 
        FROM documents d
        LEFT JOIN artifacts a ON d.artifact_id = a.artifact_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Документи - EthnoСпадщина</title>
    <link rel="stylesheet" href="../styles/index.css?v=4">
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="brand-container">
            <img src="../uploads/logo_ethno.jpg" alt="Logo" class="logo-img">
            <div class="brand-text">
                <div class="main-title"><span class="font-ethno">Ethno</span><span class="font-heritage">Спадщина</span></div>
            </div>
        </a>
        <div class="menu">
            <span style="color: #333; margin-right:10px;">Привіт, <?php echo htmlspecialchars($username); ?></span>
            
            <a href="artifacts.php">Знахідки</a>
            <a href="expeditions.php">Експедиції</a>
            <a href="documents.php" style="color: #d4a017; border-bottom: 2px solid #d4a017;">Документи</a>
            <a href="researchers.php">Дослідники</a>
            
            <a href="logout.php" class="btn btn-logout">Вийти</a>
        </div>
    </nav>

    <div class="page-container">
        <div class="title-wrapper">
            <h1 class="page-title">📜 Архів документів</h1>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Прев'ю / Дія</th>
                    <th>Назва файлу</th>
                    <th>Тип документу</th>
                    <th>Відноситься до знахідки</th>
                    <th>Дата створення</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td style="text-align: center;">
                            <?php 
                                $file_path = htmlspecialchars($row['file_path']);
                                $full_path = "../uploads/" . $file_path;
                                $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));

                                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                    echo "<a href='$full_path' target='_blank'>
                                            <img src='$full_path' style='width: 60px; height: 60px; object-fit: cover; border-radius: 5px; border: 1px solid #ccc; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>
                                          </a>";
                                } else {
                                    echo "<a href='$full_path' download class='action-btn' style='color: #5D4037; font-size: 24px;' title='Завантажити на ПК'>
                                            💾
                                          </a>";
                                }
                            ?>
                        </td>

                        <td><strong><?php echo htmlspecialchars($row['file_path']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['doc_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['artifact_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" class="btn btn-login">⬅ Повернутися на головну</a>
        </div>
    </div>

</body>
</html>