<?php
$db_file = __DIR__ . '/database.sqlite';

if (file_exists($db_file)) {
    unlink($db_file);
}

try {
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("
        CREATE TABLE `groups` (
          `ID_Groups` INTEGER PRIMARY KEY,
          `title` TEXT NOT NULL
        );

        CREATE TABLE `lesson` (
          `ID_Lesson` INTEGER PRIMARY KEY,
          `week_day` TEXT NOT NULL,
          `lesson_number` INTEGER NOT NULL,
          `auditorium` TEXT NOT NULL,
          `disciple` TEXT NOT NULL,
          `type` TEXT CHECK(`type` IN ('Lecture','Practical','Laboratory')) NOT NULL
        );

        CREATE TABLE `lesson_groups` (
          `FID_Lesson2` INTEGER NOT NULL,
          `FID_Groups` INTEGER NOT NULL
        );

        CREATE TABLE `lesson_teacher` (
          `FID_Teacher` INTEGER NOT NULL,
          `FID_Lesson1` INTEGER NOT NULL
        );

        CREATE TABLE `teacher` (
          `ID_Teacher` INTEGER PRIMARY KEY,
          `name` TEXT NOT NULL
        );
    ");

    $inserts = [
        "INSERT INTO `groups` (`ID_Groups`, `title`) VALUES (1, 'KI-12-1'), (2, 'KI-12-2'), (3, 'KI-12-3'), (4, 'KI-12-4'), (5, 'KI-12-5');",
        
        "INSERT INTO `lesson` (`ID_Lesson`, `week_day`, `lesson_number`, `auditorium`, `disciple`, `type`) VALUES 
        (1, 'Monday', 3, '104i', 'Computer Networks', 'Lecture'),
        (2, 'Monday', 4, '106i', 'Creation of Images and Sound', 'Lecture'),
        (3, 'Monday', 5, '229', 'Internet Technologies', 'Laboratory'),
        (4, 'Monday', 6, '229', 'Internet Technologies', 'Laboratory'),
        (5, 'Saturday', 1, '10012', 'MathIGS', 'Practical');",
        
        "INSERT INTO `lesson_groups` (`FID_Lesson2`, `FID_Groups`) VALUES (1, 1), (1, 2), (1, 3), (1, 5), (2, 3), (2, 2), (3, 3), (4, 3), (1, 4), (4, 1);",
        
        "INSERT INTO `lesson_teacher` (`FID_Teacher`, `FID_Lesson1`) VALUES (1, 1), (2, 2), (3, 3), (3, 4), (1, 4);",
        
        "INSERT INTO `teacher` (`ID_Teacher`, `name`) VALUES (1, 'Kovalenko A.A.'), (2, 'Yankovskiy O.A.'), (3, 'Ivaschenko G.S.');"
    ];

    foreach ($inserts as $query) {
        $pdo->exec($query);
    }

    header("Location: index.php");
    exit();

} catch (\Exception $e) {
    echo "<h2>Помилка створення бази даних SQLite:</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit();
}
?>