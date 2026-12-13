<?php

declare(strict_types=1);

namespace Marktic\Partners\Sites\Models;

use Marktic\Partners\AbstractBase\Models\HasTenant\HasTenantRepository;
use Marktic\Partners\AbstractBase\Models\Traits\ModelRepositoryTrait;

trait SitesTrait
{
    use ModelRepositoryTrait;
    use HasTenantRepository;

    public const TABLE = 'mkt_partners_sites';
    public const CONTROLLER = 'mkt_partners-sites';

    protected function initRelationsPartners(): void
    {
        $this->initRelationsTenant();
    }
}
