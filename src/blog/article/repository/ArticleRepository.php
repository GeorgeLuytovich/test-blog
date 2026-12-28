<?php
declare(strict_types=1);

namespace article\repository;

use article\model\Article;
use category\model\Category;
use shared\connection\Database;
use shared\type\ArrayType;

final readonly class ArticleRepository
{
    public function __construct(
        private Database $database,
    ) {
    }

    public function getByIdWithCategories(int $id): ?Article
    {
        $article = $this->database->fetchOne(
            'SELECT id, image, title, description, text, views, created_at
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
            new \DateTimeImmutable($article->created_at),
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

    #[ArrayType(Article::class)]
    public function getSimilarArticles(int $id, int $limit = 3): array
    {
        $rows = $this->database->fetchAll(
            'SELECT a.id, a.image, a.title, a.description, a.views, a.created_at, s.shared_categories
            FROM (
                SELECT ac_other.article_id, COUNT(*) AS shared_categories
                FROM article_categories ac_source
                INNER JOIN article_categories ac_other
                        ON ac_other.category_id = ac_source.category_id
                       AND ac_other.article_id <> ac_source.article_id
                WHERE ac_source.article_id = :id
                GROUP BY ac_other.article_id
            ) s
            INNER JOIN articles a ON a.id = s.article_id
            ORDER BY s.shared_categories DESC, a.created_at DESC, a.id DESC
            LIMIT :limit',
            [
                'id' => $id,
                'limit' => max(0, $limit),
            ],
        );

        return array_map($this->mapArticle(...), $rows);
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
}
