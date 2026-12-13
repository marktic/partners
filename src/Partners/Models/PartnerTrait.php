<?php

declare(strict_types=1);

namespace Marktic\Partners\Partners\Models;

use ByTIC\MediaLibrary\HasMedia\HasMediaTrait;
use Marktic\Partners\AbstractBase\Models\HasMetadata\RecordHasMetadataTrait;
use Marktic\Partners\AbstractBase\Models\HasTenant\HasTenantRecord;
use Marktic\Partners\AbstractBase\Models\Traits\BaseRecordTrait;

/**
 * @property int    $id
 * @property string $uuid
 * @property string $name
 * @property string|null $label
 * @property string|null $url
 * @property int|null $tenant_id
 * @property string|null $tenant
 * @property array  $metadata
 */
trait PartnerTrait
{
    use BaseRecordTrait;
    use HasMediaTrait;
    use HasTenantRecord;
    use RecordHasMetadataTrait;

    public function getLogoUrl(): ?string
    {
        if ($this->hasLogo()) {
            return $this->getLogo()->getFullUrl();
        }

        return $this->metadata['logo'] ?? null;
    }
}
