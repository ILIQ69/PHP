<?php
$appName = "Task Manager";
$task = "Вивчити PHP";
$taskTimeEstimate = 5;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?></title>
</head>
<body>
   
    <header>
        <h1><?= $appName ?></h1>
    </header>

    <main>
        <h2>Поточне завдання:</h2>
        <ul>
            <li><strong> завдання:</strong> <?= $taskTimeEstimate ?></li>
            <li><strong> час на виконання:</strong> <?= $taskTimeEstimate ?></li>
        </ul>
    </main>
</body>
</html>