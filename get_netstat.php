<?php
include 'db.php';
$type = $_GET['query'] ?? '1';
echo "<body style='font-family:sans-serif; margin:30px; background:#f8f9fa;'>";

if ($type == '1') {
    $client = $_GET['client_id'] ?? '';
    $stmt = $db->prepare("SELECT start, stop, in_traffic, out_traffic FROM seanse WHERE fid_client = ?");
    $stmt->execute([$client]);
    echo "<h2>Сеанси роботи обраного клієнта</h2>";
    $res = $stmt->fetchAll();
} elseif ($type == '2') {
    $start = $_GET['time_start'] ?? '00:00:00';
    $end = $_GET['time_end'] ?? '23:59:59';
    $stmt = $db->prepare("SELECT c.name, s.start, s.stop, s.in_traffic FROM seanse s JOIN client c ON s.fid_client = c.id_client WHERE s.start BETWEEN ? AND ?");
    $stmt->execute([$start, $end]);
    echo "<h2>Сеанси роботи у проміжок $start - $end</h2>";
    $res = $stmt->fetchAll();
} else {
    $stmt = $db->query("SELECT name, login, ip, balance FROM client WHERE balance < 0");
    echo "<h2>Список клієнтів з від'ємним балансом рахунку</h2>";
    $res = $stmt->fetchAll();
}

if (!$res) {
    echo "<p>Записи відсутні.</p>";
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