<?php
session_start();

if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$errors = [];
$errors = [];
$title = "";
$description = "";
$priority = "Low";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   /*
    echo "<pre>";
    var_dump($_FILES);
    echo "</pre>"; */

    // Санація текстових даних
    $title = htmlspecialchars(trim($_POST['title'] ?? ''));
    $description = htmlspecialchars(trim($_POST['description'] ?? ''));
    $priority = htmlspecialchars(trim($_POST['priority'] ?? 'Low'));

    if (empty($title)) {
        $errors[] = "Поле Назва є обов'язковим для заповнення!";
    }
    if (empty($description)) {
        $errors[] = "Поле Опис є обов'язковим для заповнення!";
    }

    // Валідація файлу 
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $fileSize = $_FILES['avatar']['size'];
        $fileName = $_FILES['avatar']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png'];

        if ($fileSize > 2 * 1024 * 1024) {
            $errors[] = "Файл завеликий! Максимальний розмір 2 МБ.";
        }
        if (!in_array($fileExtension, $allowedExtensions)) {
            $errors[] = "Недійсний формат файлу. Дозволені лише JPG або PNG.";
        }
    }

    if (empty($errors)) {
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploadDest = 'uploads/' . basename($_FILES['avatar']['name']);
            move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDest);
        }

        $successMessage = "Завдання успішно створено!";
        $title = "";
        $description = "";
        $priority = "Low";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Створити завдання</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="file"], textarea, select { width: 100%; max-width: 400px; padding: 8px; }
        button { padding: 10px 15px; background-color: #007BFF; color: white; border: none; cursor: pointer; }
        .alert-danger { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; max-width: 400px; border-radius: 4px; }
        .alert-success { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; max-width: 400px; border-radius: 4px; }
    </style>
</head>
<body>

    <header>
        <h1>Додати нове завдання</h1>
        <a href="index.php">Повернутись до списку</a>
    </header>
    <br>

    <main>
        <?php if (!empty($errors)): ?>
            <div class="alert-danger">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($successMessage)): ?>
            <div class="alert-success">
                <?= $successMessage ?>
            </div>
        <?php endif; ?>

        <form action="create.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Назва завдання:</label>
                <input type="text" id="title" name="title" value="<?= $title ?>">
            </div>

            <div class="form-group">
                <label for="description">Опис завдання:</label>
                <textarea id="description" name="description" rows="4"><?= $description ?></textarea>
            </div>

            <div class="form-group">
                <label for="priority">Пріоритет:</label>
                <select id="priority" name="priority">
                    <option value="Low" <?= $priority === 'Low' ? 'selected' : '' ?>>Low</option>
                    <option value="Medium" <?= $priority === 'Medium' ? 'selected' : '' ?>>Medium</option>
                    <option value="High" <?= $priority === 'High' ? 'selected' : '' ?>>High</option>
                </select>
            </div>

            <div class="form-group">
                <label for="avatar">Зображення (Аватар):</label>
                <input type="file" id="avatar" name="avatar" accept="image/png, image/jpeg">
            </div>

            <button type="submit">Зберегти</button>
        </form>
    </main>

</body>
</html>