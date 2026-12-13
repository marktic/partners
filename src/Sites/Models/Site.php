<?php

declare(strict_types=1);

namespace Marktic\Partners\Sites\Models;

use Marktic\Partners\AbstractBase\Models\PartnersRecord;
use Marktic\Partners\AbstractBase\Models\HasTenant\HasTenantRecord;

/**
 * Class Site
 *
 * @package Marktic\Partners\Sites\Models
 *
 * @property int    $id
 * @property string $name
 * @property int|null $tenant_id
 * @property string|null $tenant
 */
class Site extends PartnersRecord
{
    use HasTenantRecord;
}
