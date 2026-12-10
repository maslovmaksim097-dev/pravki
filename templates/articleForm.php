<div class="form-wrap">
  <a class="back-link" href="index.php">← На главную</a>
  <p class="eyebrow">ПУБЛИКАЦИЯ</p><h1><?= e($pageTitle) ?></h1>
  <?php if (!$categories): ?>
    <div class="notice error">Сначала создайте категорию.</div>
    <a class="button" href="index.php?action=categoryForm">Создать категорию</a>
  <?php else: ?>
  <form method="post" class="form-card">
    <input type="hidden" name="action" value="save_article">
    <input type="hidden" name="id" value="<?= (int)($article['id'] ?? 0) ?>">
    <label>Заголовок<input name="title" maxlength="255" required value="<?= e($article['title'] ?? '') ?>"></label>
    <label>Дата публикации<input type="date" name="publicationDate" required value="<?= e($article['publicationDate'] ?? date('Y-m-d')) ?>"></label>
    <label>Категория<select name="categoryId" required><option value="">Выберите категорию</option>
      <?php foreach ($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (int)($article['categoryId'] ?? 0)===(int)$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option><?php endforeach; ?>
    </select></label>
    <label>Краткое описание<textarea name="summary" rows="3"><?= e($article['summary'] ?? '') ?></textarea></label>
    <label>Текст статьи<textarea name="content" rows="14" required><?= e($article['content'] ?? '') ?></textarea></label>
    <div class="form-actions"><a class="button secondary" href="index.php">Отмена</a><button class="button" type="submit">Сохранить</button></div>
  </form>
  <?php endif; ?>
</div>
