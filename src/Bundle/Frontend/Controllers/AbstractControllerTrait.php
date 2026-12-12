<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Frontend\Controllers;

use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Nip\Controllers\Response\ResponsePayload;
use Nip\View\View;

/**
 * @method ResponsePayload payload()
 */
trait AbstractControllerTrait
{
    use \Marktic\Partners\Bundle\Base\Controllers\AbstractControllerTrait;

    protected function registerViewPathsPartners(View $view): void
    {
        ViewUtility::registerViewPaths($view, 'frontend');
    }
}
