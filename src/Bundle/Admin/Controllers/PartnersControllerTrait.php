<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers;

use ByTIC\MediaLibraryModule\MediaModule;
use Marktic\Partners\Bundle\Admin\Forms\Partners\DetailsForm;
use Marktic\Partners\Bundle\Admin\Controllers\Behaviours\HasTenantControllerTrait;
use Nip\Controllers\Response\ResponsePayload;

/**
 * @method ResponsePayload payload()
 */
trait PartnersControllerTrait
{
    use AbstractControllerTrait;
    use HasTenantControllerTrait;

    public function view()
    {
        parent::view();
        MediaModule::initAssets();
    }

    protected function getModelFormClass($model, $action = null): string
    {
        return DetailsForm::class;
    }
}
