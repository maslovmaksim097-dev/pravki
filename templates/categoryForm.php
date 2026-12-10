<div class="form-wrap">
  <a class="back-link" href="index.php?action=categories">← К категориям</a>
  <p class="eyebrow">СТРУКТУРА САЙТА</p><h1><?= e($pageTitle) ?></h1>
  <form method="post" class="form-card">
    <input type="hidden" name="action" value="save_category">
    <input type="hidden" name="id" value="<?= (int)($category['id'] ?? 0) ?>">
    <label>Название категории<input name="name" maxlength="255" required value="<?= e($category['name'] ?? '') ?>"></label>
    <label>Описание<textarea name="description" rows="5"><?= e($category['description'] ?? '') ?></textarea></label>
    <div class="form-actions"><a class="button secondary" href="index.php?action=categories">Отмена</a><button class="button" type="submit">Сохранить</button></div>
  </form>
</div>
