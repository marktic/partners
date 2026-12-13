<?php

declare(strict_types=1);

namespace Marktic\Partners\AbstractBase\Models\HasTenant;

use Nip\Records\Record;

trait HasTenantRecord
{
    public function populateFromTenant(Record $tenant): void
    {
        $this->tenant_id = $tenant->id;
        $this->tenant = $tenant->getManager()->getMorphName();
    }
}
