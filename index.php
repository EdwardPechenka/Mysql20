<?php 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Если хотя бы одной базы нет, сначала запускаем миграцию
if (!file_exists(__DIR__ . '/database.sqlite') || !file_exists(__DIR__ . '/iteh2lb1var4.sqlite')) {
    include 'migrate_all.php';
    exit();
}

// Подключаем все СУБД для выпадающих списков
try {
    $db0 = new PDO("sqlite:" . __DIR__ . "/lb_pdo_library.sqlite", null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $db1 = new PDO("sqlite:" . __DIR__ . "/database.sqlite", null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $db2 = new PDO("sqlite:" . __DIR__ . "/lb_pdo_workers.sqlite", null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $db3 = new PDO("sqlite:" . __DIR__ . "/iteh2lb1var4.sqlite", null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $db4 = new PDO("sqlite:" . __DIR__ . "/lb_pdo_films.sqlite", null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $db5 = new PDO("sqlite:" . __DIR__ . "/lb_pdo_goods.sqlite", null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $db6 = new PDO("sqlite:" . __DIR__ . "/lb_pdo_rent.sqlite", null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $db7 = new PDO("sqlite:" . __DIR__ . "/lb_pdo_netstat.sqlite", null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (\PDOException $e) {
    die("Помилка підключення до баз: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Панель керування лабораторними роботами (PDO SQLite3)</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; margin: 40px; background-color: #f8f9fa; color: #333; line-height: 1.5; }
        h1 { color: #111; border-bottom: 2px solid #ccc; padding-bottom: 12px; font-size: 1.8rem; }
        .grid-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(450px, 1fr)); gap: 25px; margin-top: 30px; }
        fieldset { border: 1px solid #b4b4b4; border-radius: 6px; padding: 15px 20px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.04); }
        legend { font-weight: bold; padding: 0 8px; color: #0056b3; font-size: 1.05rem; }
        .form-group { margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        label { font-size: 0.9rem; font-weight: 500; color: #555; flex: 1; }
        select, input[type="text"], input[type="number"], input[type="date"] { padding: 5px 8px; border: 1px solid #ccc; border-radius: 4px; width: 180px; font-size: 0.9rem; box-sizing: border-box; }
        button { padding: 6px 12px; cursor: pointer; background: #f0f0f0; border: 1px solid #aaa; border-radius: 4px; font-size: 0.85rem; font-weight: 500; transition: all 0.2s; }
        button:hover { background: #e2e2e2; border-color: #777; }
    </style>
</head>
<body>

    <h1>Глобальна панель вибору варіантів баз даних (SQLite)</h1>
    
    <div class="grid-container">

        <!-- Варіант 0. Бібліотека -->
        <fieldset>
            <legend>Варіант 0. Інформаційні ресурси бібліотеки</legend>
            
            <form action="get_library.php" method="GET">
                <div class="form-group">
                    <label for="publisher">Книги видавництва:</label>
                    <select name="publisher" id="publisher">
                        <?php
                        $stmt = $db0->query('SELECT DISTINCT PUBLISHER FROM literature WHERE PUBLISHER IS NOT NULL AND PUBLISHER != ""');
                        while ($row = $stmt->fetch()) {
                            echo "<option value=\"{$row['PUBLISHER']}\">{$row['PUBLISHER']}</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" name="query" value="1">Пошук</button>
                </div>
            </form>

            <form action="get_library.php" method="GET">
                <div class="form-group">
                    <label>Публікації за період (рік):</label>
                    <div style="display:flex; gap:5px;">
                        <input type="number" name="year_start" placeholder="З" style="width:87px;" value="1950">
                        <input type="number" name="year_end" placeholder="По" style="width:87px;" value="2026">
                    </div>
                    <button type="submit" name="query" value="2">Пошук</button>
                </div>
            </form>

            <form action="get_library.php" method="GET">
                <div class="form-group">
                    <label for="author">Книги автора:</label>
                    <select name="author" id="author">
                        <?php
                        $stmt = $db0->query('SELECT Id, NAME FROM author');
                        while ($row = $stmt->fetch()) {
                            echo "<option value=\"{$row['Id']}\">{$row['NAME']}</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" name="query" value="3">Пошук</button>
                </div>
            </form>
        </fieldset>

        <!-- Варіант 1. Розклад занять -->
        <fieldset>
            <legend>Варіант 1. Розклад занять</legend>
            <form action="get_group_schedule.php" method="GET">
                <div class="form-group">
                    <label for="group">Розклад для групи:</label>
                    <select name="group" id="group">
                        <?php
                        $stmt = $db1->query('SELECT title FROM "groups"');
                        while ($row = $stmt->fetch()) { 
                            echo "<option value=\"{$row['title']}\">{$row['title']}</option>";
                        }
                        ?>
                    </select>
                    <button type="submit">Пошук</button>
                </div>
            </form>

            <form action="get_teacher_schedule.php" method="GET">
                <div class="form-group">
                    <label for="teacher">Розклад викладача:</label>
                    <select name="teacher" id="teacher">
                        <?php
                        $stmt = $db1->query('SELECT ID_Teacher, name FROM teacher');
                        while ($row = $stmt->fetch()) { 
                            echo "<option value=\"{$row['ID_Teacher']}\">{$row['name']}</option>";
                        }
                        ?>
                    </select>
                    <button type="submit">Пошук</button>
                </div>
            </form>

            <form action="get_auditorium_schedule.php" method="GET">
                <div class="form-group">
                    <label for="auditorium">Розклад аудиторії:</label>
                    <select name="auditorium" id="auditorium">
                        <?php
                        $stmt = $db1->query('SELECT DISTINCT auditorium FROM lesson ORDER BY auditorium');
                        while ($row = $stmt->fetch()) { 
                            echo "<option value=\"{$row['auditorium']}\">{$row['auditorium']}</option>";
                        }
                        ?>
                    </select>
                    <button type="submit">Пошук</button>
                </div>
            </form>
        </fieldset>

        <!-- Варіант 2. Робота співробітников -->
        <fieldset>
            <legend>Варіант 2. Робота співробітників</legend>
            <form action="get_workers.php" method="GET">
                <div class="form-group">
                    <label>Виконані завдання за проєктом:</label>
                    <select name="project_id">
                        <?php
                        $stmt = $db2->query('SELECT ID_PROJECTS, name FROM project');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['ID_PROJECTS']}\">{$row['name']}</option>"; }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Оберіть дату:</label>
                    <input type="date" name="task_date" value="2019-04-15">
                    <button type="submit" name="query" value="1">Пошук</button>
                </div>
            </form>
            <hr style="border: 0; border-top: 1px dashed #ccc; margin: 10px 0;">
            <form action="get_workers.php" method="GET">
                <div class="form-group">
                    <label>Загальний час роботи над:</label>
                    <select name="time_project_id">
                        <?php
                        $stmt = $db2->query('SELECT ID_PROJECTS, name FROM project');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['ID_PROJECTS']}\">{$row['name']}</option>"; }
                        ?>
                    </select>
                    <button type="submit" name="query" value="2">Рахувати</button>
                </div>
            </form>
            <form action="get_workers.php" method="GET">
                <div class="form-group">
                    <label>Кількість підлеглих керівника:</label>
                    <select name="chief_id">
                        <?php
                        $stmt = $db2->query('SELECT ID_DEPARTMENT, chief FROM department');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['ID_DEPARTMENT']}\">{$row['chief']}</option>"; }
                        ?>
                    </select>
                    <button type="submit" name="query" value="3">Рахувати</button>
                </div>
            </form>
        </fieldset>

        <!-- Варіант 3. Зміна чергувань -->
        <fieldset>
            <legend>Варіант 3. Зміна чергувань медсестер</legend>
            <form action="get_clinic.php" method="GET">
                <div class="form-group">
                    <label>Палати медсестри:</label>
                    <select name="nurse">
                        <?php
                        $stmt = $db3->query('SELECT id_nurse, name FROM nurse');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['id_nurse']}\">{$row['name']}</option>"; }
                        ?>
                    </select>
                    <button type="submit" name="query" value="1">Пошук</button>
                </div>
            </form>
            <form action="get_clinic.php" method="GET">
                <div class="form-group">
                    <label>Медсестри відділення:</label>
                    <select name="department">
                        <?php
                        $stmt = $db3->query('SELECT DISTINCT department FROM nurse ORDER BY department');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['department']}\">Відділення №{$row['department']}</option>"; }
                        ?>
                    </select>
                    <button type="submit" name="query" value="2">Пошук</button>
                </div>
            </form>
            <form action="get_clinic.php" method="GET">
                <div class="form-group">
                    <label>Чергування у зміну:</label>
                    <select name="shift">
                        <option value="First">First</option>
                        <option value="Second">Second</option>
                        <option value="Third">Third</option>
                    </select>
                    <button type="submit" name="query" value="3">Пошук</button>
                </div>
            </form>
        </fieldset>

        <!-- Варіант 4. Фільмотека -->
        <fieldset>
            <legend>Варіант 4. Фільмотека</legend>
            <form action="get_films.php" method="GET">
                <div class="form-group">
                    <label>Фільми жанру:</label>
                    <select name="genre">
                        <?php
                        $stmt = $db4->query('SELECT ID_Genre, title FROM genre');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['ID_Genre']}\">{$row['title']}</option>"; }
                        ?>
                    </select>
                    <button type="submit" name="query" value="1">Пошук</button>
                </div>
            </form>
            <form action="get_films.php" method="GET">
                <div class="form-group">
                    <label>Фільми з актором:</label>
                    <select name="actor">
                        <?php
                        $stmt = $db4->query('SELECT ID_Actor, name FROM actor');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['ID_Actor']}\">{$row['name']}</option>"; }
                        ?>
                    </select>
                    <button type="submit" name="query" value="2">Пошук</button>
                </div>
            </form>
            <form action="get_films.php" method="GET">
                <div class="form-group">
                    <label>Часовий інтервал релізу:</label>
                    <div style="display:flex; gap:5px;">
                        <input type="text" name="film_start" value="2000-01-01" style="width:87px;">
                        <input type="text" name="film_end" value="2025-12-31" style="width:87px;">
                    </div>
                    <button type="submit" name="query" value="3">Пошук</button>
                </div>
            </form>
        </fieldset>

        <!-- Варіант 5. Товари в магазині -->
        <fieldset>
            <legend>Варіант 5. Товари в інтернет-магазині</legend>
            <form action="get_goods.php" method="GET">
                <div class="form-group">
                    <label>Товари виробника:</label>
                    <select name="vendor">
                        <?php
                        $stmt = $db5->query('SELECT ID_Vendor, v_name FROM vendor');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['ID_Vendor']}\">{$row['v_name']}</option>"; }
                        ?>
                    </select>
                    <button type="submit" name="query" value="1">Пошук</button>
                </div>
            </form>
            <form action="get_goods.php" method="GET">
                <div class="form-group">
                    <label>Товари категорії:</label>
                    <select name="category">
                        <?php
                        $stmt = $db5->query('SELECT ID_Category, c_name FROM category');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['ID_Category']}\">{$row['c_name']}</option>"; }
                        ?>
                    </select>
                    <button type="submit" name="query" value="2">Пошук</button>
                </div>
            </form>
            <form action="get_goods.php" method="GET">
                <div class="form-group">
                    <label>Ціновий діапазон:</label>
                    <div style="display:flex; gap:5px;">
                        <input type="number" name="price_min" value="1000" style="width:87px;">
                        <input type="number" name="price_max" value="2500" style="width:87px;">
                    </div>
                    <button type="submit" name="query" value="3">Пошук</button>
                </div>
            </form>
        </fieldset>

        <!-- Варіант 6. Прокат машин -->
        <fieldset>
            <legend>Варіант 6. Пункт прокату машин</legend>
            <form action="get_rent.php" method="GET">
                <div class="form-group">
                    <label>Дохід станом на дату:</label>
                    <input type="date" name="income_date" value="2014-12-31">
                    <button type="submit" name="query" value="1">Рахувати</button>
                </div>
            </form>
            <form action="get_rent.php" method="GET">
                <div class="form-group">
                    <label>Автомобілі виробника:</label>
                    <select name="car_vendor">
                        <?php
                        $stmt = $db6->query('SELECT ID_Vendors, Name FROM vendors');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['ID_Vendors']}\">{$row['Name']}</option>"; }
                        ?>
                    </select>
                    <button type="submit" name="query" value="2">Пошук</button>
                </div>
            </form>
            <form action="get_rent.php" method="GET">
                <div class="form-group">
                    <label>Вільні автомобілі на дату:</label>
                    <input type="date" name="free_date" value="2014-09-15">
                    <button type="submit" name="query" value="3">Пошук</button>
                </div>
            </form>
        </fieldset>

        <!-- Варіант 7. Мережевий трафік -->
        <fieldset>
            <legend>Варіант 7. Мережевий трафік провайдера</legend>
            <form action="get_netstat.php" method="GET">
                <div class="form-group">
                    <label>Сеанси клієнта:</label>
                    <select name="client_id">
                        <?php
                        $stmt = $db7->query('SELECT id_client, name FROM client');
                        while ($row = $stmt->fetch()) { echo "<option value=\"{$row['id_client']}\">{$row['name']}</option>"; }
                        ?>
                    </select>
                    <button type="submit" name="query" value="1">Пошук</button>
                </div>
            </form>
            <form action="get_netstat.php" method="GET">
                <div class="form-group">
                    <label>Трафік за проміжок часу:</label>
                    <div style="display:flex; gap:5px;">
                        <input type="text" name="time_start" value="00:22:26" style="width:87px;">
                        <input type="text" name="time_end" value="15:06:00" style="width:87px;">
                    </div>
                    <button type="submit" name="query" value="2">Пошук</button>
                </div>
            </form>
            <form action="get_netstat.php" method="GET">
                <div class="form-group">
                    <label>Клієнти з від'ємним балансом:</label>
                    <span style="font-size:0.85rem; color:#666; font-style:italic;">Баланс &lt; 0</span>
                    <button type="submit" name="query" value="3">Вивести</button>
                </div>
            </form>
        </fieldset>

    </div>

</body>
</html>