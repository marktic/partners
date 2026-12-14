<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Frontend\Views;

use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Marktic\Partners\Categories\Actions\SiteCategoryList;
use Marktic\Partners\Partners\Models\Partner;
use Marktic\Partners\Sites\Models\Site;
use Nip\View\View;

final class SiteRenderer
{
    public static function render(
        Site $site,
        SitePreviewFormat $format = SitePreviewFormat::Grid,
        ?View $view = null,
    ): string {
        $list = SiteCategoryList::forSite($site);
        if (!$list->items) {
            return '';
        }

        return self::renderListing($list, $list->partners(), $format, $view);
    }

    /** @param array<int, Partner> $partners Partners indexed by ID. */
    public static function renderListing(
        SiteCategoryList $list,
        array $partners,
        SitePreviewFormat $format = SitePreviewFormat::Grid,
        ?View $view = null,
    ): string {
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

        if (!$groups) {
            return '';
        }

        $view ??= new View();
        ViewUtility::registerViewPaths($view, 'frontend');

        return $view->render('MarkticPartners::/mkt_partners-sites/groups', [
            'groups' => $groups,
            'template' => $format->template(),
        ]);
    }
}
