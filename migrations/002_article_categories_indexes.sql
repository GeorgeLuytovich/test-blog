-- Добавляет индекс для ускорения поиска похожих статей
SET @has_idx = (
    SELECT COUNT(*)
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'article_categories'
      AND index_name = 'idx_category_article'
);

SET @add_idx = IF(
    @has_idx = 0,
    'ALTER TABLE article_categories ADD INDEX idx_category_article (category_id, article_id)',
    'SELECT 1'
);

PREPARE stmt FROM @add_idx;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
