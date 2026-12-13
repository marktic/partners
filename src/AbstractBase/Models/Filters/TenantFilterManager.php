<?php

declare(strict_types=1);

namespace Marktic\Partners\AbstractBase\Models\Filters;

use Nip\Records\Filters\FilterManager;

class TenantFilterManager extends FilterManager
{
    public function init()
    {
        parent::init();
        $this->addFilter(new TenantFilter());
    }
}
