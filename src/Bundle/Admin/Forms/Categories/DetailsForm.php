<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Forms\Categories;

use Marktic\Partners\Bundle\Base\Forms\FormModel;

class DetailsForm extends FormModel
{
    public function initialize()
    {
        parent::initialize();

        $this->setAttrib('id', 'mkt-partners-category-form');

        $this->addInput('name', $this->getModelLabel('name'), true);
        $this->addNumber('pos', $this->getModelLabel('pos'), true);
        $this->getElement('pos')->setValue(0);

        $this->addButton('save', $this->getModelMessage('submit'));
    }
}
