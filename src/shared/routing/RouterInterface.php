<?php
declare(strict_types=1);


namespace shared\routing;

interface RouterInterface
{
    /**
     * @throws \InvalidArgumentException
     */
    public function getRoute(string $path): callable;
}
