## 1. Клас `Task` (`Task.php`)

```php
<?php
declare(strict_types=1);

class Task
{
    public function __construct(
        public readonly int $id,
        private string $title,
        private bool $isCompleted = false,
        private ?string $deadline = null,
    ) {
        if (empty(trim($title))) {
            throw new InvalidArgumentException('Назва завдання не може бути порожньою.');
        }
    }

    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function isCompleted(): bool { return $this->isCompleted; }
    public function getDeadline(): ?string { return $this->deadline; }

    public function isOverdue(): bool
    {
        if ($this->isCompleted \vert{}\vert{}$this->deadline === null) {
            return false;
        }
        return strtotime($this->deadline) < time();
    }

    public function complete(): void
    {
        $this->isCompleted = true;
    }

    public function getStatusLabel(): string
    {
        if ($this->isCompleted) return 'Виконано';
        if ($this->isOverdue()) return 'Прострочено';
        return 'В процесі';
    }

    public function toArray(): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'isCompleted' => $this->isCompleted,
            'deadline'    => $this->deadline,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id:          $data['id'],
            title:       $data['title'],
            isCompleted: $data['isCompleted'] ?? false,
            deadline:    $data['deadline']    ?? null,
        );
    }
}

__construct() — ініціалізує властивості об’єкта при його створенні. Також перевіряє, щоб назва завдання не була порожньою, інакше викидає виняток.

getId() — повертає унікальний числовий ідентифікатор завдання.

getTitle() — повертає текст назви завдання (геттер для приватної властивості $title).

isCompleted() — повертає true, якщо завдання вже виконане, і false, якщо ще ні.

getDeadline() — повертає дату дедлайну у вигляді рядка або null, якщо дедлайн не заданий.

isOverdue() — перевіряє, чи прострочене завдання. Повертає true, якщо воно ще не виконане і дата дедлайну вже минула.

complete() — позначає завдання як виконане, змінюючи $isCompleted на true.

getStatusLabel() — повертає текстовий статус завдання для відображення в інтерфейсі: «Виконано», «Прострочено» або «В процесі».

toArray() — перетворює об’єкт Task на звичайний асоціативний масив, щоб його можна було зберегти у форматі JSON.

fromArray() — статичний метод, який створює новий об’єкт Task із масиву даних, прочитаного з JSON-файлу.

## 2. Клас TaskRepository (`TaskRepository.php`)

<?php
declare(strict_types=1);

require_once __DIR__ . '/Task.php';

class TaskRepository
{
    /** @var Task[] */
    private array $tasks = [];

    public function __construct(private string $storageFile)
    {
        $this->load();
    }

    public function findAll(): array { return $this->tasks; }

    public function findById(int $id): ?Task
    {
        foreach ($this->tasks as$task) {
            if ($task->getId() === $id) return$task;
        }
        return null;
    }

    public function add(string $title, ?string $deadline = null): Task
    {
        $task = new Task($this->generateNextId(), $title, false,$deadline);
        $this->tasks[] =$task;
        $this->save();
        return $task;
    }

    public function complete(int $id): bool
    {
        $task = $this->findById($id);
        if (!$task) return false;
        $task->complete();$this->save();
        return true;
    }

    public function delete(int $id): bool
    {
        foreach ($this->tasks as $key =>$task) {
            if ($task->getId() ===$id) {
                unset($this->tasks[$key]);$this->tasks = array_values($this->tasks);$this->save();
                return true;
            }
        }
        return false;
    }

    public function countCompleted(): int
    {
        return count(array_filter($this->tasks, fn(Task $t) =>$t->isCompleted()));
    }

    public function countOverdue(): int
    {
        return count(array_filter($this->tasks, fn(Task $t) =>$t->isOverdue()));
    }

    private function generateNextId(): int
    {
        if (empty($this->tasks)) return 1;
        return max(array_map(fn(Task $t) => $t->getId(),$this->tasks)) + 1;
    }

    private function load(): void
    {
        if (!file_exists($this->storageFile)) {$this->tasks = [];
            return;
        }
        $data = json_decode(file_get_contents($this->storageFile), true) ?? [];
        $this->tasks = array_map(fn(array$item) => Task::fromArray($item),$data);
    }

    private function save(): void
    {
        $data = array_map(fn(Task$t) => $t->toArray(),$this->tasks);
        file_put_contents(
            $this->storageFile,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}

__construct() — приймає шлях до JSON-файлу і одразу викликає load(), щоб завантажити збережені завдання.

findAll() — повертає повний масив усіх об’єктів Task.

findById() — шукає завдання за його ID і повертає об’єкт Task, або null, якщо такого ID немає.

add() — створює нове завдання з наступним вільним ID, додає його до списку та зберігає оновлений список у файл.

complete() — знаходить завдання за ID, позначає його виконаним і зберігає зміни у JSON.

delete() — видаляє завдання зі списку за ID, переіндексовує масив і перезаписує файл.

countCompleted() — рахує кількість виконаних завдань у списку.

countOverdue() — рахує кількість прострочених завдань.

generateNextId() — знаходить максимальний існуючий ID і додає 1 (або повертає 1, якщо список порожній).

load() — читає дані з JSON-файлу та перетворює кожен елемент на об’єкт Task через Task::fromArray().

save() — перетворює всі об’єкти Task у масиви через toArray() і записує їх у файл у форматі JSON.
```

