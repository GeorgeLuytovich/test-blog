<?php
declare(strict_types=1);

namespace article\model;

use category\model\Category;
use shared\type\ArrayType;

class Article
{
    public function __construct(
        private readonly int $id,
        private readonly string $image,
        private readonly string $title,
        private readonly string $description,
        private readonly string $text,
        #[ArrayType(Category::class)]
        private readonly array $categories,
        private readonly int $views,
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