<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Admin\Controllers\Behaviours;

use Marktic\Partners\AbstractBase\Models\Filters\TenantFilter;
use Nip\Records\Record;

trait HasTenantControllerTrait
{
    public function tenant()
    {
        $this->getPartnersTenantFromRequest();
        $this->doModelsListing();
    }

    public function addNewModel()
    {
        $record = parent::addNewModel();
        if ($this->getRequest()->get('tenant')) {
            $record->populateFromTenant($this->getPartnersTenantFromRequest());
        }

        return $record;
    }

    protected function getRequestFilters($session = null)
    {
        if ($this->getRequest()->get('tenant')) {
            $this->getRequest()->setAttribute(TenantFilter::NAME, $this->getPartnersTenantFromRequest());
        }

        return parent::getRequestFilters($session);
    }

    protected function getPartnersTenantFromRequest(): Record
    {
        $tenantName = $this->getRequest()->get('tenant');
        if ($tenantName instanceof Record) {
            return $tenantName;
        }
        if (!is_string($tenantName) || $tenantName === '') {
            throw new \InvalidArgumentException('A tenant is required.');
        }

        $tenant = $this->checkForeignModelFromRequest($tenantName, ['tenant_id', 'id']);
        if (!$tenant instanceof Record) {
            throw new \UnexpectedValueException('The requested tenant was not found.');
        }

        return $tenant;
    }
}
