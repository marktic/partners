<?php

declare(strict_types=1);

namespace Marktic\Partners\Categories\Models;

use Marktic\Partners\AbstractBase\Models\Traits\BaseRecordTrait;

/**
 * @property int    $id
 * @property string $name
 * @property int    $pos
 * @property int|null $id_site
 */
trait CategoryTrait
{
    use BaseRecordTrait;
}
