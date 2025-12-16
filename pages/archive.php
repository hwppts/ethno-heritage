<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Доступ до архіву заборонено. Тільки для дослідників.");
}

$is_logged_in = isset($_SESSION['user_id']);
$username = $_SESSION['username'];
$sql = "SELECT artifacts.*, expeditions.name AS exp_name 
        FROM artifacts 
        LEFT JOIN expeditions ON artifacts.expedition_id = expeditions.expedition_id
        WHERE artifacts.is_deleted = 1";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Архів - EthnoСпадщина</title>
    <link rel="stylesheet" href="../styles/index.css?v=3">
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
            <a href="artifacts.php" style="color: #5D4037;">⬅ Повернутися до реєстру</a>
        </div>
    </nav>

    <div class="page-container">
        <div class="title-wrapper">
            <h1 class="page-title">🗑 Архів видалених записів</h1>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Назва</th>
                        <th>Експедиція</th>
                        <th>Колишній статус</th>
                        <th>Дії</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr style="opacity: 0.8; background-color: #f2f2f2;"> 
                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['exp_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['current_status']); ?></td>
                            <td>
                                <a href="restore.php?id=<?php echo $row['artifact_id']; ?>" 
                                   class="action-btn" 
                                   style="color: green; font-weight: bold;"
                                   title="Відновити з архіву"
                                   onclick="return confirm('Повернути цей запис у головну таблицю?');">
                                   ♻️ Відновити
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align:center; padding:50px; color:#777; background:white; border-radius:10px;">
                <h3>Архів порожній</h3>
                <p>Тут з'являться записи, які ви видалите.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>