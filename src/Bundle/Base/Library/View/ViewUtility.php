<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Base\Library\View;

class ViewUtility
{
    public static function registerViewPaths($view, $module = null): void
    {
        $modules = [$module, 'base'];
        foreach ($modules as $moduleName) {
            if ($moduleName === null || $moduleName === '') {
                continue;
            }

            $path = realpath(dirname(__DIR__, 5) . '/resources/views/' . $moduleName);
            if ($path === false) {
                continue;
            }

            $view->addPath($path);
            $view->addPath($path, 'MarkticPartners');
        }
    }
}
