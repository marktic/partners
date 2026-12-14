<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers;

use Marktic\Partners\Bundle\Admin\Forms\SiteItems\DetailsForm;
use Marktic\Partners\SiteItems\Actions\CategoryPartnerPicker;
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

    public function pick()
    {
        $request = $this->getRequest();
        $site = $this->checkForeignModelFromRequest(PartnersModels::sites()->getController(), ['id_site', 'id']);
        $category = PartnersModels::categories()->findOneByParams([
            'where' => [['id_site = ?', $site->id], ['id = ?', $request->query->getInt('id_category')]],
        ]);
        if (!$category) {
            $this->dispatchNotFoundResponse();
            return;
        }

        $picker = CategoryPartnerPicker::forSite($site, $category);
        $items = $this->getModelManager();
        $error = null;
        if ($request->isMethod('POST')) {
            if ($request->isXmlHttpRequest() && $picker->add($request->request->all('partners'), $items)) {
                $this->payload()->withFormat('json');
                $this->payload()->with('refresh', true);
                return;
            }
            $error = $items->getMessage('select_partners');
        }

        $this->payload()->withFormat('modal');
        $this->payload()->with([
            'categoryName' => $category->name,
            'options' => $picker->options(),
            'submitUrl' => $items->compileURL('pick', ['id_site' => $site->id, 'id_category' => $category->id]),
            'submitLabel' => $items->getLabel('submit_partners'),
            'emptyMessage' => $items->getMessage('no_partners'),
            'error' => $error,
        ]);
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
