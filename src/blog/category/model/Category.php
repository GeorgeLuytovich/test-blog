<?php
declare(strict_types=1);


namespace category\model;

use article\model\Article;
use shared\type\ArrayType;

readonly class Category
{
    public function __construct(
        private int                $id,
        private string             $name,
        private string             $description,
        private \DateTimeImmutable $createdAt,
        private \DateTimeImmutable $updatedAt,
        #[ArrayType(Article::class)]
        private array              $articles = [],
        private int                $articlesCount = 0,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getArticles(): array
    {
        return $this->articles;
    }

    public function getArticlesCount(): int
    {
        return $this->articlesCount;
    }
}
