<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers;

use Marktic\Partners\Bundle\Admin\Forms\Sites\DetailsForm;
use Marktic\Partners\Bundle\Admin\Controllers\Behaviours\HasTenantControllerTrait;
use Marktic\Partners\Categories\Actions\SiteCategoryList;
use Marktic\Partners\Utility\PartnersModels;

trait SitesControllerTrait
{
    use AbstractControllerTrait;
    use Behaviours\HasCategoryEditor;
    use HasTenantControllerTrait;

    public function view()
    {
        parent::view();
        $this->prepareCategoryEditor(SiteCategoryList::forSite($this->item), (int) $this->item->id);
    }

    public function sort()
    {
        $request = $this->getRequest();
        $this->payload()->withFormat('json');
        $this->payload()->with('saved', false);
        if (!$request->isMethod('POST') || !$request->isXmlHttpRequest()) {
            return;
        }

        $order = json_decode($request->request->get('order', ''), true);
        if (is_array($order)) {
            $list = SiteCategoryList::forSite($this->getModelFromRequest());
            $this->payload()->with('saved', $list->saveOrder($order, PartnersModels::categories()->getDB()));
        }
    }

    protected function getModelFormClass($model, $action = null): string
    {
        return DetailsForm::class;
    }
}
