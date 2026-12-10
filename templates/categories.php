<div class="section-heading">
  <div><p class="eyebrow">ТЕМАТИКИ</p><h1>Категории</h1></div>
  <a class="button" href="index.php?action=categoryForm">＋ Новая категория</a>
</div>
<?php if (!$categories): ?><div class="empty"><h3>Категорий пока нет</h3><p>Создайте первую категорию.</p></div><?php else: ?>
<div class="category-grid">
<?php foreach ($categories as $cat): ?>
  <section class="category-card">
    <div class="category-count"><?= (int)$cat['articleCount'] ?> статей</div>
    <h3><a href="index.php?action=archive&id=<?= (int)$cat['id'] ?>"><?= e($cat['name']) ?></a></h3>
    <p><?= e($cat['description']) ?></p>
    <div class="actions">
      <a class="button small secondary" href="index.php?action=categoryForm&id=<?= (int)$cat['id'] ?>">Изменить</a>
      <form method="post" onsubmit="return confirm('Удалить категорию? Удаление возможно только если в ней нет статей.')">
        <input type="hidden" name="action" value="delete_category">
        <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
        <button class="button small danger" type="submit">Удалить</button>
      </form>
    </div>
  </section>
<?php endforeach; ?>
</div>
<?php endif; ?>
