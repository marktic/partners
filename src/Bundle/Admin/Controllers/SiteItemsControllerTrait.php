<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers;

use Marktic\Partners\Bundle\Admin\Forms\SiteItems\DetailsForm;
use Marktic\Partners\Utility\PartnersModels;

trait SiteItemsControllerTrait
{
    use AbstractControllerTrait {
        indexPrepareItems as private prepareIndexLinks;
    }

    public function view()
    {
        parent::view();
        $this->getView()->set('editUrl', $this->item->getEditURL());
    }

    public function addNewModel()
    {
        $record = parent::addNewModel();
        $siteId = $this->getRequest()->get('id_site');
        $categoryId = $this->getRequest()->get('id_category');

        if (is_numeric($siteId) && (int) $siteId > 0) {
            $record->id_site = (int) $siteId;
        }

        if (is_numeric($categoryId) && (int) $categoryId > 0) {
            $category = PartnersModels::categories()->findOne((int) $categoryId);
            if ($category) {
                $record->id_category = (int) $category->id;
                if ($category->id_site) {
                    $record->id_site = (int) $category->id_site;
                }
            }
        }

        return $record;
    }

    protected function indexPrepareItems($items)
    {
        $this->prepareIndexLinks($items);

        $items->loadRelation('partner');
        $items->loadRelation('site');
        $items->loadRelation('category');

        return $items;
    }

    protected function newIndexQuery()
    {
        $query = parent::newIndexQuery();
        $query->order('pos', 'id');

        return $query;
    }

    protected function getModelFormClass($model, $action = null): string
    {
        return DetailsForm::class;
    }
}
