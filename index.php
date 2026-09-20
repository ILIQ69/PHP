<?php
$appName = "Task Manager";
$task = "Вивчити PHP";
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
        <h1><?= $appName ?></h1>
    </header>

    <main>
        <h2>Поточне завдання:</h2>
        <ul>
            <li class="<?= $isCompleted ? 'task-done' : 'task-pending' ?>">
                <strong>Назва завдання:</strong> <?= $task ?>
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