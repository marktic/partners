<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Forms\Partners;

use Marktic\Partners\Bundle\Base\Forms\FormModel;

class DetailsForm extends FormModel
{
    public function initialize()
    {
        parent::initialize();

        $this->setAttrib('id', 'mkt-partners-partner-form');

        $this->addInput('name', $this->getModelLabel('name'), true);
        $this->addInput('label', $this->getModelLabel('label'));
        $this->addInput('url', $this->getModelLabel('url'));
        $this->addButton('save', $this->getModelMessage('submit'));
    }
}
