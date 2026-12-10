<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$action = (string)($_GET['action'] ?? 'home');
$id = request_int('id');
$error = '';
$formData = null;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $postAction = (string)($_POST['action'] ?? '');

        if ($postAction === 'save_article') {
            $articleId = request_int('id');
            [$data, $errors] = article_from_post($articleId ?: null);
            if ($errors) {
                $error = implode(' ', $errors);
                $formData = $data;
                $action = 'articleForm';
            } else {
                $article = new Article();
                $article->id = $data['id'];
                $article->publicationDate = $data['publicationDate'];
                $article->categoryId = $data['categoryId'];
                $article->title = $data['title'];
                $article->summary = $data['summary'];
                $article->content = $data['content'];
                $article->save();
                redirect('index.php?action=viewArticle&id=' . $article->id . '&status=saved');
            }
        } elseif ($postAction === 'delete_article') {
            Article::delete(request_int('id'));
            redirect('index.php?status=articleDeleted');
        } elseif ($postAction === 'save_category') {
            $categoryId = request_int('id');
            $category = new Category();
            $category->id = $categoryId ?: null;
            $category->name = trim((string)($_POST['name'] ?? ''));
            $category->description = trim((string)($_POST['description'] ?? ''));
            if ($category->name === '' || mb_strlen($category->name) > 255) {
                $error = 'Введите название категории длиной до 255 символов.';
                $formData = ['id' => $category->id, 'name' => $category->name, 'description' => $category->description];
                $action = 'categoryForm';
            } else {
                $category->save();
                redirect('index.php?action=categories&status=categorySaved');
            }
        } elseif ($postAction === 'delete_category') {
            $deleted = Category::delete(request_int('id'));
            redirect('index.php?action=categories&status=' . ($deleted ? 'categoryDeleted' : 'categoryNotEmpty'));
        }
    }

    $categories = Category::getList();
    $statusMessages = [
        'saved' => 'Статья сохранена.',
        'articleDeleted' => 'Статья удалена.',
        'categorySaved' => 'Категория сохранена.',
        'categoryDeleted' => 'Категория удалена.',
        'categoryNotEmpty' => 'Нельзя удалить категорию, пока в ней есть статьи.',
    ];
    $status = $statusMessages[(string)($_GET['status'] ?? '')] ?? '';

    switch ($action) {
        case 'home':
            $articles = Article::getList();
            $pageTitle = 'Последние статьи';
            $template = 'homepage.php';
            break;

        case 'archive':
            $category = Category::getById($id);
            if (!$category) {
                http_response_code(404);
                $pageTitle = 'Категория не найдена';
                $articles = [];
            } else {
                $articles = Article::getList($id);
                $pageTitle = $category['name'];
            }
            $template = 'archive.php';
            break;

        case 'viewArticle':
            $article = Article::getById($id);
            if (!$article) {
                http_response_code(404);
                $pageTitle = 'Статья не найдена';
            } else {
                $pageTitle = $article['title'];
            }
            $template = 'viewArticle.php';
            break;

        case 'articleForm':
            $article = $formData;
            if ($article === null && $id) {
                $article = Article::getById($id);
            }
            if ($article === null) {
                $article = [
                    'id' => 0, 'publicationDate' => date('Y-m-d'), 'categoryId' => 0,
                    'title' => '', 'summary' => '', 'content' => ''
                ];
            }
            $pageTitle = !empty($article['id']) ? 'Редактировать статью' : 'Новая статья';
            $template = 'articleForm.php';
            break;

        case 'categories':
            $pageTitle = 'Категории';
            $template = 'categories.php';
            break;

        case 'categoryForm':
            $category = $formData;
            if ($category === null && $id) {
                $category = Category::getById($id);
            }
            if ($category === null) {
                $category = ['id' => 0, 'name' => '', 'description' => ''];
            }
            $pageTitle = !empty($category['id']) ? 'Редактировать категорию' : 'Новая категория';
            $template = 'categoryForm.php';
            break;

        default:
            http_response_code(404);
            $pageTitle = 'Страница не найдена';
            $template = 'notFound.php';
    }
} catch (Throwable $exception) {
    http_response_code(500);
    $error = 'Не удалось выполнить операцию. Проверьте подключение к базе данных и введённые данные.';
    $pageTitle = 'Ошибка';
    $template = 'notFound.php';
    $status = '';
}

require __DIR__ . '/templates/include/header.php';
if ($error !== '') {
    echo '<div class="notice error">' . e($error) . '</div>';
}
if ($status !== '') {
    echo '<div class="notice">' . e($status) . '</div>';
}
require __DIR__ . '/templates/' . $template;
require __DIR__ . '/templates/include/footer.php';
