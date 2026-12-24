<?php
declare(strict_types=1);

namespace shared\type;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::TARGET_PARAMETER)]
final readonly class ArrayType
{
    public function __construct(
        public string $type,
    ) {
    }
}