<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers;

use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Nip\Controllers\Response\ResponsePayload;
use Nip\View\View;

/**
 * @method ResponsePayload payload()
 */
trait AbstractControllerTrait
{
    use \Marktic\Partners\Bundle\Base\Controllers\AbstractControllerTrait;

    protected function indexPrepareItems($items)
    {
        parent::indexPrepareItems($items);
        $urls = [];
        foreach ($items as $item) {
            $urls[$item->id] = $item->getViewURL();
        }
        $this->getView()->set('itemViewUrls', $urls);

        return $items;
    }

    protected function registerViewPathsPartners(View $view): void
    {
        ViewUtility::registerViewPaths($view, 'admin');
    }
}
