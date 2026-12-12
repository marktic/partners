<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers;

use Marktic\Partners\Bundle\Admin\Forms\SiteItems\DetailsForm;

trait SiteItemsControllerTrait
{
    use AbstractControllerTrait;

    protected function indexPrepareItems($items)
    {
        parent::indexPrepareItems($items);

        $items->loadRelation('partner');
        $items->loadRelation('site');
        $items->loadRelation('category');

        return $items;
    }

    protected function getModelFormClass($model, $action = null): string
    {
        return DetailsForm::class;
    }
}
