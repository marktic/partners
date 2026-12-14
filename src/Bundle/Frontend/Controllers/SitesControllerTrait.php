<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Frontend\Controllers;

use Marktic\Partners\Bundle\Frontend\Views\SiteRenderer;
use Marktic\Partners\Bundle\Frontend\Views\SitePreviewFormat;

trait SitesControllerTrait
{
    use AbstractControllerTrait;

    public function preview()
    {
        $site = $this->getModelFromRequest();
        $format = SitePreviewFormat::tryFrom($this->getRequest()->query->get('format', 'grid'));
        if ($format === null) {
            $this->dispatchNotFoundResponse();
            return;
        }

        $this->getView()->assign([
            'title' => $site->name . ' · ' . $site->getManager()->getLabel('preview_' . $format->value),
            'content' => SiteRenderer::render($site, $format, $this->getView()),
            'emptyMessage' => $site->getManager()->getMessage('preview_empty'),
        ]);
    }
}
