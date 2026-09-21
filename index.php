<?php

function formatTitle($text, $maxLength = 20) {
    if (strlen($text) > $maxLength) {
        return substr($text, 0, $maxLength) . '...';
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
$task = "Вивчити PHP, написати власні функції та зрозуміти принцип DRY";
$taskTimeEstimate = 5;
$isCompleted = true;
?>
<!DOCTYPE html>
<html lang="en">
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

    </header>

    <main>
        <h2>Поточне завдання:</h2>
        <ul>
            <li class="<?= $isCompleted ? 'task-done' : 'task-pending' ?>">
                <strong>Назва завдання:</strong> <?= formatTitle ($task) ?>
                <?php if ($isCompleted): ?>
                    <span>(✔️ Виконано)</span>
                <?php else: ?>
                    <span> (🕒 В процесі)</span>
                <?php endif; ?>
            </li>
            <li><strong> Очікуваний час на виконання (годин):</strong> <?= $taskTimeEstimate ?></li>
        </ul>
    </main>
</body>
</html>