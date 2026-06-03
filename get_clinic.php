<?php
include 'db.php';
$type = $_GET['query'] ?? '1';
echo "<body style='font-family:sans-serif; margin:30px; background:#f8f9fa;'>";

if ($type == '1') {
    $nurse_id = $_GET['nurse'] ?? '';
    $stmt = $db->prepare("SELECT w.name AS ward_name FROM ward w JOIN nurse_ward nw ON w.id_ward = nw.fid_ward WHERE nw.fid_nurse = ?");
    $stmt->execute([$nurse_id]);
    echo "<h2>Перелік палат обраної медсестри</h2>";
    $res = $stmt->fetchAll();
} elseif ($type == '2') {
    $dept = $_GET['department'] ?? '';
    $stmt = $db->prepare("SELECT name, date, shift FROM nurse WHERE department = ?");
    $stmt->execute([$dept]);
    echo "<h2>Медсестри відділення №$dept</h2>";
    $res = $stmt->fetchAll();
} else {
    $shift = $_GET['shift'] ?? 'First';
    $stmt = $db->prepare("SELECT n.name AS nurse_name, n.department, w.name as ward_name FROM nurse n 
                          JOIN nurse_ward nw ON n.id_nurse = nw.fid_nurse 
                          JOIN ward w ON nw.fid_ward = w.id_ward WHERE n.shift = ?");
    $stmt->execute([$shift]);
    echo "<h2>Чергування у зміну: $shift</h2>";
    $res = $stmt->fetchAll();
}

if (!$res) {
    echo "<p>Дані відсутні.</p>";
} else {
    echo "<table border='1' cellpadding='8' cellspacing='0' style='background:#fff; border-collapse:collapse;'><tr>";
    foreach(array_keys($res[0]) as $key) echo "<th style='background:#f0f0f0;'>" . htmlspecialchars($key) . "</th>";
    echo "</tr>";
    foreach($res as $row) {
        echo "<tr>";
        foreach($row as $val) echo "<td>" . htmlspecialchars((string)$val) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
echo "<br><a href='index.php'>Повернутися назад</a></body>";