<?php

declare(strict_types=1);

namespace Marktic\Partners\Cms\PageBlocks\Types\Partners\Presenters;

use Marktic\Cms\PageBlocks\Types\Base\Presenters\AdminForm\AbstractFormPresenter;
use Marktic\Partners\Bundle\Frontend\Views\SitePreviewFormat;
use Marktic\Partners\Cms\PageBlocks\Types\Partners\Partners;

class PartnersFormPresenter extends AbstractFormPresenter
{
    public function initialize(): void
    {
        $sites = ['' => 'All partners'];
        foreach ($this->getType()->availableSites() as $site) {
            $sites[$site->id] = $site->name;
        }
        $this->form->addSelect(Partners::SITE, 'Partner site', false);
        $this->form->getElement(Partners::SITE)->addOptions($sites);

        $options = [];
        foreach (SitePreviewFormat::cases() as $format) {
            $options[$format->value] = ucfirst($format->value);
        }
        $this->form->addSelect(Partners::FORMAT, 'Layout', true);
        $this->form->getElement(Partners::FORMAT)->addOptions($options);
    }

    public function getDataFromModel(): void
    {
        $this->form->getElement(Partners::SITE)->setValue($this->getType()->getSiteId());
        $this->form->getElement(Partners::FORMAT)->setValue($this->getType()->getFormat()->value);
    }

    public function saveToModel(): void
    {
        foreach ([Partners::SITE, Partners::FORMAT] as $key) {
            $this->getModel()->getMetadata()->set($key, $this->form->getElement($key)->getValue());
        }
    }
}
