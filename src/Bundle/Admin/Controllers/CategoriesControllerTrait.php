<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers;

use Marktic\Partners\Bundle\Admin\Forms\Categories\DetailsForm;
use Marktic\Partners\SiteItems\Actions\Find\GetSiteItemsForCategory;
use Marktic\Partners\Utility\PartnersModels;

trait CategoriesControllerTrait
{
    use AbstractControllerTrait;

    public function view()
    {
        parent::view();

        $category = $this->item;
        $siteItems = GetSiteItemsForCategory::for($category)->fetch();

        $addParams = ['id_category' => $category->id];
        if ($category->id_site) {
            $addParams['id_site'] = $category->id_site;
        }

        $this->payload()->with('siteItems', $siteItems);
        $this->payload()->with('addSiteItemUrl', PartnersModels::siteItems()->compileURL('Add', $addParams));
    }

    public function addNewModel()
    {
        $record = parent::addNewModel();
        $siteId = $this->getRequest()->get('id_site');

        if (is_numeric($siteId) && (int) $siteId > 0) {
            $record->id_site = (int) $siteId;
        }

        return $record;
    }

    protected function newIndexQuery()
    {
        $query = parent::newIndexQuery();
        $query->order('pos', 'name');

        return $query;
    }

    protected function getModelFormClass($model, $action = null): string
    {
        return DetailsForm::class;
    }
}
