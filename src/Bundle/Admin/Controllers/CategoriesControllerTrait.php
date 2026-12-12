<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers;

use Marktic\Partners\Bundle\Admin\Forms\Categories\DetailsForm;

trait CategoriesControllerTrait
{
    use AbstractControllerTrait;

    protected function getModelFormClass($model, $action = null): string
    {
        return DetailsForm::class;
    }
}
