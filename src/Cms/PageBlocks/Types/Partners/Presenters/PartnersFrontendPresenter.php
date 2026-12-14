<?php

declare(strict_types=1);

namespace Marktic\Partners\Cms\PageBlocks\Types\Partners\Presenters;

use Marktic\Cms\PageBlocks\Types\Base\Presenters\Frontend\ViewFrontendPresenter;
use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Marktic\Partners\Bundle\Frontend\Views\SiteRenderer;
use Marktic\Partners\Partners\Actions\Find\GetPartnersByTenant;

class PartnersFrontendPresenter extends ViewFrontendPresenter
{
    public function render(): string
    {
        $type = $this->getType();
        $siteId = $type->getSiteId();
        if ($siteId !== '') {
            foreach ($type->availableSites() as $site) {
                if ((string) $site->id === $siteId) {
                    return SiteRenderer::render($site, $type->getFormat(), $this->getView());
                }
            }

            return '';
        }

        ViewUtility::registerViewPaths($this->getView(), 'frontend');

        return parent::render();
    }

    protected function generateTemplate(): string
    {
        return $this->getType()->getFormat()->template();
    }

    protected function generateParams(): array
    {
        $tenant = $this->getBlock()->getCmsPage()?->getTenant();

        return ['items' => $tenant ? GetPartnersByTenant::for($tenant)->fetch() : []];
    }
}
