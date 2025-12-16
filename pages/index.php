<?php
session_start();
require_once '../includes/db_connect.php';

$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? $_SESSION['username'] : 'Гість';

if (isset($_GET['search']) && !$is_logged_in) {
    $_SESSION['login_error'] = "Пошук доступний тільки авторизованим користувачам! <br>Будь ласка, увійдіть.";
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['counted_visit'])) {
    $conn->query("UPDATE site_stats SET visits = visits + 1 WHERE id = 1");
    $_SESSION['counted_visit'] = true;
}
$count_result = $conn->query("SELECT visits FROM site_stats WHERE id = 1");
$visits_data = $count_result->fetch_assoc();
$total_visits = $visits_data['visits'];

$search_value = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EthnoСпадщина</title>
    <link rel="stylesheet" href="../styles/index.css?v=4">
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="brand-container">
            <img src="../uploads/logo_ethno.jpg" alt="Logo" class="logo-img">
            <div class="brand-text">
                <div class="main-title">
                    <span class="font-ethno">Ethno</span><span class="font-heritage">Спадщина</span>
                </div>
                <div class="subtitle">Осередок історичної спадщини</div>
            </div>
        </a>

        <div class="menu">
            <?php if ($is_logged_in): ?>
                <span style="color: #333; margin-right:10px;">Привіт, <?php echo htmlspecialchars($username); ?></span>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="archive.php">Архів</a>
                    <a href="create.php">Додати</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-logout">Вийти</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-login">Вхід</a>
                <a href="register.php" class="btn btn-register">Реєстрація</a>
            <?php endif; ?>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Збережемо нашу історію</h1>
            <p>Електронний реєстр етнографічних експедицій та знахідок</p>

            <form action="index.php" method="GET" class="search-box">
                <input type="text" name="search" 
                       placeholder="Назва, вік (напр. XIX ст.) або матеріал..." 
                       value="<?php echo $search_value; ?>" autocomplete="off">
                <button type="submit">Пошук</button>
            </form>

            <div class="cards-container">
                <a href="artifacts.php" class="card"><span class="card-icon">🏺</span>Всі знахідки</a>
                <a href="expeditions.php" class="card"><span class="card-icon">🗺️</span>Експедиції</a>
                <a href="documents.php" class="card"><span class="card-icon">📜</span>Документи</a>
                <a href="researchers.php" class="card"><span class="card-icon">👥</span>Дослідники</a>
            </div>
        </div>
    </section>

    <div id="results-anchor" style="padding: 50px 20px; max-width: 1200px; margin: 0 auto;">
        
        <?php
        if (isset($_GET['search']) && $is_logged_in) {
            $search = $conn->real_escape_string(trim($_GET['search']));
            
            echo "<h2 class='page-title'>🔍 Результати пошуку: \"$search\"</h2>";
            
            $sql = "SELECT artifacts.*, expeditions.name AS exp_name, expeditions.region AS exp_region
                    FROM artifacts 
                    LEFT JOIN expeditions ON artifacts.expedition_id = expeditions.expedition_id
                    WHERE artifacts.is_deleted = 0 
                    AND (
                        artifacts.name LIKE '%$search%' 
                        OR artifacts.description LIKE '%$search%'
                        OR artifacts.material LIKE '%$search%'
                        OR artifacts.finding_place LIKE '%$search%'
                        OR artifacts.approximate_age LIKE '%$search%'
                    )";
            
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table class='data-table'>
                        <thead>
                            <tr>
                                <th>Фото / Файли</th>
                                <th>Назва / Вік</th> <th>Експедиція</th>
                                <th>Опис</th>
                                <th>Статус</th>
                            </tr>
                        </thead>
                        <tbody>";
                
                while($row = $result->fetch_assoc()) {
                    $statusClass = 'status-rest';
                    if (strpos($row['current_status'], 'музеї') !== false) $statusClass = 'status-museum';
                    if (strpos($row['current_status'], 'Втрачено') !== false) $statusClass = 'status-lost';

                    echo "<tr>";
                    
                    echo "<td style='text-align:center;'>";
                        $art_id = $row['artifact_id'];
                        $doc_sql = "SELECT * FROM documents WHERE artifact_id = $art_id";
                        $doc_result = $conn->query($doc_sql);

                        if ($doc_result->num_rows > 0) {
                            while($doc = $doc_result->fetch_assoc()) {
                                $file_path = htmlspecialchars($doc['file_path']);
                                $full_path = "../uploads/" . $file_path;
                                $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));

                                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                    echo "<a href='$full_path' target='_blank'>
                                            <img src='$full_path' style='width: 80px; height: 80px; object-fit: cover; border-radius: 5px; border: 1px solid #ccc;' title='Натисніть, щоб збільшити'>
                                          </a><br>";
                                } else {
                                    echo "<a href='$full_path' download class='action-btn' style='font-size:12px; color:#5D4037;' title='Завантажити файл'>
                                            💾 Скачати<br><small>$file_path</small>
                                          </a><br>";
                                }
                            }
                        } else {
                            echo "<span style='color:#ccc; font-size:20px;'>📷</span>";
                        }
                    echo "</td>";

                    echo "<td>
                            <strong>" . htmlspecialchars($row['name']) . "</strong>";
                    
                    if (!empty($row['approximate_age'])) {
                        echo "<br><span style='font-size: 0.8em; color: #555; background: #eee; padding: 2px 5px; border-radius: 4px; margin-top:5px; display:inline-block;'>🕰 " . htmlspecialchars($row['approximate_age']) . "</span>";
                    }

                    echo "<br><small style='color:#777;'>" . htmlspecialchars($row['material']) . "</small>
                          </td>";

                    echo "<td>" . htmlspecialchars($row['exp_name']) . "<br><small>(" . htmlspecialchars($row['exp_region']) . ")</small></td>";
                    echo "<td>" . nl2br(htmlspecialchars($row['description'])) . "</td>";
                    echo "<td><span class='status-badge $statusClass'>" . htmlspecialchars($row['current_status']) . "</span></td>";
                    echo "</tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "
                <div class='search-empty-card'>
                    <span class='empty-icon'>🧐</span>
                    <h3 class='empty-title'>На жаль, нічого не знайдено</h3>
                    <p class='empty-text'>Ми не знайшли записів за запитом <span class='highlight'>$search</span>.</p>
                </div>";
            }
        }
        ?>
    </div>

    <footer class="site-footer">
        <div class="counter-box">
            👁️ Відвідувань сайту: <span><?php echo $total_visits; ?></span>
        </div>
        <p>&copy; 2025 EthnoСпадщина. Всі права захищено.</p>
    </footer>

    </body>
</html>