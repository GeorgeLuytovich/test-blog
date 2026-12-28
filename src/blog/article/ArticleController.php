<?php
declare(strict_types=1);

namespace article;

use article\repository\ArticleRepository;
use article\service\ArticleSimilarService;
use article\service\ArticleViewService;
use Smarty\Smarty;

final readonly class ArticleController
{
    public function __construct(
        private ArticleRepository $articleRepository,
        private ArticleViewService $articleViewService,
        private ArticleSimilarService $articleSimilarService,
        private Smarty $smarty,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function getArticle(int $id): void
    {
        $article = $this->articleRepository->getByIdWithCategories($id);

        if (!$article){
            throw new \Exception("Article not found");
        }

        $this->articleViewService->registerView($id);

        $this->smarty->assign('article', $article);
        $this->smarty->assign('similar_articles', $this->articleSimilarService->getSimilarArticles($id));
        $this->smarty->display('articles/item.tpl');
    }
}