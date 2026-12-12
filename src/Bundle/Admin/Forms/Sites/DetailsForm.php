<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Forms\Sites;

use Marktic\Partners\Bundle\Base\Forms\FormModel;

class DetailsForm extends FormModel
{
    public function initialize()
    {
        parent::initialize();

        $this->setAttrib('id', 'mkt-partners-site-form');

        $this->addInput('name', $this->getModelLabel('name'), true);

        $this->addButton('save', $this->getModelMessage('submit'));
    }
}
