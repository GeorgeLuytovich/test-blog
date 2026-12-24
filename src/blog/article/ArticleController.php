<?php
declare(strict_types=1);

namespace article;

use article\repository\ArticleRepository;
use Smarty\Smarty;

final readonly class ArticleController
{
    public function __construct(private ArticleRepository $articleRepository, private Smarty $smarty){}

    /**
     * @throws \Exception
     */
    public function getArticle(int $id): void
    {
        $article = $this->articleRepository->getByIdWithCategories($id);

        if (!$article){
            throw new \Exception("Article not found");
        }
        $this->articleRepository->incrementViews($id);

        $this->smarty->assign('article', $article);
        $this->smarty->display('articles/item.tpl');
    }
}