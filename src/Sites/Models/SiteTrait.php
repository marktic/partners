<?php

declare(strict_types=1);

namespace Marktic\Partners\Sites\Models;

use Marktic\Partners\AbstractBase\Models\HasTenant\HasTenantRecord;
use Marktic\Partners\AbstractBase\Models\Traits\BaseRecordTrait;

/**
 * @property int    $id
 * @property string $name
 * @property int|null $tenant_id
 * @property string|null $tenant
 */
trait SiteTrait
{
    use BaseRecordTrait;
    use HasTenantRecord;
}
