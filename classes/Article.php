<?php
declare(strict_types=1);

class Article
{
    public ?int $id = null;
    public string $publicationDate = '';
    public int $categoryId = 0;
    public string $title = '';
    public string $summary = '';
    public string $content = '';

    public static function getById(int $id): ?array
    {
        $sql = 'SELECT a.*, c.name AS categoryName
                FROM articles a
                LEFT JOIN categories c ON c.id = a.categoryId
                WHERE a.id = ?';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function getList(?int $categoryId = null, int $limit = 1000): array
    {
        $limit = max(1, min($limit, 5000));
        if ($categoryId !== null) {
            $stmt = Database::connection()->prepare(
                'SELECT a.*, c.name AS categoryName
                 FROM articles a LEFT JOIN categories c ON c.id = a.categoryId
                 WHERE a.categoryId = ?
                 ORDER BY a.publicationDate DESC, a.id DESC LIMIT ' . $limit
            );
            $stmt->execute([$categoryId]);
        } else {
            $stmt = Database::connection()->query(
                'SELECT a.*, c.name AS categoryName
                 FROM articles a LEFT JOIN categories c ON c.id = a.categoryId
                 ORDER BY a.publicationDate DESC, a.id DESC LIMIT ' . $limit
            );
        }
        return $stmt->fetchAll();
    }

    public function save(): void
    {
        $pdo = Database::connection();
        if ($this->id !== null) {
            $stmt = $pdo->prepare(
                'UPDATE articles
                 SET publicationDate=?, categoryId=?, title=?, summary=?, content=?
                 WHERE id=?'
            );
            $stmt->execute([
                $this->publicationDate, $this->categoryId, $this->title,
                $this->summary, $this->content, $this->id
            ]);
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO articles (publicationDate, categoryId, title, summary, content)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $this->publicationDate, $this->categoryId, $this->title,
                $this->summary, $this->content
            ]);
            $this->id = (int)$pdo->lastInsertId();
        }
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM articles WHERE id = ?');
        $stmt->execute([$id]);
    }
}
