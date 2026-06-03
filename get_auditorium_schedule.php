<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
include 'db.php';

$auditorium = $_GET['auditorium'] ?? '';

$sql = "SELECT l.week_day, l.lesson_number, l.disciple, t.name AS teacher_name, g.title AS group_title, l.type
        FROM lesson l
        JOIN lesson_groups lg ON l.ID_Lesson = lg.FID_Lesson2
        JOIN \"groups\" g ON lg.FID_Groups = g.ID_Groups
        JOIN lesson_teacher lt ON l.ID_Lesson = lt.FID_Lesson1
        JOIN teacher t ON lt.FID_Teacher = t.ID_Teacher
        WHERE l.auditorium = :auditorium";

$stmt = $pdo->prepare($sql);
$stmt->execute(['auditorium' => $auditorium]);
$res = $stmt->fetchAll();

echo "<h2>Розклад для аудиторії: " . htmlspecialchars($auditorium) . "</h2>";

if (!$res) {
    echo "<p>Занять немає.</p>";
} else {
    echo "<table border='1' cellpadding='5' cellspacing='0'>
            <tr>
                <th>День тижня</th>
                <th>Пара</th>
                <th>Дисципліна</th>
                <th>Викладач</th>
                <th>Група</th>
                <th>Тип заняття</th>
            </tr>";

    foreach ($res as $row) {
        echo "<tr>
                <td>" . htmlspecialchars($row['week_day']) . "</td>
                <td>" . htmlspecialchars((string)$row['lesson_number']) . "</td>
                <td>" . htmlspecialchars($row['disciple']) . "</td>
                <td>" . htmlspecialchars($row['teacher_name']) . "</td>
                <td>" . htmlspecialchars($row['group_title']) . "</td>
                <td>" . htmlspecialchars($row['type']) . "</td>
              </tr>";
    }
    echo "</table>";
}
echo "<br><a href='index.php'>Повернутися назад</a>";
?>