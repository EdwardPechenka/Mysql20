<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

$databases = [
    'lb_pdo_library.sqlite' => "
        CREATE TABLE IF NOT EXISTS `author` (
          `Id` INTEGER PRIMARY KEY AUTOINCREMENT,
          `NAME` TEXT
        );
        CREATE TABLE IF NOT EXISTS `resourse` (
          `Id` INTEGER PRIMARY KEY AUTOINCREMENT,
          `IMG` BLOB
        );
        CREATE TABLE IF NOT EXISTS `literature` (
          `Id` INTEGER PRIMARY KEY AUTOINCREMENT,
          `NAME` TEXT,
          `DAT` TEXT,
          `YEAR` INTEGER,
          `PUBLISHER` TEXT,
          `QUANTITY` INTEGER,
          `ISBN` TEXT,
          `NUMBER` INTEGER,
          `LITERATE` TEXT,
          `FID_RES` INTEGER
        );
        CREATE TABLE IF NOT EXISTS `book_authrs` (
          `FID_BOOK` INTEGER,
          `FID_AUTH` INTEGER
        );
    ",
    'database.sqlite' => "
        CREATE TABLE IF NOT EXISTS `groups` (
          `ID_Groups` INTEGER PRIMARY KEY,
          `title` TEXT
        );
        CREATE TABLE IF NOT EXISTS `lesson` (
          `ID_Lesson` INTEGER PRIMARY KEY,
          `week_day` TEXT,
          `lesson_number` INTEGER,
          `auditorium` TEXT,
          `disciple` TEXT,
          `type` TEXT
        );
        CREATE TABLE IF NOT EXISTS `lesson_groups` (
          `FID_Lesson2` INTEGER,
          `FID_Groups` INTEGER
        );
        CREATE TABLE IF NOT EXISTS `lesson_teacher` (
          `FID_Teacher` INTEGER,
          `FID_Lesson1` INTEGER
        );
        CREATE TABLE IF NOT EXISTS `teacher` (
          `ID_Teacher` INTEGER PRIMARY KEY,
          `name` TEXT
        );
    ",
    'lb_pdo_workers.sqlite' => "
        CREATE TABLE IF NOT EXISTS `department` (
          `ID_DEPARTMENT` INTEGER PRIMARY KEY,
          `chief` TEXT
        );
        CREATE TABLE IF NOT EXISTS `project` (
          `ID_PROJECTS` INTEGER PRIMARY KEY,
          `name` TEXT,
          `manager` TEXT
        );
        CREATE TABLE IF NOT EXISTS `worker` (
          `ID_WORKER` INTEGER PRIMARY KEY AUTOINCREMENT,
          `FID_DEPARTMENT` INTEGER
        );
        CREATE TABLE IF NOT EXISTS `work` (
          `FID_WORKER` INTEGER,
          `FID_PROJECTS` INTEGER,
          `date` TEXT PRIMARY KEY,
          `time_start` TEXT,
          `time_end` TEXT,
          `description` TEXT
        );
    ",
    'iteh2lb1var4.sqlite' => "
        CREATE TABLE IF NOT EXISTS `nurse` (
          `id_nurse` INTEGER PRIMARY KEY,
          `name` TEXT,
          `date` TEXT,
          `department` INTEGER,
          `shift` TEXT
        );
        CREATE TABLE IF NOT EXISTS `ward` (
          `id_ward` INTEGER PRIMARY KEY,
          `name` TEXT
        );
        CREATE TABLE IF NOT EXISTS `nurse_ward` (
          `fid_nurse` INTEGER,
          `fid_ward` INTEGER
        );
    ",
    'lb_pdo_films.sqlite' => "
        CREATE TABLE IF NOT EXISTS `actor` (
          `ID_Actor` INTEGER PRIMARY KEY AUTOINCREMENT,
          `name` TEXT
        );
        CREATE TABLE IF NOT EXISTS `genre` (
          `ID_Genre` INTEGER PRIMARY KEY AUTOINCREMENT,
          `title` TEXT
        );
        CREATE TABLE IF NOT EXISTS `quality` (
          `ID_QUALITY` TEXT PRIMARY KEY,
          `resolution` TEXT
        );
        CREATE TABLE IF NOT EXISTS `film` (
          `ID_FILM` INTEGER PRIMARY KEY AUTOINCREMENT,
          `name` TEXT,
          `date` TEXT,
          `country` TEXT,
          `FID_Quality` TEXT,
          `director` TEXT
        );
        CREATE TABLE IF NOT EXISTS `film_actor` (
          `FID_Film` INTEGER,
          `FID_Actor` INTEGER
        );
        CREATE TABLE IF NOT EXISTS `film_genre` (
          `FID_Film` INTEGER,
          `FID_Genre` INTEGER
        );
    ",
    'lb_pdo_goods.sqlite' => "
        CREATE TABLE IF NOT EXISTS `category` (
          `ID_Category` INTEGER PRIMARY KEY,
          `c_name` TEXT
        );
        CREATE TABLE IF NOT EXISTS `vendor` (
          `ID_Vendor` INTEGER PRIMARY KEY,
          `v_name` TEXT
        );
        CREATE TABLE IF NOT EXISTS `items` (
          `ID_Items` INTEGER PRIMARY KEY,
          `name` TEXT,
          `price` INTEGER,
          `quantity` INTEGER,
          `quality` INTEGER,
          `FID_Vendor` INTEGER,
          `FID_Category` INTEGER
        );
    ",
    'lb_pdo_rent.sqlite' => "
        CREATE TABLE IF NOT EXISTS `cars` (
          `ID_Cars` INTEGER PRIMARY KEY,
          `Name` TEXT,
          `Release_date` INTEGER,
          `Race` INTEGER,
          `State(new,old)` TEXT,
          `FID_Vendors` INTEGER,
          `Price` REAL
        );
        CREATE TABLE IF NOT EXISTS `rent` (
          `FID_Car` INTEGER,
          `Date_start` TEXT,
          `Time_start` TEXT,
          `Date_end` TEXT,
          `Time_end` TEXT,
          `Cost` REAL
        );
        CREATE TABLE IF NOT EXISTS `vendors` (
          `ID_Vendors` INTEGER PRIMARY KEY,
          `Name` TEXT
        );
    ",
    'lb_pdo_netstat.sqlite' => "
        CREATE TABLE IF NOT EXISTS `client` (
          `id_client` INTEGER PRIMARY KEY,
          `name` TEXT,
          `login` TEXT,
          `password` TEXT,
          `ip` TEXT,
          `balance` INTEGER
        );
        CREATE TABLE IF NOT EXISTS `seanse` (
          `id_seanse` INTEGER PRIMARY KEY,
          `start` TEXT,
          `stop` TEXT,
          `in_traffic` INTEGER,
          `out_traffic` INTEGER,
          `fid_client` INTEGER
        );
    "
];

