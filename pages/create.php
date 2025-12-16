<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Доступ заборонено!");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $art_name = trim($_POST['name']);
    $material = trim($_POST['material']);
    $finding_place = trim($_POST['finding_place']);
    $status = $_POST['current_status'];
    $description = trim($_POST['description']);
    $new_exp_name = trim($_POST['new_exp_name']);
    $discovery_date = $_POST['discovery_date'];
    $approximate_age = trim($_POST['approximate_age']); 
    
    $expedition_id = null;

    if (!empty($new_exp_name)) {
        $new_exp_region = trim($_POST['new_exp_region']);
        $new_exp_start = $_POST['new_exp_start'];
        $new_exp_end = $_POST['new_exp_end'];
        $new_exp_desc = trim($_POST['new_exp_desc']);
        $chief_id = $_POST['chief_researcher_id'];

        $sql_exp = "INSERT INTO expeditions (name, region, start_date, end_date, description, chief_researcher_id, is_deleted) 
                    VALUES (?, ?, ?, ?, ?, ?, 0)";
        $stmt_exp = $conn->prepare($sql_exp);
        $stmt_exp->bind_param("sssssi", $new_exp_name, $new_exp_region, $new_exp_start, $new_exp_end, $new_exp_desc, $chief_id);
        
        if ($stmt_exp->execute()) {
            $expedition_id = $conn->insert_id;
        } else {
            $message = "Помилка створення експедиції: " . $conn->error;
        }

    } else {
        $expedition_id = $_POST['existing_expedition_id'];
    }

    if ($expedition_id && !empty($art_name) && empty($message)) {
        $sql = "INSERT INTO artifacts (expedition_id, name, material, finding_place, current_status, discovery_date, approximate_age, description, is_deleted) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssss", $expedition_id, $art_name, $material, $finding_place, $status, $discovery_date, $approximate_age, $description);

        if ($stmt->execute()) {
            header("Location: artifacts.php");
            exit;
        } else {
            $message = "<p style='color:red'>Помилка додавання знахідки: " . $conn->error . "</p>";
        }
    }
}

$exp_result = $conn->query("SELECT expedition_id, name FROM expeditions WHERE is_deleted = 0");
$res_result = $conn->query("SELECT researcher_id, CONCAT(last_name, ' ', first_name) as fullname FROM researchers WHERE is_deleted = 0");
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати знахідку</title>
    <link rel="stylesheet" href="../styles/index.css?v=4">
    <style>
        .section-box {
            background: #fff;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .new-exp-box {
            background: #fff8e1; 
            border: 1px solid #d4a017;
        }
        .separator {
            text-align: center; 
            font-weight: bold; 
            color: #5D4037; 
            margin: 15px 0;
            position: relative;
        }
    </style>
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
            <a href="artifacts.php" style="color: #5D4037;">⬅ Скасувати</a>
        </div>
    </nav>

    <section class="auth-section">
        <div class="auth-card" style="max-width: 700px; text-align: left;">
            <h2 style="text-align: center;">➕ Додати нову знахідку</h2>
            <?php if($message) echo "<p style='color:red; text-align:center;'>$message</p>"; ?>

            <form method="post">
                
                <div class="section-box">
                    <label style="font-weight:bold; color: #5D4037;">1. Виберіть існуючу експедицію:</label>
                    <select name="existing_expedition_id" class="auth-input">
                        <?php while($exp = $exp_result->fetch_assoc()): ?>
                            <option value="<?php echo $exp['expedition_id']; ?>">
                                <?php echo htmlspecialchars($exp['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="separator">- АБО -</div>

                <div class="section-box new-exp-box">
                    <label style="font-weight:bold; color: #d4a017;">2. Створіть нову (якщо немає в списку):</label>
                    <p style="font-size: 12px; color: #666; margin-top: 0;">Заповнюйте ці поля, тільки якщо хочете додати нову експедицію.</p>
                    
                    <label>Назва нової експедиції:</label>
                    <input type="text" name="new_exp_name" class="auth-input" placeholder="Введіть назву...">
                    
                    <div style="display:flex; gap:10px;">
                        <div style="flex:1;">
                            <label>Регіон:</label>
                            <input type="text" name="new_exp_region" class="auth-input">
                        </div>
                        <div style="flex:1;">
                            <label>Керівник:</label>
                            <select name="chief_researcher_id" class="auth-input">
                                <?php while($res = $res_result->fetch_assoc()): ?>
                                    <option value="<?php echo $res['researcher_id']; ?>">
                                        <?php echo htmlspecialchars($res['fullname']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1;">
                            <label>Початок:</label>
                            <input type="date" name="new_exp_start" class="auth-input">
                        </div>
                        <div style="flex:1;">
                            <label>Кінець:</label>
                            <input type="date" name="new_exp_end" class="auth-input">
                        </div>
                    </div>
                    
                    <label>Опис експедиції:</label>
                    <textarea name="new_exp_desc" class="auth-input" rows="2"></textarea>
                </div>

                <hr style="border: 0; border-top: 2px solid #5D4037; margin: 20px 0;">

                <h3 style="color: #333;">🏺 Дані про знахідку</h3>
                
                <label>Назва артефакту:</label>
                <input type="text" name="name" class="auth-input" required>

                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>📅 Дата знахідки:</label>
                        <input type="date" name="discovery_date" class="auth-input" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div style="flex:1;">
                        <label>🕰 Приблизний вік:</label>
                        <input type="text" name="approximate_age" class="auth-input" placeholder="Напр: XIX ст.">
                    </div>
                </div>

                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>Матеріал:</label>
                        <input type="text" name="material" class="auth-input">
                    </div>
                    <div style="flex:1;">
                        <label>Місце знахідки:</label>
                        <input type="text" name="finding_place" class="auth-input">
                    </div>
                </div>

                <label>Статус:</label>
                <select name="current_status" class="auth-input">
                    <option value="В музеї">🏛 В музеї</option>
                    <option value="На реставрації">🛠 На реставрації</option>
                    <option value="Втрачено">❌ Втрачено / Приватна колекція</option>
                    <option value="In situ">📍 In situ (на місці)</option>
                    <option value="Спірне питання">⚖️ Спірне питання</option>
                </select>

                <label>Опис знахідки:</label>
                <textarea name="description" class="auth-input" rows="4"></textarea>

                <button type="submit" class="btn-submit">Зберегти все</button>
            </form>
        </div>
    </section>

</body>
</html>