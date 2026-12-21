## 1. Структура таблиць та тестові дані

Створено базу даних `task_manager` з кодуванням `utf8mb4_unicode_ci` та таблиці `users` і `tasks`. Початкові записи додано через вкладку **Вставити** в phpMyAdmin, а дамп бази збережено у файл `database.sql` у корені репозиторію.

- **Структура `users`:** ![Структура users](screenshotsusers_structure.png)
- **Структура `tasks`:** ![Структура tasks](screenshotstasks_structure.png)
- **Перегляд `tasks`:** ![Перегляд tasks](screenshotstasks_browse.png)

---

## 2. Діагностичний скрипт `test_db.php` та інтеграція з `index.php`

У корені проєкту створено скрипт `test_db.php` для перевірки з’єднання через PDO, виведення списку таблиць (`SHOW TABLES`), перегляду записів `tasks` (`SELECT * FROM tasks ORDER BY id ASC`) та обробки винятків `PDOException`. У `index.php` додано посилання на діагностику БД (`test_db.php`).

```php
<?php

declare(strict_types=1);

$host     = '127.0.0.1';
$port     = '3306';
$dbname   = 'task_manager';
$username = 'root';
$password = '123456'; 
$charset  = 'utf8mb4';

$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

$tables = [];
$tasks = [];
$connectionStatus = false;
$errorMessage = null;
$serverInfo = '';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    $connectionStatus = true;
    $serverInfo = (string) $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);

    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

    if (in_array('tasks', $tables, true)) {
        $tasks = $pdo->query('SELECT * FROM tasks ORDER BY id ASC')->fetchAll();
    }
} catch (PDOException $e) {
    $connectionStatus = false;
    $errorMessage = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Діагностика підключення до БД (MySQL PDO)</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            max-width: 820px;
            margin: 40px auto;
            padding: 0 20px;
            color: #222;
            background-color: #f8f9fa;
        }
        .card {
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }
        h1 { margin-top: 0; font-size: 1.6em; color: #1c7ed6; }
        h2 { font-size: 1.2em; color: #343a40; margin-top: 24px; border-bottom: 1px solid #dee2e6; padding-bottom: 8px; }
        .alert-success {
            background: #d3f9d8;
            border: 1px solid #8ce99a;
            color: #2b8a3e;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .alert-error {
            background: #ffe3e3;
            border: 1px solid #ffa8a8;
            color: #c92a2a;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: bold;
        }
        .badge-success { background: #40c057; color: #fff; }
        .badge-danger  { background: #fa5252; color: #fff; }
        .badge-info    { background: #228be6; color: #fff; }
        .badge-warning { background: #f59f00; color: #fff; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            text-align: left;
            padding: 10px 12px;
            border-bottom: 1px solid #dee2e6;
            font-size: 0.95em;
        }
        th { background: #f1f3f5; color: #495057; }
        ul.tables-list { list-style: none; padding: 0; margin: 12px 0; }
        ul.tables-list li {
            padding: 8px 12px;
            background: #e7f5ff;
            color: #1971c2;
            margin-bottom: 6px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 1.05em;
        }
        .nav-links {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
        }
        .nav-links a {
            color: #228be6;
            text-decoration: none;
            font-weight: 500;
        }
        .nav-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Діагностика підключення до БД MySQL</h1>
        <p>Перевірка зв'язку вебдодатка на PHP із базою даних <code><?= htmlspecialchars($dbname) ?></code> через інтерфейс PDO.</p>

        <?php if ($connectionStatus): ?>
            <div class="alert-success">
                <strong>✓ Успішне підключення через PDO!</strong><br>
                PHP успішно з'єднався із сервером бази даних (версія MySQL: <code><?= htmlspecialchars($serverInfo) ?></code>).
            </div>

            <h2>1. Таблиці у базі даних (запит <code>SHOW TABLES</code>)</h2>
            <?php if (!empty($tables)): ?>
                <ul class="tables-list">
                    <?php foreach ($tables as $table): ?>
                        <li>📁 <?= htmlspecialchars((string) $table) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>У базі даних немає створених таблиць.</p>
            <?php endif; ?>

            <h2>2. Тестові записи з таблиці <code>tasks</code> (запит <code>SELECT * FROM tasks</code>)</h2>
            <?php if (!empty($tasks)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Назва завдання</th>
                            <th>User ID</th>
                            <th>Пріоритет</th>
                            <th>Опис</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td><strong>#<?= htmlspecialchars((string) ($task['id'] ?? '')) ?></strong></td>
                                <td><?= htmlspecialchars((string) ($task['title'] ?? '')) ?></td>
                                <td><?= htmlspecialchars((string) ($task['user_id'] ?? '')) ?></td>
                                <td>
                                    <?php
                                    $p = (string) ($task['priority'] ?? 'Medium');
                                    $badgeClass = match ($p) {
                                        'High'  => 'badge-danger',
                                        'Low'   => 'badge-info',
                                        default => 'badge-warning',
                                    };
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($p) ?></span>
                                </td>
                                <td><?= htmlspecialchars((string) ($task['description'] ?? '—')) ?></td>
                                <td>
                                    <?php if (!empty($task['is_completed'])): ?>
                                        <span class="badge badge-success">Виконано</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">В процесі</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>У таблиці <code>tasks</code> поки немає записів.</p>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert-error">
                <strong>✗ Помилка підключення до СКБД!</strong><br>
                Не вдалося встановити зв'язок із сервером MySQL.<br>
                <em>Повідомлення PDO:</em> <?= htmlspecialchars($errorMessage ?? 'Невідома помилка') ?>
            </div>
        <?php endif; ?>

        <div class="nav-links">
            <a href="index.php">← Повернутися до «Менеджера завдань» (index.php)</a>
        </div>
    </div>
</body>
</html>
```

