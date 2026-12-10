<?php
declare(strict_types=1);

class Category
{
    public ?int $id = null;
    public string $name = '';
    public string $description = '';

    public static function getById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function getList(): array
    {
        return Database::connection()->query(
            'SELECT c.*, COUNT(a.id) AS articleCount
             FROM categories c
             LEFT JOIN articles a ON a.categoryId = c.id
             GROUP BY c.id
             ORDER BY c.name'
        )->fetchAll();
    }

    public function save(): void
    {
        $pdo = Database::connection();
        if ($this->id !== null) {
            $stmt = $pdo->prepare('UPDATE categories SET name=?, description=? WHERE id=?');
            $stmt->execute([$this->name, $this->description, $this->id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
            $stmt->execute([$this->name, $this->description]);
            $this->id = (int)$pdo->lastInsertId();
        }
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::connection();
        $check = $pdo->prepare('SELECT COUNT(*) FROM articles WHERE categoryId = ?');
        $check->execute([$id]);
        if ((int)$check->fetchColumn() > 0) {
            return false;
        }
        $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        return true;
    }
}
