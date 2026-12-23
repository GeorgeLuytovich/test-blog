<?php
declare(strict_types=1);

namespace shared\container;

use DI\ContainerBuilder;
use Psr\Container\ContainerInterface;
use shared\connection\Database;

final class ContainerFactory
{
    public static function create(): ContainerInterface
    {
        $builder = new ContainerBuilder();

        $builder->addDefinitions([
            Database::class => static fn(): Database => new Database(
                self::env('DB_HOST', 'mysql'),
                (int) self::env('DB_PORT', '3306'),
                self::env('DB_USER', 'blog_user'),
                self::env('DB_PASSWORD', 'blog_password'),
                self::env('DB_NAME', 'blog'),
            ),
        ]);

        return $builder->build();
    }

    private static function env(string $key, string $default): string
    {
        $value = getenv($key);

        return $value === false || $value === '' ? $default : $value;
    }
}
