<?php
declare(strict_types=1);

namespace category;

use category\repository\CategoryRepository;
use Smarty\Smarty;

readonly class CategoryController
{
    public function __construct(private CategoryRepository $categoryRepository, private Smarty $smarty)
    {
    }

    /**
     * @throws \Exception
     */
    public function getCategory(int $id): void
    {
        $category = $this->categoryRepository->getByIdWithArticles($id);

        if (!$category) {
            throw new \Exception('Category not found');
        }

        $this->smarty->assign('category', $category);
        $this->smarty->display('categories/item.tpl');
    }

    /**
     * @throws \Exception
     */
    public function getAllCategories(): void
    {
        $categories = $this->categoryRepository->getAllWithArticlesCount();

        if (!$categories) {
            throw new \Exception('Categories not found');
        }

        $this->smarty->assign('categories', $categories);
        $this->smarty->display('categories/list.tpl');
    }
}
