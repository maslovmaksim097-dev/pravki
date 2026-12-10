<?php if (!$article): ?>
  <div class="empty"><h2>Статья не найдена</h2><a href="index.php">На главную</a></div>
<?php else: ?>
  <a class="back-link" href="index.php">← Все статьи</a>
  <article class="article-detail">
    <div class="meta"><a href="index.php?action=archive&id=<?= (int)$article['categoryId'] ?>"><?= e($article['categoryName'] ?? 'Без категории') ?></a> · <?= e($article['publicationDate']) ?></div>
    <h1><?= e($article['title']) ?></h1>
    <?php if ($article['summary'] !== ''): ?><p class="lead"><?= e($article['summary']) ?></p><?php endif; ?>
    <div class="content"><?= nl2br(e($article['content'])) ?></div>
    <div class="actions">
      <a class="button secondary" href="index.php?action=articleForm&id=<?= (int)$article['id'] ?>">Редактировать</a>
      <form method="post" onsubmit="return confirm('Удалить статью без возможности восстановления?')">
        <input type="hidden" name="action" value="delete_article">
        <input type="hidden" name="id" value="<?= (int)$article['id'] ?>">
        <button class="button danger" type="submit">Удалить</button>
      </form>
    </div>
  </article>
<?php endif; ?>
