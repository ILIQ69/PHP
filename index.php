<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/Task.php';
require_once __DIR__ . '/TaskRepository.php';

if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$repo = new TaskRepository(__DIR__ . '/tasks.json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title    = trim($_POST['title'] ?? '');
        $deadline = trim($_POST['deadline'] ?? '') ?: null;
        if (!empty($title)) {
            $repo->add($title, $deadline);
        }
    }

    if ($action === 'complete') {
        $repo->complete((int) ($_POST['id'] ?? 0));
    }

    if ($action === 'delete') {
        $repo->delete((int) ($_POST['id'] ?? 0));
    }

    header('Location: index.php');
    exit;
}

$tasks = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <style>
        body { font-family: sans-serif; max-width: 700px; margin: 30px auto; padding: 0 15px; }
        .stats { margin: 15px 0; padding: 10px; background: #f4f4f4; border-radius: 5px; }
        .task-done { color: green; text-decoration: line-through; }
        .task-overdue { color: red; }
        .task-pending { color: #333; }
        form.inline { display: inline; }
        ul { list-style: none; padding: 0; }
        li { padding: 8px 0; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>

    <header>
        <h1>Мій Менеджер Завдань</h1>
        <div style="margin-bottom: 15px;">
            Привіт, <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Користувач') ?></strong>!
            <a href="logout.php">[Вийти]</a>
        </div>
    </header>

    <main>
        <form method="POST" style="margin-bottom: 20px;">
            <input type="hidden" name="action" value="add">
            <input type="text" name="title" placeholder="Назва завдання" required>
            <input type="date" name="deadline">
            <button type="submit">Додати</button>
        </form>

        <div class="stats">
            Всього: <?= count($tasks) ?> |
            Виконано: <?= $repo->countCompleted() ?> |
            Прострочено: <?= $repo->countOverdue() ?>
        </div>

        <h2>Поточні завдання:</h2>
        <ul>
            <?php foreach ($tasks as $task): ?>
                <?php
                    $class = 'task-pending';
                    if ($task->isCompleted()) $class = 'task-done';
                    elseif ($task->isOverdue()) $class = 'task-overdue';
                ?>
                <li class="<?= $class ?>">
                    <div>
                        <strong>#<?= $task->getId() ?>:</strong>
                        <?= htmlspecialchars($task->getTitle()) ?>
                        <?php if ($task->getDeadline()): ?>
                            <small>(до <?= htmlspecialchars($task->getDeadline()) ?>)</small>
                        <?php endif; ?>
                        — <em>[<?= $task->getStatusLabel() ?>]</em>
                    </div>
                    <div>
                        <?php if (!$task->isCompleted()): ?>
                            <form method="POST" class="inline">
                                <input type="hidden" name="action" value="complete">
                                <input type="hidden" name="id" value="<?= $task->getId() ?>">
                                <button type="submit" title="Виконати">✓</button>
                            </form>
                        <?php endif; ?>
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $task->getId() ?>">
                            <button type="submit" title="Видалити">✕</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>

</body>
</html>