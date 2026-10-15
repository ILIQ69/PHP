<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    var_dump($_POST);
    echo "</pre>";
}
?>
<!DOCTYPE html>
<html lang="en  ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Створити завдання</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], textarea, select { width: 100%; max-width: 400px; padding: 8px; }
        button { padding: 10px 15px; background-color: #007BFF; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <header>
        <h1>Додати нове завдання</h1>
        <a href="index.php">Повернутись до списку</a>
    </header>
    <br>

    <main>
        
        <form action="create.php" method="POST">
            <div class="form-group">
                <label for="title">Назва завдання:</label>
                <input type="text" id="title" name="title">
            </div>

            <div class="form-group">
                <label for="description">Опис завдання:</label>
                <textarea id="description" name="description" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label for="priority">Пріоритет:</label>
                <select id="priority" name="priority">
                    <option value="Low">Low</option>
                    <option value="Medium">Medium</option>
                    <option value="High">High</option>
                </select>
            </div>

            <button type="submit">Зберегти</button>
        </form>
    </main>

</body>
</html>