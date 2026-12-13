<?php

declare(strict_types=1);

namespace Marktic\Partners\Categories\Models;

use Marktic\Partners\AbstractBase\Models\Traits\ModelRepositoryTrait;

trait CategoriesTrait
{
    use ModelRepositoryTrait;

    public const TABLE = 'mkt_partners_categories';
    public const CONTROLLER = 'mkt_partners-categories';
}