---

## 3. Результати тестування з’єднання

- **Позитивний тест** (активне з’єднання, версія `8.0.46`, таблиці `tasks` та `users`, записи з `tasks`): ![Позитивний тест PDO](screenshotstest_db_success.png)
- **Негативний тест** (зупинена служба `MySQL80`, перехоплення `SQLSTATE[HY000] [2002]` без аварійного падіння): ![Негативний тест PDO](screenshotstest_db_error.png)

---

## 4. Контрольні запитання та відповіді

1. **Що таке СКБД (DBMS)? У чому полягає різниця між безпосередньо сервером бази даних (MySQL) та веб-інтерфейсом phpMyAdmin?**  
   СКБД — це програмне забезпечення для створення, зберігання, пошуку й захисту структурованих даних. **MySQL** безпосередньо виконує запити та керує файлами БД на сервері, а **phpMyAdmin** — це графічний вебклієнт на PHP, який формує SQL-команди та візуалізує відповідь сервера.

2. **Для чого використовується атрибут Auto Increment (`A_I`), який призначається первинному полю `id`?**  
   Він автоматично збільшує числове значення ключа при кожному новому записі, позбавляючи необхідності задавати `id` вручну та зменшуючи ризик дублювання ідентифікаторів.

3. **Що таке `PRIMARY KEY` (Первинний ключ) і для чого він критично потрібен у кожній реляційній таблиці?**  
   Це обмеження, яке однозначно ідентифікує кожен рядок (забороняє `NULL` і повтори) та забезпечує цілісність даних і зв’язування таблиць через зовнішні ключі.

4. **Назвіть щонайменше 2 текстові типи даних у MySQL (`VARCHAR`, `TEXT`) та поясніть різницю між ними.**  
   `VARCHAR(N)` зберігає короткі/середні рядки змінної довжини до `N` символів (зручно для індексів і фільтрації), а `TEXT` призначений для великих текстів без жорсткого малого ліміту, але має жорсткіші обмеження щодо індексації та значень за замовчуванням.

5. **Чому для збереження паролів виділено стовпець `VARCHAR(255)`, а не поле меншої фіксованої довжини?**  
   Хеші (зокрема з `password_hash()`) мають змінну довжину залежно від алгоритму й параметрів, а запас до 255 символів запобігає обрізанню хешу при оновленні алгоритмів.

6. **Що таке інтерфейс PDO (PHP Data Objects) у PHP та які суттєві переваги він надає порівняно із застарілим набором функцій `mysql_*`?**  
   PDO — це об’єктно-орієнтований шар доступу до БД з єдиним API для різних СКБД, підтримкою підготовлених запитів (захист від SQL-ін’єкцій) і винятків; розширення `mysql_*` застаріле та видалене в сучасних версіях PHP.

7. **Що таке рядок DSN (Data Source Name) та які обов’язкові компоненти входять до його складу під час з’єднання з MySQL?**  
   Це рядок конфігурації підключення до джерела даних; для MySQL він містить драйвер (`mysql:`), хост (`host`), порт (`port`), назву бази (`dbname`) і зазвичай кодування (`charset`).

8. **Чому операцію встановлення з’єднання з базою даних через PDO необхідно огортати в блок `try...catch (PDOException)`?**  
   Це дозволяє перехопити помилку з’єднання чи запиту без `Fatal Error`, приховати чутливі деталі інфраструктури від користувача та вивести контрольоване повідомлення про збій.