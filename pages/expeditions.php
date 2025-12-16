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

$sql = "SELECT e.*, CONCAT(r.last_name, ' ', r.first_name) AS leader 
        FROM expeditions e
        LEFT JOIN researchers r ON e.chief_researcher_id = r.researcher_id
        WHERE e.is_deleted = 0";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Експедиції - EthnoСпадщина</title>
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
            <a href="expeditions.php" style="color: #d4a017; border-bottom: 2px solid #d4a017;">Експедиції</a>
            <a href="documents.php">Документи</a>
            <a href="researchers.php">Дослідники</a>
            
            <a href="logout.php" class="btn btn-logout">Вийти</a>
        </div>
    </nav>

    <div class="page-container">
        <div class="title-wrapper">
            <h1 class="page-title">🗺️ Етнографічні експедиції</h1>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Назва</th>
                    <th>Регіон</th>
                    <th>Дати</th>
                    <th>Керівник</th>
                    <th>Опис</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['region']); ?></td>
                        <td><?php echo $row['start_date'] . ' — ' . $row['end_date']; ?></td>
                        <td><?php echo htmlspecialchars($row['leader']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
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