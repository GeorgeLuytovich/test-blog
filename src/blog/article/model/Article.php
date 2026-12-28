<?php
declare(strict_types=1);

namespace article\model;

use category\model\Category;
use shared\type\ArrayType;

readonly class Article
{
    public function __construct(
        private int                $id,
        private string             $image,
        private string             $title,
        private string             $description,
        private \DateTimeImmutable $createdAt,
        private ?string            $text = null,
        #[ArrayType(Category::class)]
        private array              $categories = [],
        private int                $views = 0,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }
    
    public function getImage(): string
    {
        return $this->image;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function getViews(): int
    {
        return $this->views;
    }
}