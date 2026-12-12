<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Base\Controllers;

use ByTIC\Controllers\Behaviors\HasForms;
use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Nip\Controllers\Response\ResponsePayload;
use Nip\View\View;

/**
 * @method ResponsePayload payload()
 */
trait AbstractControllerTrait
{
    use \Nip\Controllers\Traits\AbstractControllerTrait;
    use HasForms;

    public function registerViewPaths(View $view): void
    {
        parent::registerViewPaths($view);
        $this->registerViewPathsPartners($view);
    }

    protected function registerViewPathsPartners(View $view): void
    {
        ViewUtility::registerViewPaths($view);
    }
}