### Вміст файлу `tasks.json`
![Вміст файлу tasks.json](screenshot_10tasks.png)

### Сторінка `index.php` у браузері
![Сторінка index.php у браузері](screenshot_10index.png)

## Відповіді на контрольні запитання
1. **Що таке клас і чим він відрізняється від звичайного масиву у PHP? Чому завдання зручніше представити об’єктом класу `Task`, ніж масивом `['id' => 1, 'title' => '...']`?**
   Клас — це шаблон, який поєднує дані (властивості) і логіку роботи з ними (методи), тоді як масив — це просто набір значень без жодних правил. Об’єкт `Task` зручніший, бо гарантує чітку структуру і типи даних (не вийде випадково зробити опечатку в ключі або передати число замість рядка), підтримує автодоповнення в редакторі та тримає поведінку завдання (наприклад, зміну статусу) прямо всередині себе.

2. **Що таке `private`-властивість і навіщо `$title` у класі `Task` зроблено `private`? Як зовнішній код може прочитати її значення?**
   `private`-властивість доступна тільки всередині самого класу, тому зовнішній код не може змінити її напряму. `$title` зроблено `private` для захисту даних (інкапсуляції) — щоб ніхто не міг випадково записати туди порожній рядок або зіпсувати назву завдання. Прочитати її значення ззовні можна через публічний метод-гетер, наприклад `getTitle()`.

3. **Поясніть, що відбувається у рядку `public readonly int $id` у конструкторі. Чому `$id` є `readonly`, а `$isCompleted` — ні?**
   Це скорочене оголошення властивості в конструкторі (Constructor Property Promotion): PHP автоматично створює публічну властивість `$id` типу `int` і одразу записує туди передане значення. Модифікатор `readonly` дозволяє задати `$id` лише один раз при створенні об’єкта, бо ідентифікатор завдання не повинен змінюватися. А `$isCompleted` має змінюватися під час роботи програми (коли користувач позначає завдання виконаним чи повертає в роботу), тому воно не `readonly`.

4. **Що робить статичний метод `Task::fromArray($data)`? Для чого він оголошений як `static`, а не як звичайний метод?**
   Цей метод бере асоціативний масив (прочитаний із JSON) і створює з нього готовий об’єкт `Task`. Він оголошений як `static`, тому що викликається безпосередньо на самому класі ще до того, як об’єкт існує — адже його головна задача саме створити і повернути новий екземпляр `Task`.

5. **Опишіть «ланцюжок» збереження даних: що відбувається під капотом від моменту виклику `$repo->add('Нове завдання')` до появи нового рядка у файлі `tasks.json`?**
   1. Метод `add()` у `TaskRepository` завантажує поточний список завдань із файлу `tasks.json` (або створює порожній масив, якщо файлу ще немає).
   2. Генерується новий унікальний `$id` і створюється новий об’єкт `Task` із переданою назвою.
   3. Новий об’єкт додається до загального масиву завдань.
   4. Кожен об’єкт `Task` перетворюється назад у звичайний масив (наприклад, через `toArray()`), після чого весь список кодується в JSON-рядок функцією `json_encode()`.
   5. Отриманий JSON-рядок записується у файл `tasks.json` за допомогою `file_put_contents()`.