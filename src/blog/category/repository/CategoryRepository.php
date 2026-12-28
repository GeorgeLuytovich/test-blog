<?php
declare(strict_types=1);

namespace category\repository;

use article\model\Article;
use category\model\Category;
use shared\connection\Database;

final readonly class CategoryRepository
{
    private const int ARTICLES_PER_CATEGORY = 3;

    public function __construct(
        private Database $database,
    ) {
    }

    /**
     * @return Category[]
     * @throws \DateMalformedStringException
     */
    public function getAllWithArticlesCount(): array
    {
        $rows = $this->database->fetchAll(
            'SELECT category_id, category_name, category_description, category_created_at,
                    category_updated_at, articles_count, id, image, title, description, views, created_at
             FROM (
                 SELECT c.id AS category_id,
                        c.name AS category_name,
                        c.description AS category_description,
                        c.created_at AS category_created_at,
                        c.updated_at AS category_updated_at,
                        a.id, a.image, a.title, a.description, a.views, a.created_at,
                        COUNT(a.id) OVER (PARTITION BY c.id) AS articles_count,
                        ROW_NUMBER() OVER (PARTITION BY c.id ORDER BY a.created_at DESC, a.id DESC) AS rn
                 FROM categories c
                 LEFT JOIN article_categories ac ON ac.category_id = c.id
                 LEFT JOIN articles a ON a.id = ac.article_id
             ) ranked
             WHERE rn <= :limit
             AND articles_count > 0
             ORDER BY category_id, rn',
            ['limit' => self::ARTICLES_PER_CATEGORY],
        );

        $categoryData = [];
        $articlesByCategory = [];

        foreach ($rows as $row) {
            $categoryId = (int) $row->category_id;

            $categoryData[$categoryId] ??= [
                'name' => $row->category_name,
                'description' => $row->category_description,
                'createdAt' => new \DateTimeImmutable($row->category_created_at),
                'updatedAt' => new \DateTimeImmutable($row->category_updated_at),
                'articlesCount' => (int) $row->articles_count,
            ];

            $articlesByCategory[$categoryId][] = $this->mapArticle($row);
        }

        $categories = [];

        foreach ($categoryData as $categoryId => $data) {
            $categories[] = new Category(
                $categoryId,
                $data['name'],
                $data['description'],
                $data['createdAt'],
                $data['updatedAt'],
                $articlesByCategory[$categoryId] ?? [],
                $data['articlesCount'],
            );
        }

        return $categories;
    }

    private function mapArticle(object $row): Article
    {
        return new Article(
            (int) $row->id,
            $row->image,
            $row->title,
            $row->description,
            new \DateTimeImmutable($row->created_at),
            null,
            [],
            (int) $row->views,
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
            'SELECT a.id, a.image, a.title, a.description, a.views, a.created_at
             FROM articles a
             INNER JOIN article_categories ac ON ac.article_id = a.id
             WHERE ac.category_id = :id
             ORDER BY a.created_at DESC',
            ['id' => $id],
        );

        $articles = array_map($this->mapArticle(...), $articleRows);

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
