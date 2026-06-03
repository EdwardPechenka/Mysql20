<?php
include 'db.php';
$type = $_GET['query'] ?? '1';
echo "<body style='font-family:sans-serif; margin:30px; background:#f8f9fa;'>";

if ($type == '1') {
    $p_id = $_GET['project_id'] ?? '';
    $date = $_GET['task_date'] ?? '';
    // Оскільки в worker немає поля name, виводимо ID працівника та опис роботи
    $stmt = $db->prepare("SELECT wk.FID_WORKER as Worker_ID, wk.description, wk.time_start, wk.time_end FROM work wk 
                          WHERE wk.FID_PROJECTS = ? AND wk.date = ?");
    $stmt->execute([$p_id, $date]);
    echo "<h2>Виконані завдання за проєктом на дату $date</h2>";
    $res = $stmt->fetchAll();
} elseif ($type == '2') {
    $p_id = $_GET['time_project_id'] ?? '';
    $stmt = $db->prepare("SELECT time_start, time_end FROM work WHERE FID_PROJECTS = ?");
    $stmt->execute([$p_id]);
    $total_hours = 0;
    $rows = $stmt->fetchAll();
    foreach($rows as $row) {
        $total_hours += (strtotime($row['time_end']) - strtotime($row['time_start'])) / 3600;
    }
    echo "<h2>Загальний час роботи над проєктом: " . round($total_hours, 2) . " годин(и)</h2>";
    $res = null;
} else {
    $chief_id = $_GET['chief_id'] ?? '';
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM worker WHERE FID_DEPARTMENT = ?");
    $stmt->execute([$chief_id]);
    echo "<h2>Кількість співробітників у відділі керівника: " . $stmt->fetch()['count'] . "</h2>";
    $res = null;
}

if ($res) {
    echo "<table border='1' cellpadding='8' cellspacing='0' style='background:#fff; border-collapse:collapse;'><tr>";
    foreach(array_keys($res[0]) as $key) echo "<th style='background:#f0f0f0;'>$key</th>";
    echo "</tr>";
    foreach($res as $row) {
        echo "<tr>";
        foreach($row as $val) echo "<td>" . htmlspecialchars((string)$val) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
echo "<br><a href='index.php'>Повернутися назад</a></body>";