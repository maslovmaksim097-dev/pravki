<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'CMS') ?> — Моя публикационная система</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="index.php">Моя CMS<span>.</span></a>
    <nav>
      <a href="index.php">Главная</a>
      <a href="index.php?action=categories">Категории</a>
      <a class="nav-button" href="index.php?action=articleForm">＋ Новая статья</a>
    </nav>
  </div>
</header>
<main class="wrap">
