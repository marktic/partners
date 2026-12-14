<?php

declare(strict_types=1);

namespace Marktic\Partners\Cms\PageBlocks\Types\Partners;

use Marktic\Cms\PageBlocks\Types\AbstractType;
use Marktic\Partners\Bundle\Frontend\Views\SitePreviewFormat;
use Marktic\Partners\Cms\PageBlocks\Types\Partners\Presenters\PartnersFormPresenter;
use Marktic\Partners\Cms\PageBlocks\Types\Partners\Presenters\PartnersFrontendPresenter;
use Marktic\Partners\Sites\Actions\Find\GetSitesByTenant;
use Marktic\Partners\Sites\Models\Site;

class Partners extends AbstractType
{
    public const TYPES_DIR = __DIR__ . '/..';
    public const NAMESPACE = 'Marktic\\Partners\\Cms\\PageBlocks\\Types';

    public const NAME = 'partners';
    public const SITE = 'partners_site_id';
    public const FORMAT = 'partners_format';

    public function getName(): string
    {
        return self::NAME;
    }

    public function getDefaultLabel(): string
    {
        return 'Partners';
    }

    public function getSiteId(): string
    {
        return (string) $this->getItem()->getMetadata()->get(self::SITE, '');
    }

    /** @return iterable<Site> */
    public function availableSites(): iterable
    {
        $tenant = $this->getItem()->getCmsPage()?->getTenant();

        return $tenant ? GetSitesByTenant::for($tenant)->fetch() : [];
    }

    public function getFormat(): SitePreviewFormat
    {
        $value = $this->getItem()->getMetadata()->get(self::FORMAT);

        return SitePreviewFormat::tryFrom(is_string($value) ? $value : '') ?? SitePreviewFormat::Grid;
    }

    protected function getAdminFormPresenterClass(): string
    {
        return PartnersFormPresenter::class;
    }

    protected function getFrontendPresenterClass(): string
    {
        return PartnersFrontendPresenter::class;
    }
}
