<?php

declare(strict_types=1);

namespace Marktic\Partners\SiteItems\Models;

use Marktic\Partners\AbstractBase\Models\Traits\ModelRepositoryTrait;

trait SiteItemsTrait
{
    use ModelRepositoryTrait;

    public const TABLE = 'mkt_partners_site_items';
    public const CONTROLLER = 'mkt_partners-site-items';
}
