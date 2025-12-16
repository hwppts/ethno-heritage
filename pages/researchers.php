<?php
session_start();
require_once '../includes/db_connect.php';

$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? $_SESSION['username'] : 'Гість';
$is_admin = ($is_logged_in && isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

$sql = "SELECT * FROM researchers WHERE is_deleted = 0 ORDER BY researcher_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Дослідники</title>
    <link rel="stylesheet" href="../styles/index.css?v=10">
    <style>
        .researcher-avatar {
            width: 80px; height: 80px; 
            border-radius: 50%;
            object-fit: cover; 
            border: 3px solid #d4a017;
            display: block; margin: 0 auto;
        }
        .no-photo {
            width: 80px; height: 80px; border-radius: 50%;
            background: #eee; color: #bbb;
            display: flex; align-items: center; justify-content: center;
            font-size: 30px; border: 1px solid #ccc; margin: 0 auto;
        }
        .email-link {
            color: #d4a017; text-decoration: none; border-bottom: 1px dashed #d4a017;
        }
        .email-link:hover { color: #b08512; border-bottom: 1px solid #b08512; }
        
    </style>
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
            <span style="margin-right:15px;">Привіт, <?php echo htmlspecialchars($username); ?></span>
            <a href="artifacts.php">Знахідки</a>
            <a href="expeditions.php">Експедиції</a>
            <a href="documents.php">Документи</a>
            <a href="researchers.php" style="color: #d4a017;">Дослідники</a>
            <?php if ($is_admin): ?>
                <a href="create_researcher.php" style="color: green;">+ Додати</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-logout">Вийти</a>
        </div>
    </nav>

    <div class="page-container">
        
        <div class="title-container" style="text-align: center;">
            <h1 class="page-title">👥 Наші дослідники</h1>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ПІБ</th>
                    <th style="width: 100px; text-align: center;">Фото</th>
                    <th>Посада</th>
                    <th>Контакти</th>
                    <?php if ($is_admin) echo "<th>Дії</th>"; ?>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong>
                                <?php echo htmlspecialchars($row['last_name'] . ' ' . $row['first_name'] . ' ' . $row['middle_name']); ?>
                            </strong>
                        </td>
                        
                        <td style="text-align: center;">
                            <?php 
                                $id = $row['researcher_id'];
                                $found_photo = '';
                                $formats = ['jpg', 'jpeg', 'png', 'webp'];
                                foreach ($formats as $ext) {
                                    $path = "../uploads/researchers/" . $id . "." . $ext;
                                    if (file_exists($path)) { $found_photo = $path; break; }
                                }
                                if ($found_photo) {
                                    echo '<img src="' . $found_photo . '?v='.time().'" class="researcher-avatar">';
                                } else {
                                    echo '<div class="no-photo">👤</div>';
                                }
                            ?>
                        </td>

                        <td><?php echo htmlspecialchars($row['position']); ?></td>

                        <td>
                            <?php if(!empty($row['email'])): ?>
                                📧 <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" class="email-link">
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </a><br>
                            <?php endif; ?>
                            <?php if(!empty($row['phone'])): ?>
                                📞 <?php echo htmlspecialchars($row['phone']); ?>
                            <?php endif; ?>
                        </td>
                        
                        <?php if ($is_admin): ?>
                            <td>
                                <a href="edit.php?id=<?php echo $row['researcher_id']; ?>&type=researcher">✏️</a>
                                <a href="delete_researcher_script.php?id=<?php echo $row['researcher_id']; ?>" 
                                   style="color:red; margin-left:10px;" 
                                   onclick="return confirm('Ви дійсно хочете видалити цього дослідника?');">🗑</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <center><br><a href="index.php" class="btn btn-login">⬅ Повернутись на головну</a></center>
    </div>

</body>
</html>