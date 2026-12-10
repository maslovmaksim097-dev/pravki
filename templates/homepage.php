<section class="hero">
  <div>
    <p class="eyebrow">ПЛОЩАДКА ДЛЯ ПУБЛИКАЦИЙ</p>
    <h1>Публикуйте идеи.<br>Делитесь знаниями.</h1>
    <p>Создавайте статьи и объединяйте их по тематическим категориям.</p>
    <a class="button" href="index.php?action=articleForm">Создать статью</a>
  </div>
  <div class="hero-symbol">✳</div>
</section>
<div class="section-heading">
  <div><p class="eyebrow">ЛЕНТА ПУБЛИКАЦИЙ</p><h2>Последние статьи</h2></div>
  <a href="index.php?action=categories">Все категории →</a>
</div>
<?php if (!$articles): ?>
  <div class="empty"><h3>Статей пока нет</h3><p>Создайте первую публикацию.</p></div>
<?php else: ?>
  <div class="article-grid">
  <?php foreach ($articles as $item): ?>
    <article class="article-card">
      <div class="meta"><a href="index.php?action=archive&id=<?= (int)$item['categoryId'] ?>"><?= e($item['categoryName'] ?? 'Без категории') ?></a><span> · <?= e($item['publicationDate']) ?></span></div>
      <h3><a href="index.php?action=viewArticle&id=<?= (int)$item['id'] ?>"><?= e($item['title']) ?></a></h3>
      <p><?= e($item['summary']) ?></p>
      <a class="read-more" href="index.php?action=viewArticle&id=<?= (int)$item['id'] ?>">Читать статью →</a>
    </article>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
