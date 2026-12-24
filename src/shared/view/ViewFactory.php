<?php
declare(strict_types=1);

namespace shared\view;

use Smarty\Smarty;

final class ViewFactory
{
    public static function create(): Smarty
    {
        $smarty = new Smarty();

        $smarty->caching = false;
        $smarty->setTemplateDir('/var/www/templates');
        $smarty->setCompileDir('/var/www/templates_c');
        $smarty->setCacheDir('/var/www/cache');

        return $smarty;
    }
}