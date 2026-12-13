<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Forms\Categories;

use Marktic\Partners\Bundle\Base\Forms\FormModel;
use Marktic\Partners\Sites\Models\Site;
use Marktic\Partners\Utility\PartnersModels;

class DetailsForm extends FormModel
{
    public function initialize()
    {
        parent::initialize();

        $this->setAttrib('id', 'mkt-partners-category-form');

        $this->addInput('name', $this->getModelLabel('name'), true);
        $this->addNumber('pos', $this->getModelLabel('pos'), true);
        $this->getElement('pos')->setValue(0);
        $this->addSelect('id_site', $this->getModelLabel('id_site'));
        $this->getElement('id_site')->addOptions($this->siteOptions());

        $this->addButton('save', $this->getModelMessage('submit'));
    }

    protected function siteOptions(): array
    {
        $sites = PartnersModels::sites()->newQuery()->orderBy('name')->all();
        $options = ['' => ''];

        /** @var Site $site */
        foreach ($sites as $site) {
            $options[(string) $site->id] = (string) $site->name;
        }

        return $options;
    }
}
