<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers\Behaviours;

use Marktic\Partners\Categories\Actions\SiteCategoryList;
use Marktic\Partners\Utility\PartnersModels;

trait HasCategoryEditor
{
    protected function prepareCategoryEditor(SiteCategoryList $list, ?int $siteId): void
    {
        $categories = PartnersModels::categories();
        $items = PartnersModels::siteItems();
        $partners = $list->partners();
        $groups = [];
        foreach ($list->categories as $category) {
            $cards = [];
            foreach ($list->byCategory[$category->id] as $item) {
                $partner = $partners[$item->id_partner] ?? null;
                $cards[] = [
                    'id' => $item->id,
                    'label' => $item->label,
                    'editUrl' => $item->getEditURL(),
                    'partnerUrl' => $partner?->getViewURL(),
                    'partnerName' => $partner?->label ?: $partner?->name,
                    'logo' => $partner?->getLogoUrl(),
                ];
            }
            $groups[] = [
                'id' => $category->id,
                'name' => $category->name,
                'viewUrl' => $category->getViewURL(),
                'editUrl' => $category->getEditURL(),
                'addUrl' => $siteId
                    ? $items->compileURL('pick', ['id_site' => $siteId, 'id_category' => $category->id])
                    : $items->compileURL('add', ['id_category' => $category->id]),
                'cards' => $cards,
            ];
        }

        $this->getView()->set('editUrl', $this->item->getEditURL());
        $this->getView()->set('categoryEditor', [
            'groups' => $groups,
            'sortUrl' => $siteId ? PartnersModels::sites()->compileURL('sort', ['id' => $siteId]) : '',
            'addUrl' => $siteId ? $categories->compileURL('add', ['id_site' => $siteId]) : '',
            'title' => $categories->getLabel('title'),
            'addCategory' => $categories->getLabel('add'),
            'emptyCategories' => $categories->getMessage('dnx'),
            'sortError' => $categories->getMessage('sort_error'),
            'addItem' => $items->getLabel($siteId ? 'add_partners' : 'add'),
            'emptyItems' => $items->getMessage('dnx'),
        ]);
    }
}
