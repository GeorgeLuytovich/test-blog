<?php
declare(strict_types=1);

namespace article\service;

use article\repository\ArticleRepository;

final readonly class ArticleViewService
{
    private const string COOKIE_NAME = 'viewed_articles';
    private const int COOKIE_TTL = 86400 * 30;
    private const int MAX_ITEMS = 200;

    public function __construct(private ArticleRepository $articleRepository)
    {
    }

    public function registerView(int $articleId): void
    {
        $viewed = $this->getViewedArticles();

        if (in_array($articleId, $viewed, true)) {
            return;
        }

        $this->articleRepository->incrementViews($articleId);

        $viewed[] = $articleId;

        // храним только последние записи, что бы не превысить допустимый размер куки
        $viewed = array_slice($viewed, -self::MAX_ITEMS);

        setcookie(self::COOKIE_NAME, implode(',', $viewed), [
            'expires'  => time() + self::COOKIE_TTL,
            'path'     => '/',
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /** @return int[] */
    private function getViewedArticles(): array
    {
        $cookie = $_COOKIE[self::COOKIE_NAME] ?? '';

        if (!is_string($cookie) || $cookie === '') {
            return [];
        }

        // приводим значения к int что бы исключить возможные проблемы при ручном редактировании куки пользователем
        return array_map('intval', explode(',', $cookie));
    }
}
