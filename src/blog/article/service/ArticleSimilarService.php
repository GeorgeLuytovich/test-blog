<?php
declare(strict_types=1);


namespace article\service;

use article\repository\ArticleRepository;

class ArticleSimilarService
{
    private const int MAX_SIMILAR_ITEMS = 3;
    public function __construct(private readonly ArticleRepository $articleRepository)
    {
    }

    public function getSimilarArticles(int $articleId): array
    {
        // TODO: добавить кеширование, так как похожесть будет меняться редко
        return $this->articleRepository->getSimilarArticles($articleId, self::MAX_SIMILAR_ITEMS);
    }
}
