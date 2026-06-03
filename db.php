<?php
$opt = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Автоматически определяем имя текущего вызываемого скрипта
$current_script = basename($_SERVER['SCRIPT_NAME']);

// Карта соответствия скриптов-обработчиков и их баз данных SQLite
$db_map = [
    'get_library.php'             => 'lb_pdo_library.sqlite',
    'get_group_schedule.php'      => 'database.sqlite',
    'get_teacher_schedule.php'    => 'database.sqlite',
    'get_auditorium_schedule.php' => 'database.sqlite',
    'get_workers.php'             => 'lb_pdo_workers.sqlite',
    'get_clinic.php'              => 'iteh2lb1var4.sqlite',
    'get_films.php'               => 'lb_pdo_films.sqlite',
    'get_goods.php'               => 'lb_pdo_goods.sqlite',
    'get_rent.php'                => 'lb_pdo_rent.sqlite',
    'get_netstat.php'             => 'lb_pdo_netstat.sqlite',
];

// Если скрипт есть в карте, берем его базу, иначе по умолчанию берем расписание
$db_file = isset($db_map[$current_script]) ? $db_map[$current_script] : 'database.sqlite';
$db_path = __DIR__ . '/' . $db_file;

try {
    // Инициализируем PDO подключение
    $pdo = new PDO("sqlite:$db_path", null, null, $opt);
    
    // Дублируем в переменную $db, так как в некоторых файлах используется $db, а в некоторых $pdo
    $db = $pdo; 
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>