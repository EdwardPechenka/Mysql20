<?php
include 'db.php';
$type = $_GET['query'] ?? '1';
echo "<body style='font-family:sans-serif; margin:30px; background:#f8f9fa;'>";

if ($type == '1') {
    $publisher = $_GET['publisher'] ?? '';
    $stmt = $db->prepare("SELECT NAME, DAT, YEAR, ISBN, NUMBER FROM literature WHERE PUBLISHER = ?");
    $stmt->execute([$publisher]);
    echo "<h2>Книги видавництва: " . htmlspecialchars($publisher) . "</h2>";
    $res = $stmt->fetchAll();
} elseif ($type == '2') {
    $start = $_GET['year_start'] ?? '1950';
    $end = $_GET['year_end'] ?? '2026';
    $stmt = $db->prepare("SELECT NAME, DAT, YEAR, PUBLISHER FROM literature WHERE YEAR BETWEEN ? AND ?");
    $stmt->execute([$start, $end]);
    echo "<h2>Публікації за період з $start по $end роки</h2>";
    $res = $stmt->fetchAll();
} else {
    $author_id = $_GET['author'] ?? '';
    $stmt = $db->prepare("SELECT l.NAME, l.DAT, l.YEAR, l.PUBLISHER FROM literature l 
                          JOIN book_authrs ba ON l.Id = ba.FID_BOOK WHERE ba.FID_AUTH = ?");
    $stmt->execute([$author_id]);
    
    $auth_stmt = $db->prepare("SELECT NAME FROM author WHERE Id = ?");
    $auth_stmt->execute([$author_id]);
    $author_name = $auth_stmt->fetch()['NAME'] ?? 'Невідомий';
    echo "<h2>Книги автора: " . htmlspecialchars($author_name) . "</h2>";
    $res = $stmt->fetchAll();
}

if (!$res) {
    echo "<p>Нічого не знайдено.</p>";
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