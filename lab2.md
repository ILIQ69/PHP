## Фрагмент коду index.php

```php
<?php
$appName = "Task Manager";
$taskTitle = "Вивчити основи PHP";
$taskTimeEstimate = 2;
?>
```
**Оголошення змінних (PHP):**
```php
<?php
$appName = "Task Manager";
$taskTitle = "Вивчити основи PHP";
$taskTimeEstimate = 2;
?>
```

**Виклик у HTML:**
```html
<header>
    <h1><?= $appName ?></h1>
</header>
<main>
    <h2>Поточне завдання:</h2>
    <ul>
        <li><strong>Назва завдання:</strong> <?= $taskTitle ?></li>
        <li><strong>Очікуваний час на виконання (годин):</strong> <?= $taskTimeEstimate ?></li>
    </ul>
</main>
```

