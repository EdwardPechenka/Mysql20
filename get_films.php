<?php
include 'db.php';
$type = $_GET['query'] ?? '1';
echo "<body style='font-family:sans-serif; margin:30px; background:#f8f9fa;'>";

if ($type == '1') {
    $genre = $_GET['genre'] ?? '';
    $stmt = $db->prepare("SELECT f.name, f.date, f.director, f.country FROM film f 
                          JOIN film_genre fg ON f.ID_FILM = fg.FID_Film WHERE fg.FID_Genre = ?");
    $stmt->execute([$genre]);
    echo "<h2>Фільми обраного жанру</h2>";
    $res = $stmt->fetchAll();
} elseif ($type == '2') {
    $actor = $_GET['actor'] ?? '';
    $stmt = $db->prepare("SELECT f.name, f.date, f.country, f.director FROM film f 
                          JOIN film_actor fa ON f.ID_FILM = fa.FID_Film WHERE fa.FID_Actor = ?");
    $stmt->execute([$actor]);
    echo "<h2>Фільми з обраним актором</h2>";
    $res = $stmt->fetchAll();
} else {
    $start = $_GET['film_start'] ?? '2000-01-01';
    $end = $_GET['film_end'] ?? '2025-12-31';
    $stmt = $db->prepare("SELECT name, date, director, country FROM film WHERE date BETWEEN ? AND ?");
    $stmt->execute([$start, $end]);
    echo "<h2>Фільми за інтервал $start - $end рр.</h2>";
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