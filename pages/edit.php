<?php
session_start();
require_once '../includes/db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Доступ заборонено!");
}

$id = $_GET['id'] ?? null;
$type = $_GET['type'] ?? 'artifact'; 

if (!$id) {
    header("Location: index.php");
    exit;
}

$message = "";
if ($type === 'researcher') {
    $stmt = $conn->prepare("SELECT * FROM researchers WHERE researcher_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $record = $stmt->get_result()->fetch_assoc();
    if (!$record) die("Дослідника не знайдено!");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $last_name = trim($_POST['last_name']);
        $first_name = trim($_POST['first_name']);
        $middle_name = trim($_POST['middle_name']);
        $position = trim($_POST['position']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);

        $stmt_upd = $conn->prepare("UPDATE researchers SET last_name=?, first_name=?, middle_name=?, position=?, email=?, phone=? WHERE researcher_id=?");
        $stmt_upd->bind_param("ssssssi", $last_name, $first_name, $middle_name, $position, $email, $phone, $id);
        
        if ($stmt_upd->execute()) { header("Location: researchers.php"); exit; } 
        else { $message = "Помилка SQL: " . $conn->error; }
    }
} else { 
    $stmt = $conn->prepare("SELECT * FROM artifacts WHERE artifact_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $record = $stmt->get_result()->fetch_assoc();
    if (!$record) die("Артефакт не знайдено!");
    
    $exp_result = $conn->query("SELECT expedition_id, name FROM expeditions WHERE is_deleted = 0");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = trim($_POST['name']);
        $expedition_id = $_POST['expedition_id'];
        $material = trim($_POST['material']);
        $finding_place = trim($_POST['finding_place']);
        $status = $_POST['current_status'];
        $description = trim($_POST['description']);
        $discovery_date = $_POST['discovery_date'];
        $approximate_age = trim($_POST['approximate_age']);

        $sql_upd = "UPDATE artifacts SET name=?, expedition_id=?, material=?, finding_place=?, current_status=?, discovery_date=?, approximate_age=?, description=? WHERE artifact_id=?";
        $stmt_upd = $conn->prepare($sql_upd);
        $stmt_upd->bind_param("sissssssi", $name, $expedition_id, $material, $finding_place, $status, $discovery_date, $approximate_age, $description, $id);

        if ($stmt_upd->execute()) { header("Location: artifacts.php"); exit; } 
        else { $message = "Помилка SQL: " . $conn->error; }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагування</title>
    <link rel="stylesheet" href="../styles/index.css?v=10">
    <style>
        .info-box {
            background: #eef; padding: 10px; border: 1px solid #ccd; 
            margin-bottom: 15px; border-radius: 5px; color: #444; font-size: 0.9em;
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
            <a href="<?php echo ($type === 'researcher') ? 'researchers.php' : 'artifacts.php'; ?>" style="color: #5D4037; font-weight: bold;">
                ⬅ Скасувати
            </a>
        </div>
    </nav>

    <section class="auth-section">
        <div class="auth-card" style="max-width: 600px;">
            <h2>✏️ Редагування: <?php echo ($type === 'researcher') ? 'Дослідник' : 'Артефакт'; ?></h2>
            
            <?php if($message) echo "<p style='color:red'>$message</p>"; ?>
            
            <form method="post">
                <?php if ($type === 'researcher'): ?>
                    <label>Прізвище:</label> <input type="text" name="last_name" class="auth-input" value="<?php echo htmlspecialchars($record['last_name']); ?>" required>
                    <label>Ім'я:</label> <input type="text" name="first_name" class="auth-input" value="<?php echo htmlspecialchars($record['first_name']); ?>" required>
                    <label>По батькові:</label> <input type="text" name="middle_name" class="auth-input" value="<?php echo htmlspecialchars($record['middle_name']); ?>">
                    <label>Посада:</label> <input type="text" name="position" class="auth-input" value="<?php echo htmlspecialchars($record['position']); ?>">
                    <label>Email:</label> <input type="email" name="email" class="auth-input" value="<?php echo htmlspecialchars($record['email']); ?>">
                    <label>Телефон:</label> <input type="text" name="phone" class="auth-input" value="<?php echo htmlspecialchars($record['phone']); ?>">
                <?php else: ?>
                    <label>Назва:</label> <input type="text" name="name" class="auth-input" value="<?php echo htmlspecialchars($record['name']); ?>" required>
                    <label>Експедиція:</label>
                    <select name="expedition_id" class="auth-input">
                        <?php while($exp = $exp_result->fetch_assoc()): ?>
                            <option value="<?php echo $exp['expedition_id']; ?>" <?php if($exp['expedition_id'] == $record['expedition_id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($exp['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <div style="display:flex; gap:10px;">
                        <div style="flex:1;"><label>Дата:</label><input type="date" name="discovery_date" class="auth-input" value="<?php echo $record['discovery_date']; ?>"></div>
                        <div style="flex:1;"><label>Вік:</label><input type="text" name="approximate_age" class="auth-input" value="<?php echo htmlspecialchars($record['approximate_age']); ?>"></div>
                    </div>
                    <label>Матеріал:</label> <input type="text" name="material" class="auth-input" value="<?php echo htmlspecialchars($record['material']); ?>">
                    <label>Місце:</label> <input type="text" name="finding_place" class="auth-input" value="<?php echo htmlspecialchars($record['finding_place']); ?>">
                    <label>Статус:</label>
                    <select name="current_status" class="auth-input">
                        <option value="В музеї" <?php if(strpos($record['current_status'],'музеї')!==false) echo 'selected'; ?>>🏛 В музеї</option>
                        <option value="На реставрації" <?php if(strpos($record['current_status'],'реставрації')!==false) echo 'selected'; ?>>🛠 На реставрації</option>
                        <option value="Втрачено" <?php if(strpos($record['current_status'],'Втрачено')!==false) echo 'selected'; ?>>❌ Втрачено</option>
                        <option value="In situ" <?php if(strpos($record['current_status'],'situ')!==false) echo 'selected'; ?>>📍 In situ</option>
                    </select>
                    <label>Опис:</label> <textarea name="description" class="auth-input" rows="4"><?php echo htmlspecialchars($record['description']); ?></textarea>
                <?php endif; ?>
                <button type="submit" class="btn-submit">Зберегти зміни</button>
            </form>
        </div>
    </section>
</body>
</html>