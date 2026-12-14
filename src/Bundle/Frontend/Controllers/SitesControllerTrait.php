<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Frontend\Controllers;

use Marktic\Partners\Bundle\Frontend\Views\PreviewPartner;
use Marktic\Partners\Bundle\Frontend\Views\SitePreviewFormat;
use Marktic\Partners\Categories\Actions\SiteCategoryList;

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

        $list = SiteCategoryList::forSite($site);
        $partners = $list->partners();
        $groups = [];
        foreach ($list->categories as $category) {
            $items = [];
            foreach ($list->byCategory[$category->id] as $placement) {
                $partner = $partners[$placement->id_partner] ?? null;
                if (!$partner) {
                    continue;
                }
                $item = new PreviewPartner($partner, $placement->label);
                if ($format->requiresLogo() && !$item->getLogoUrl()) {
                    continue;
                }
                $items[] = $item;
            }
            if ($items) {
                $groups[] = ['name' => $category->name, 'items' => $items];
            }
        }

        $this->getView()->assign([
            'title' => $site->name . ' · ' . $site->getManager()->getLabel('preview_' . $format->value),
            'groups' => $groups,
            'template' => $format->template(),
            'emptyMessage' => $site->getManager()->getMessage('preview_empty'),
        ]);
    }
}
