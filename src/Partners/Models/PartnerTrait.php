<?php

declare(strict_types=1);

namespace Marktic\Partners\Partners\Models;

use ByTIC\MediaLibrary\HasMedia\HasMediaTrait;
use ByTIC\MediaLibrary\MediaRepository\MediaRepository;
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

    protected function registerMediaCollections(MediaRepository $repository): void
    {
        // The uploader derives the crop ratio from these minimum dimensions.
        $constraint = $repository->getCollection('logos')->getConstraint();
        $constraint->minWidth = 300;
        $constraint->minHeight = 200;
    }

    public function getLogoUrl(): ?string
    {
        if ($this->hasLogo()) {
            return $this->getLogo()->getFullUrl();
        }

        return $this->metadata['logo'] ?? null;
    }
}
