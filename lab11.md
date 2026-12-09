## 1. Кодова база

### `TaskStorageInterface.php`
```php
<?php

declare(strict_types=1);

require_once __DIR__ . '/Task.php';

interface TaskStorageInterface
{
    public function findAll(): array;
    public function findById(int $id): ?Task;
    public function add(string $title, ?string $deadline = null): Task;
    public function complete(int $id): bool;
    public function delete(int $id): bool;
    public function countCompleted(): int;
    public function countOverdue(): int;
}
 
### `TimestampableTrait.php`

<?php

declare(strict_types=1);

trait TimestampableTrait
{
    private string $createdAt;
    private ?string $updatedAt = null;

    public function initTimestamps(?string $createdAt = null, ?string $updatedAt = null): void
    {
        $this->createdAt = $createdAt ?? date('Y-m-d H:i:s');
        $this->updatedAt = $updatedAt;
    }

    public function touch(): void
    {
        $this->updatedAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }
}

### `Exceptions.php`

<?php

declare(strict_types=1);

class TaskManagerException extends RuntimeException
{
}

class TaskNotFoundException extends TaskManagerException
{
    public function __construct(int $taskId)
    {
        parent::__construct("Завдання з ідентифікатором #{$taskId} не знайдено.", 404);
    }
}

class ValidationException extends TaskManagerException
{
    private array $errors;

    public function __construct(array $errors)
    {
        $this->errors = $errors;
        parent::__construct('Помилка валідації даних форми: ' . implode(', ', $errors), 422);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}

### `Оновлені фрагменти Task.php

require_once __DIR__ . '/TimestampableTrait.php';

class Task
{
    use TimestampableTrait;

    public function __construct(
        public readonly int $id,
        private string $title,
        private bool $isCompleted = false,
        private ?string $deadline = null,
        ?string $createdAt = null,
        ?string $updatedAt = null,
    ) {
        $this->initTimestamps($createdAt, $updatedAt);
    }

    public function complete(): void
    {
        $this->isCompleted = true;
        $this->touch();
    }

    public function toArray(): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'isCompleted' => $this->isCompleted,
            'deadline'    => $this->deadline,
            'createdAt'   => $this->getCreatedAt(),
            'updatedAt'   => $this->getUpdatedAt(),
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id:          (int) $data['id'],
            title:       (string) $data['title'],
            isCompleted: (bool) ($data['isCompleted'] ?? false),
            deadline:    $data['deadline'] ?? null,
            createdAt:   $data['createdAt'] ?? null,
            updatedAt:   $data['updatedAt'] ?? null,
        );
    }
}

### `Оновлені фрагменти TaskRepository.php`

require_once __DIR__ . '/Task.php';
require_once __DIR__ . '/TaskStorageInterface.php';
require_once __DIR__ . '/Exceptions.php';

class TaskRepository implements TaskStorageInterface
{
    public function add(string $title, ?string $deadline = null): Task
    {
        $errors = [];
        $cleanTitle = trim($title);

        if ($cleanTitle === '') {
            $errors[] = 'Назва завдання є обовʼязковою для заповнення.';
        } elseif (mb_strlen($cleanTitle) < 3) {
            $errors[] = 'Назва завдання повинна містити щонайменше 3 символи.';
        }

        if ($deadline !== null && $deadline !== '') {
            $timestamp = strtotime($deadline);
            if ($timestamp === false) {
                $errors[] = 'Вказано некоректну дату дедлайну.';
            }
        } else {
            $deadline = null;
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }

        $task = new Task(
            id:          $this->generateNextId(),
            title:       $cleanTitle,
            isCompleted: false,
            deadline:    $deadline,
        );

        $this->tasks[] = $task;
        $this->save();

        return $task;
    }

    public function complete(int $id): bool
    {
        $task = $this->findById($id);
        if ($task === null) {
            throw new TaskNotFoundException($id);
        }

        $task->complete();
        $this->save();
        return true;
    }

    public function delete(int $id): bool
    {
        foreach ($this->tasks as $key => $task) {
            if ($task->getId() === $id) {
                unset($this->tasks[$key]);
                $this->tasks = array_values($this->tasks);
                $this->save();
                return true;
            }
        }

        throw new TaskNotFoundException($id);
    }
}


Оновлені фрагменти index.php


require_once __DIR__ . '/Task.php';
require_once __DIR__ . '/TaskStorageInterface.php';
require_once __DIR__ . '/TaskRepository.php';
require_once __DIR__ . '/Exceptions.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action =$_POST['action'] ?? '';

    try {
        if ($action === 'add') {
            $title    =$_POST['title'] ?? '';
            $deadline = trim($_POST['deadline'] ?? '') ?: null;

            $repo->add($title, $deadline);$_SESSION['feedback'] = 'Завдання успішно додано!';
            header('Location: index.php');
            exit;
        }

        if ($action === 'complete') {$id = (int) ($_POST['id'] ?? 0);$repo->complete($id);$_SESSION['feedback'] = 'Статус завдання оновлено!';
            header('Location: index.php');
            exit;
        }

        if ($action === 'delete') {$id = (int) ($_POST['id'] ?? 0);$repo->delete($id);$_SESSION['feedback'] = 'Завдання видалено!';
            header('Location: index.php');
            exit;
        }
    } catch (ValidationException $e) {
        $formErrors =$e->getErrors();
    } catch (TaskNotFoundException $e) {
        $formErrors = [$e->getMessage()];
    } catch (TaskManagerException $e) {
        $formErrors = ['Помилка програми: ' . $e->getMessage()];
    } catch (Throwable $e) {$formErrors = ['Критичний збій обробки запиту. Зверніться до техпідтримки.'];
    } finally {
    }
}


<?php if (!empty($formErrors)): ?>
    <div class="alert-error">
        <strong>Увага! Виявлено помилки під час виконання операції:</strong>
        <ul>
            <?php foreach ($formErrors as$error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>


<div class="task-meta">
    Створено: <?= htmlspecialchars($task->getCreatedAt()) ?>
    <?php if ($task->getUpdatedAt()): ?>
        | Оновлено: <?= htmlspecialchars($task->getUpdatedAt()) ?>
    <?php endif; ?>
</div>
```

## 2. Графічне підтвердження результатів

### Помилка валідації при некоректному введенні
![Помилка валідації](lab11_validation.png)

### Успішне створення завдання з міткою часу створення
![Створення завдання](lab11_created.png)

### Оновлення мітки часу після натискання кнопки виконання
![Оновлення часу](lab11_completed.png)

## 3. Аналіз сховища даних (`tasks.json`)

```json
[
  {
    "id": 5,
    "title": "1903",
    "isCompleted": true,
    "deadline": "2026-12-09",
    "createdAt": "2026-12-09 11:23:52",
    "updatedAt": "2026-12-09 11:25:35"
  }
]