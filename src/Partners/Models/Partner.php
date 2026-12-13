<?php

declare(strict_types=1);

namespace Marktic\Partners\Partners\Models;

use ByTIC\MediaLibrary\HasMedia\Interfaces\HasMedia;
use Marktic\Partners\AbstractBase\Models\PartnersRecord;

class Partner extends PartnersRecord implements HasMedia
{
    use PartnerTrait;
}
