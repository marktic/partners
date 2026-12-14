<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers;

use Marktic\Partners\Bundle\Admin\Forms\Categories\DetailsForm;
use Marktic\Partners\SiteItems\Actions\Find\GetSiteItemsForCategory;
use Marktic\Partners\Categories\Actions\SiteCategoryList;
use Marktic\Partners\Utility\PartnersModels;

trait CategoriesControllerTrait
{
    use AbstractControllerTrait;
    use Behaviours\HasCategoryEditor;

    public function view()
    {
        parent::view();
        $category = $this->item;
        $site = $category->id_site ? PartnersModels::sites()->findOne($category->id_site) : null;
        $list = $site ? SiteCategoryList::forSite($site)
            : new SiteCategoryList([$category], GetSiteItemsForCategory::for($category)->fetch());
        $this->prepareCategoryEditor($list, (int) $site?->id);
    }

    public function addRedirect($item)
    {
        if ($this->payload()->getFormat() === 'modal') {
            $this->payload()->withFormat('json');
            $this->payload()->with('refresh', true);
            return;
        }

        parent::addRedirect($item);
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
