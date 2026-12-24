<?php
declare(strict_types=1);

namespace category\repository;

use article\model\Article;
use category\model\Category;
use shared\connection\Database;

final readonly class CategoryRepository
{
    public function __construct(
        private Database $database,
    ) {
    }

    /**
     * @return Category[]
     */
    public function getAllWithArticlesCount(): array
    {
        $rows = $this->database->fetchAll(
            'SELECT c.id, c.name, c.description, c.created_at, c.updated_at,
                    COUNT(ac.article_id) AS articles_count
             FROM categories c
             LEFT JOIN article_categories ac ON ac.category_id = c.id
             GROUP BY c.id,
             ORDER BY c.id',
        );

        return array_map(
            static fn(object $row): Category => new Category(
                (int) $row->id,
                $row->name,
                $row->description,
                new \DateTimeImmutable($row->created_at),
                new \DateTimeImmutable($row->updated_at),
                [],
                (int) $row->articles_count,
            ),
            $rows,
        );
    }

    public function getByIdWithArticles(int $id): ?Category
    {
        $category = $this->database->fetchOne(
            'SELECT id, name, description, created_at, updated_at
             FROM categories
             WHERE id = :id',
            ['id' => $id],
        );

        if ($category === null) {
            return null;
        }

        $articleRows = $this->database->fetchAll(
            'SELECT a.id, a.image, a.title, a.description, a.text, a.views
             FROM articles a
             INNER JOIN article_categories ac ON ac.article_id = a.id
             WHERE ac.category_id = :id
             ORDER BY a.created_at DESC',
            ['id' => $id],
        );

        $articles = array_map(
            static fn(object $row): Article => new Article(
                (int) $row->id,
                $row->image,
                $row->title,
                $row->description,
                $row->text,
                [],
                (int) $row->views,
            ),
            $articleRows,
        );

        return new Category(
            (int) $category->id,
            $category->name,
            $category->description,
            new \DateTimeImmutable($category->created_at),
            new \DateTimeImmutable($category->updated_at),
            $articles,
            count($articles),
        );
    }
}
