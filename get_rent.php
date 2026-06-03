<?php
include 'db.php';
$type = $_GET['query'] ?? '1';
echo "<body style='font-family:sans-serif; margin:30px; background:#f8f9fa;'>";

if ($type == '1') {
    $date = $_GET['income_date'] ?? '';
    $stmt = $db->prepare("SELECT SUM(Cost) as income FROM rent WHERE Date_start <= ?");
    $stmt->execute([$date]);
    $row = $stmt->fetch();
    echo "<h2>Отриманий дохід з прокату на дату $date: " . ($row['income'] ?? 0) . " USD</h2>";
    $res = null;
} elseif ($type == '2') {
    $v_id = $_GET['car_vendor'] ?? '';
    $stmt = $db->prepare("SELECT Name, Release_date, Race, Price FROM cars WHERE FID_Vendors = ?");
    $stmt->execute([$v_id]);
    echo "<h2>Автомобілі обраного виробника</h2>";
    $res = $stmt->fetchAll();
} else {
    $date = $_GET['free_date'] ?? '';
    $stmt = $db->prepare("SELECT Name, Price FROM cars WHERE ID_Cars NOT IN (SELECT FID_Car FROM rent WHERE ? BETWEEN Date_start AND Date_end)");
    $stmt->execute([$date]);
    echo "<h2>Вільні автомобілі на дату $date</h2>";
    $res = $stmt->fetchAll();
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
} elseif ($type != '1') {
    echo "<p>Нічого не знадено.</p>";
}
echo "<br><a href='index.php'>Повернутися назад</a></body>";