<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url = 'index.php'): never
{
    header('Location: ' . $url);
    exit;
}

function request_int(string $key): int
{
    return isset($_REQUEST[$key]) ? max(0, (int)$_REQUEST[$key]) : 0;
}

function article_from_post(?int $id = null): array
{
    $data = [
        'id' => $id,
        'publicationDate' => trim((string)($_POST['publicationDate'] ?? date('Y-m-d'))),
        'categoryId' => (int)($_POST['categoryId'] ?? 0),
        'title' => trim((string)($_POST['title'] ?? '')),
        'summary' => trim((string)($_POST['summary'] ?? '')),
        'content' => trim((string)($_POST['content'] ?? '')),
    ];

    $errors = [];
    if ($data['title'] === '' || mb_strlen($data['title']) > 255) {
        $errors[] = 'Введите заголовок длиной до 255 символов.';
    }
    if ($data['content'] === '') {
        $errors[] = 'Текст статьи не может быть пустым.';
    }
    $date = DateTime::createFromFormat('Y-m-d', $data['publicationDate']);
    if (!$date || $date->format('Y-m-d') !== $data['publicationDate']) {
        $errors[] = 'Укажите корректную дату публикации.';
    }
    if (!$data['categoryId'] || !Category::getById($data['categoryId'])) {
        $errors[] = 'Выберите существующую категорию.';
    }
    return [$data, $errors];
}
