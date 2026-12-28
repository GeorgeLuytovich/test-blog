<?php
declare(strict_types=1);

namespace shared\routing;

use article\ArticleController;
use category\CategoryController;

final readonly class StaticRouter implements RouterInterface
{
    public function __construct(
        private ArticleController $articleController,
        private CategoryController $categoryController,
    ) {
    }

    /**
     * @throws \InvalidArgumentException
     * @throws \Exception
     */
    public function getRoute(string $path): callable
    {
        $segments = explode('/', trim((string) parse_url($path, PHP_URL_PATH), '/'));
        $resource = $segments[0] ?? '';
        $id = $segments[1] ?? null;

        // Root path shows the category list
        if ($resource === '') {
            return $this->categoryController->getAllCategories(...);
        }

        return match ($resource) {
            'articles' => $this->articleRoute($id),
            'categories' => $this->categoryRoute($id),
            default => throw new \InvalidArgumentException(sprintf('Route not found: %s', $path)),
        };
    }

    /**
     * @throws \Exception
     */
    private function articleRoute(?string $id): callable
    {
        $articleId = $this->parseId($id);

        return fn() => $this->articleController->getArticle($articleId);
    }

    private function categoryRoute(?string $id): callable
    {
        if ($id === null) {
            return $this->categoryController->getAllCategories(...);
        }

        $categoryId = $this->parseId($id);

        return fn() => $this->categoryController->getCategory($categoryId);
    }

    private function parseId(?string $id): int
    {
        if ($id === null || preg_match('/^\d+$/', $id) !== 1) {
            throw new \InvalidArgumentException('Invalid or missing id');
        }

        return (int) $id;
    }
}
