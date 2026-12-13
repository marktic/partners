<?php

declare(strict_types=1);

namespace Marktic\Partners\SiteItems\Models;

/**
 * @property int    $id
 * @property int    $id_partner
 * @property int    $id_site
 * @property int    $id_category
 * @property string $label
 * @property int    $pos
 */
trait SiteItemTrait
{
    public function getName(): string
    {
        return $this->getAttribute('label', '');
    }
}
