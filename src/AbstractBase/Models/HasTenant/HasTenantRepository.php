<?php

declare(strict_types=1);

namespace Marktic\Partners\AbstractBase\Models\HasTenant;

use Marktic\Partners\AbstractBase\Models\Filters\TenantFilterManager;
use Nip\Records\Filters\Records\HasFiltersRecordsTrait;

trait HasTenantRepository
{
    use HasFiltersRecordsTrait;

    protected function initRelationsTenant(): void
    {
        $this->morphTo('Tenant', ['morphPrefix' => 'tenant', 'morphTypeField' => 'tenant']);
    }

    protected function generateFilterManagerDefaultClass(): string
    {
        return TenantFilterManager::class;
    }
}
