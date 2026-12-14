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
    use AbstractControllerTrait {
        indexPrepareItems as private prepareIndexLinks;
    }
    use HasTenantControllerTrait;

    protected function indexPrepareItems($items)
    {
        $this->prepareIndexLinks($items);
        $logos = [];
        foreach ($items as $item) {
            $logos[$item->id] = $item->getLogoUrl();
        }
        $this->getView()->set('itemLogoUrls', $logos);

        return $items;
    }

    public function view()
    {
        parent::view();
        $this->getView()->set('editUrl', $this->item->getEditURL());
        $this->getView()->set('uploadURL', $this->item->compileURL('AsyncUploadGallery'));
        MediaModule::initAssets();
    }

    protected function getModelFormClass($model, $action = null): string
    {
        return DetailsForm::class;
    }
}
