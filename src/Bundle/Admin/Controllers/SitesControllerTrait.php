<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers;

use Marktic\Partners\Bundle\Admin\Forms\Sites\DetailsForm;
use Marktic\Partners\Bundle\Admin\Controllers\Behaviours\HasTenantControllerTrait;
use Marktic\Partners\Categories\Actions\Find\GetCategoriesForSite;

trait SitesControllerTrait
{
    use AbstractControllerTrait;
    use HasTenantControllerTrait;

    public function view()
    {
        parent::view();

        $site = $this->item;
        $categories = GetCategoriesForSite::for($site)->fetch();

        $this->payload()->with('categories', $categories);
    }

    protected function getModelFormClass($model, $action = null): string
    {
        return DetailsForm::class;
    }
}
