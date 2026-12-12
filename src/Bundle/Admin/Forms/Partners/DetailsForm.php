<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Forms\Partners;

use Marktic\Partners\Bundle\Base\Forms\FormModel;
use Marktic\Partners\Categories\Models\Category;
use Marktic\Partners\Utility\PartnersModels;

class DetailsForm extends FormModel
{
    public function initialize()
    {
        parent::initialize();

        $this->setAttrib('id', 'mkt-partners-partner-form');

        $this->addInput('name', $this->getModelLabel('name'), true);
        $this->addInput('label', $this->getModelLabel('label'));
        $this->addInput('url', $this->getModelLabel('url'));
        $this->addSelect('id_category', $this->getModelLabel('id_category'), false, $this->categoryOptions());

        $this->addButton('save', $this->getModelMessage('submit'));
    }

    protected function categoryOptions(): array
    {
        $categories = PartnersModels::categories()->newQuery()->orderBy('name')->all();
        $options = ['' => ''];

        /** @var Category $category */
        foreach ($categories as $category) {
            $options[(string) $category->id] = (string) $category->name;
        }

        return $options;
    }
}
