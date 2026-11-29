<?php
session_start();

function formatTitle($text, $maxLength = 20) {
    if (mb_strlen($text) > $maxLength) {
        return mb_substr($text, 0, $maxLength) . '...';
    }
    return $text;
}

function getCurrentGreeting() {
    $hour = (int)date('H');

    if ($hour >= 6 && $hour < 12) {
        return "Доброго ранку";
    } elseif ($hour >= 12 && $hour < 18) {
        return "Добрий день";
    } elseif ($hour >= 18 && $hour <= 23) {
        return "Добрий вечір";
    } else {
        return "Доброї ночі";
    }
}

$appName = "Task Manager";
$tasks = [
    [
        'id' => 1,
        'title' => "Виконати лабораторну роботу №5",
        'priority' => 'High',
        'is_completed' => false
    ],
    [
        'id' => 2,
        'title' => "Работать в Кріптовалюте",
        'priority' => 'High',
        'is_completed' => true
    ],
    [
        'id' => 3,
        'title' => "Пограти в кс з Вадимом",
        'priority' => 'High',
        'is_completed' => false
    ],
    [
        'id' => 4,
        'title' => "запушити всі зміни на гітхаб",
        'priority' => 'High',
        'is_completed' => false
    ],
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?></title>
    <style>
        .task-done {
            color: green;
            text-decoration: line-through;
        }
        .task-pending {
            color: gray;
        }
    </style>
</head>
<body>

    <header>
        <h1><?= getCurrentGreeting() ?>, це <?= $appName ?></h1>
        <div style="margin-bottom: 10px;">
            <?php if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true): ?>
                Привіт, <strong><?= $_SESSION['user_name'] ?></strong>! <a href="logout.php">[Вийти]</a>
            <?php else: ?>
                Ви увійшли як Гість. <a href="login.php">[Увійти]</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <a href="create.php" style="display: inline-block; margin-bottom: 15px; padding: 10px; background-color: #007BFF; color: white; text-decoration: none; border-radius: 5px;">Додати нове завдання</a>
        <h2>Поточне завдання:</h2>
        <ul>
            <?php foreach ($tasks as $task): ?>
                <li class="<?= $task['is_completed'] ? 'task-done' : 'task-pending' ?>">
                    <strong>завдання #<?= $task['id'] ?>:</strong> <?= formatTitle($task['title']) ?>
                    (Пріоритет: <?= $task['priority'] ?>)

                    <?php if ($task['is_completed']): ?>
                        <span>(✔️ Виконано)</span>
                    <?php else: ?>
                        <span>(🕒 В процесі)</span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>

</body>
</html>