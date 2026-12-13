<?php

declare(strict_types=1);

namespace Marktic\Partners\Partners\Models;

use ByTIC\MediaLibrary\HasMedia\HasMediaRecordsTrait;
use Marktic\Partners\AbstractBase\Models\HasTenant\HasTenantRepository;
use Marktic\Partners\AbstractBase\Models\PartnersRepository;
use Marktic\Partners\Utility\PackageConfig;
use Nip\Records\Traits\HasUuid\HasUuidRecordManagerTrait;

/**
 * Class Partners
 *
 * @package Marktic\Partners\Partners\Models
 */
class Partners extends PartnersRepository
{
    use HasMediaRecordsTrait;
    use HasUuidRecordManagerTrait;
    use HasTenantRepository {
        HasTenantRepository::initRelationsPartners as initRelationsTenant;
    }

    public const TABLE = 'mkt_partners_partners';
    public const CONTROLLER = 'mkt_partners-partners';

    public function getTable(): string
    {
        return PackageConfig::tableName(static::TABLE, static::TABLE);
    }

    public function getModelNamespace(): string
    {
        return __NAMESPACE__;
    }

    protected function initRelationsPartners(): void
    {
        $this->initRelationsTenant();
        $this->initRelationsMedia();
    }
}
