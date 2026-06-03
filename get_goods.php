<?php
include 'db.php';
$type = $_GET['query'] ?? '1';
echo "<body style='font-family:sans-serif; margin:30px; background:#f8f9fa;'>";

if ($type == '1') {
    $vendor = $_GET['vendor'] ?? '';
    $stmt = $db->prepare("SELECT name, price, quantity FROM items WHERE FID_Vendor = ?");
    $stmt->execute([$vendor]);
    echo "<h2>Товари виробника</h2>";
    $res = $stmt->fetchAll();
} elseif ($type == '2') {
    $cat = $_GET['category'] ?? '';
    $stmt = $db->prepare("SELECT name, price, quantity FROM items WHERE FID_Category = ?");
    $stmt->execute([$cat]);
    echo "<h2>Товари обраної категорії</h2>";
    $res = $stmt->fetchAll();
} else {
    $min = $_GET['price_min'] ?? 0;
    $max = $_GET['price_max'] ?? 99999;
    $stmt = $db->prepare("SELECT name, price, quantity FROM items WHERE price BETWEEN ? AND ?");
    $stmt->execute([$min, $max]);
    echo "<h2>Товари в діапазоні цін від $min до $max</h2>";
    $res = $stmt->fetchAll();
}

if (!$res) {
    echo "<p>Товари відсутні.</p>";
} else {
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