$dump_files = [
    'lb_pdo_library.sqlite' => 'lb_pdo_library.sql',
    'database.sqlite'       => 'lb_pdo_lessons.sql',
    'lb_pdo_workers.sqlite' => 'lb_pdo_workers.sql',
    'iteh2lb1var4.sqlite'   => 'iteh2lb1var4.sql',
    'lb_pdo_films.sqlite'   => 'lb_pdo_films.sql',
    'lb_pdo_goods.sqlite'   => 'lb_pdo_goods.sql',
    'lb_pdo_rent.sqlite'    => 'lb_pdo_rent.sql',
    'lb_pdo_netstat.sqlite' => 'lb_pdo_netstat.sql'
];

echo "<body style='font-family:sans-serif; padding:20px; background:#f8f9fa;'>";
echo "<h1>Перебудова та повне заповнення баз даних...</h1><hr>";

foreach ($databases as $db_name => $schema_sql) {
    $db_file = __DIR__ . '/' . $db_name;
    $dump_path = __DIR__ . '/' . $dump_files[$db_name];

    if (file_exists($db_file)) {
        unlink($db_file);
    }

    try {
        $pdo = new PDO("sqlite:$db_file");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec($schema_sql);

        $sql_content = file_get_contents($dump_path);

        // Повне видалення коментарів MySQL
        $sql_content = preg_replace('!/\*.*?\*/!s', '', $sql_content);
        $sql_content = preg_replace('/^--.*$/m', '', $sql_content);
        $sql_content = preg_replace('/^#.*$/m', '', $sql_content);

        // Заміна гігантських HEX для обкладинки ресурсу в бібліотеці
        $sql_content = preg_replace('/0x([0-9a-fA-F]{10,})/i', "X'$1'", $sql_content);

        // Фікс для сумісності інсертів Варіанта 5 з оригінальним дампом (прибираємо наслідки минулих замін)
        if ($db_name === 'lb_pdo_goods.sqlite') {
            $sql_content = str_replace(['`vendors`', '`ID_Vendors`'], ['`vendor`', '`ID_Vendor`'], $sql_content);
        }

        preg_match_all('/insert into\s+[^;]+;/is', $sql_content, $matches);

        $insert_count = 0;
        if (!empty($matches[0])) {
            foreach ($matches[0] as $query) {
                $clean_query = trim($query);
                if ($clean_query !== '') {
                    $pdo->exec($clean_query);
                    $insert_count++;
                }
            }
        }
        echo "<p style='color:green;'>База <b>$db_name</b> успішно заповнена! (Виконано запитів: $insert_count)</p>";
    } catch (\Exception $e) {
        echo "<p style='color:red;'>Помилка бази $db_name: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}

echo "<hr><h2>Усі 8 баз даних успішно укомплектовані!</h2>";
echo "<p><a href='index.php' style='font-weight:bold; color:#0056b3; text-decoration:none;'>← Перейти на головну панель</a></p>";
echo "</body>";
?>