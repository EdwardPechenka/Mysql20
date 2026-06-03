<?php 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

include 'db.php'; 

if (!file_exists(__DIR__ . '/database.sqlite')) {
    include 'migrate.php';
    exit();
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>PDO Lessons (SQLite)</title>
</head>
<body>
    <h1>Розклад занять</h1>
    
    <form action="get_group_schedule.php" method="GET">
        <label for="group">Оберіть групу:</label>
        <select name="group" id="group">
            <?php
            $stmt = $pdo->query('SELECT ID_Groups, title FROM "groups"');
            while ($row = $stmt->fetch()) { 
                echo "<option value=\"" . htmlspecialchars($row['title']) . "\">" . htmlspecialchars($row['title']) . "</option>";
            }
            ?>
        </select>
        <button type="submit">Отримати розклад</button>
    </form>

    <form action="get_teacher_schedule.php" method="GET">
        <label for="teacher">Оберіть викладача:</label>
        <select name="teacher" id="teacher">
            <?php
            $stmt = $pdo->query('SELECT ID_Teacher, name FROM teacher');
            while ($row = $stmt->fetch()) { 
                echo "<option value=\"" . htmlspecialchars((string)$row['ID_Teacher']) . "\">" . htmlspecialchars($row['name']) . "</option>";
            }
            ?>
        </select>
        <button type="submit">Отримати розклад</button>
    </form>

    <form action="get_auditorium_schedule.php" method="GET">
        <label for="auditorium">Оберіть аудиторію:</label>
        <select name="auditorium" id="auditorium">
            <?php
            $stmt = $pdo->query('SELECT DISTINCT auditorium FROM lesson ORDER BY auditorium');
            while ($row = $stmt->fetch()) { 
                echo "<option value=\"" . htmlspecialchars($row['auditorium']) . "\">" . htmlspecialchars($row['auditorium']) . "</option>";
            }
            ?>
        </select>
        <button type="submit">Отримати розклад</button>
    </form>
</body>
</html>