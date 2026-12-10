
<?php

// 1. Отримуємо JSON за допомогою file_get_contents()
$source = __DIR__ . '/data.json';
$json = file_get_contents($source);

// 2. Перетворюємо JSON-код у об'єкти PHP
$data = ($json !== false) ? json_decode($json) : null;

// 3. Об'єднуємо записи про людей з усіх груп в один масив
$people = [];
if ($data !== null && isset($data->groups)) {
    foreach ($data->groups as $group) {
        foreach ($group->people as $person) {
            $person->group = $group->group; // зберігаємо, з якої групи запис
            $people[] = $person;
        }
    }
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №8 — JSON</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f5f6f8; color: #222; }
        h1 { font-size: 22px; }
        table { border-collapse: collapse; background: #fff; min-width: 600px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background: #2f5d8a; color: #fff; }
        tr:nth-child(even) td { background: #f0f4f8; }
        .error { color: #b00020; }
        .info { color: #555; margin-bottom: 12px; }
    </style>
</head>
<body>
<h1>Список людей з JSON-файлу</h1>

<?php if ($json === false): ?>
    <p class="error">Не вдалося прочитати файл data.json</p>
<?php elseif ($data === null): ?>
    <p class="error">Помилка розбору JSON: <?= e(json_last_error_msg()) ?></p>
<?php else: ?>
    <p class="info">Усього записів: <?= count($people) ?></p>
    <table>
        <tr>
            <th>№</th>
            <th>Ім'я</th>
            <th>Прізвище</th>
            <th>Вік</th>
            <th>Email</th>
            <th>Місто</th>
            <th>Група</th>
        </tr>
        <?php foreach ($people as $i => $p): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($p->name) ?></td>
                <td><?= e($p->surname) ?></td>
                <td><?= e($p->age) ?></td>
                <td><?= e($p->email) ?></td>
                <td><?= e($p->city) ?></td>
                <td><?= e($p->group) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>
