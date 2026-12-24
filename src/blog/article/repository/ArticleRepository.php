<?php
declare(strict_types=1);

namespace article\repository;

use article\model\Article;
use category\model\Category;
use shared\connection\Database;

final readonly class ArticleRepository
{
    public function __construct(
        private Database $database,
    ) {
    }

    public function getByIdWithCategories(int $id): ?Article
    {
        $article = $this->database->fetchOne(
            'SELECT id, image, title, description, text, views
             FROM articles
             WHERE id = :id',
            ['id' => $id],
        );

        if ($article === null) {
            return null;
        }

        $categoryRows = $this->database->fetchAll(
            'SELECT c.id, c.name, c.description, c.created_at, c.updated_at
             FROM categories c
             INNER JOIN article_categories ac ON ac.category_id = c.id
             WHERE ac.article_id = :id
             ORDER BY c.id',
            ['id' => $id],
        );

        $categories = array_map(
            static fn(object $row): Category => new Category(
                (int) $row->id,
                $row->name,
                $row->description,
                new \DateTimeImmutable($row->created_at),
                new \DateTimeImmutable($row->updated_at),
            ),
            $categoryRows,
        );

        return new Article(
            (int) $article->id,
            $article->image,
            $article->title,
            $article->description,
            $article->text,
            $categories,
            (int) $article->views,
        );
    }

    public function incrementViews(int $id): bool
    {
        $statement = $this->database->execute(
            'UPDATE articles
             SET views = views + 1
             WHERE id = :id',
            ['id' => $id],
        );

        return $statement->rowCount() > 0;
    }
}
