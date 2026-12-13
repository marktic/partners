<?php

declare(strict_types=1);

namespace Marktic\Partners\AbstractBase\Models\Filters;

use Nip\Records\Filters\AbstractFilter;
use Nip\Records\Record;

class TenantFilter extends AbstractFilter
{
    public const NAME = 'tenant';

    public function initName(): void
    {
        $this->setName(self::NAME);
    }

    public function filterQuery($query)
    {
        $tenant = $this->getValue();
        $query->where('tenant = ?', $tenant->getManager()->getMorphName());
        $query->where('tenant_id = ?', $tenant->id);
    }

    public function isValidRequestValue($value): bool
    {
        return $value instanceof Record;
    }

    public function cleanRequestValue($value): Record
    {
        return $value;
    }
}
