<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Forms\SiteItems;

use Marktic\Partners\Bundle\Base\Forms\FormModel;
use Marktic\Partners\Categories\Models\Category;
use Marktic\Partners\Partners\Models\Partner;
use Marktic\Partners\Sites\Models\Site;
use Marktic\Partners\Utility\PartnersModels;

class DetailsForm extends FormModel
{
    public function initialize()
    {
        parent::initialize();

        $this->setAttrib('id', 'mkt-partners-site-item-form');

        $this->addSelect('id_partner', $this->getModelLabel('id_partner'), true);
        $this->getElement('id_partner')->addOptions($this->partnerOptions());
        $this->addSelect('id_site', $this->getModelLabel('id_site'), true);
        $this->getElement('id_site')->addOptions($this->siteOptions());
        $this->addSelect('id_category', $this->getModelLabel('id_category'), true);
        $this->getElement('id_category')->addOptions($this->categoryOptions());
        $this->addInput('label', $this->getModelLabel('label'), true);
        $this->addNumber('pos', $this->getModelLabel('pos'), true);
        $this->getElement('pos')->setValue(0);

        $this->addButton('save', $this->getModelMessage('submit'));
    }

    protected function partnerOptions(): array
    {
        $partners = PartnersModels::partners()->newQuery()->orderBy('name')->all();
        $options = [];

        /** @var Partner $partner */
        foreach ($partners as $partner) {
            $options[(string) $partner->id] = (string) ($partner->label ?: $partner->name);
        }

        return $options;
    }

    protected function siteOptions(): array
    {
        $sites = PartnersModels::sites()->newQuery()->orderBy('name')->all();
        $options = [];

        /** @var Site $site */
        foreach ($sites as $site) {
            $options[(string) $site->id] = (string) $site->name;
        }

        return $options;
    }

    protected function categoryOptions(): array
    {
        $categories = PartnersModels::categories()->newQuery()->orderBy('pos')->orderBy('name')->all();
        $options = [];

        /** @var Category $category */
        foreach ($categories as $category) {
            $options[(string) $category->id] = (string) $category->name;
        }

        return $options;
    }
}
