<?php

declare(strict_types=1);

namespace Marktic\Partners\Partners\Models;

use ByTIC\MediaLibrary\HasMedia\HasMediaRecordsTrait;
use Marktic\Partners\AbstractBase\Models\HasTenant\HasTenantRepository;
use Marktic\Partners\AbstractBase\Models\Traits\ModelRepositoryTrait;
use Nip\Records\Traits\HasUuid\HasUuidRecordManagerTrait;

trait PartnersTrait
{
    use ModelRepositoryTrait;
    use HasMediaRecordsTrait;
    use HasUuidRecordManagerTrait;
    use HasTenantRepository;

    public const TABLE = 'mkt_partners_partners';
    public const CONTROLLER = 'mkt_partners-partners';

    protected function initRelationsPartners(): void
    {
        $this->initRelationsTenant();
        $this->initRelationsMedia();
    }
}
