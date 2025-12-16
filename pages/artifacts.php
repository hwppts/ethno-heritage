<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? $_SESSION['username'] : 'Гість';
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

$sql = "SELECT artifacts.*, 
               expeditions.name AS exp_name,
               expeditions.start_date AS exp_start,
               expeditions.end_date AS exp_end
        FROM artifacts 
        LEFT JOIN expeditions ON artifacts.expedition_id = expeditions.expedition_id
        WHERE artifacts.is_deleted = 0 
        ORDER BY artifacts.artifact_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Знахідки - EthnoСпадщина</title>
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
            
            <a href="artifacts.php" style="color: #d4a017; border-bottom: 2px solid #d4a017;">Знахідки</a>
            <a href="expeditions.php">Експедиції</a>
            <a href="documents.php">Документи</a>
            <a href="researchers.php">Дослідники</a>

            <?php if ($is_admin): ?>
                <a href="create.php" style="color: green;">+ Додати</a>
            <?php endif; ?>
            
            <a href="logout.php" class="btn btn-logout">Вийти</a>
        </div>
    </nav>

    <div class="page-container" style="max-width: 1450px;">
        <div class="title-wrapper">
            <h1 class="page-title">🏺 Реєстр знахідок</h1>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Назва</th>
                    <th>Вік</th>
                    <th>Експедиція</th>
                    <th>Дати експедиції</th> <th>Дата знахідки</th>
                    <th>Матеріал</th>
                    <th>Місце</th>
                    <th>Статус</th>
                    <?php if ($is_admin) echo "<th>Дії</th>"; ?>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['approximate_age']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['exp_name']); ?>
                        </td>

                        <td style="font-size: 0.9em; color: #555;">
                            <?php echo $row['exp_start'] . ' — ' . $row['exp_end']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['discovery_date']); ?>
                        </td>
                        
                        <td><?php echo htmlspecialchars($row['material']); ?></td>
                        
                        <td><?php echo htmlspecialchars($row['finding_place']); ?></td>
                        
                        <td>
                            <?php 
                                $status = $row['current_status'];
                                $class = '';
                                if (strpos($status, 'музеї') !== false) $class = 'status-museum';
                                elseif (strpos($status, 'реставрації') !== false) $class = 'status-restoration';
                                elseif (strpos($status, 'Втрачено') !== false) $class = 'status-lost';
                                elseif (strpos($status, 'Спірне') !== false) $class = 'status-dispute';
                                else $class = 'status-insitu';
                            ?>
                            <span class="status-badge <?php echo $class; ?>">
                                <?php echo htmlspecialchars($status); ?>
                            </span>
                        </td>
                        
                        <?php if ($is_admin): ?>
                            <td>
                                <a href="edit.php?id=<?php echo $row['artifact_id']; ?>" class="action-btn" title="Редагувати">✏️</a>
                                <a href="delete_script.php?id=<?php echo $row['artifact_id']; ?>" 
                                   class="action-btn" 
                                   style="color:red;"
                                   onclick="return confirm('⚠️ УВАГА! \n\nПеремістити в архів?');">
                                   🗑
                                </a>
                            </td>
                        <?php endif; ?>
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