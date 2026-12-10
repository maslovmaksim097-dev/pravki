<a class="back-link" href="index.php">← Главная</a>
<div class="section-heading"><div><p class="eyebrow">АРХИВ КАТЕГОРИИ</p><h1><?= e($category['name'] ?? 'Категория не найдена') ?></h1></div></div>
<?php if (!empty($category['description'])): ?><p class="category-description"><?= e($category['description']) ?></p><?php endif; ?>
<?php if (!$articles): ?>
  <div class="empty">В этой категории пока нет статей.</div>
<?php else: ?>
  <div class="article-grid">
  <?php foreach ($articles as $item): ?>
    <article class="article-card">
      <div class="meta"><?= e($item['publicationDate']) ?></div>
      <h3><a href="index.php?action=viewArticle&id=<?= (int)$item['id'] ?>"><?= e($item['title']) ?></a></h3>
      <p><?= e($item['summary']) ?></p>
      <a class="read-more" href="index.php?action=viewArticle&id=<?= (int)$item['id'] ?>">Читать статью →</a>
    </article>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
