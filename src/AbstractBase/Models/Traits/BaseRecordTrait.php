<?php

declare(strict_types=1);

namespace Marktic\Partners\AbstractBase\Models\Traits;

trait BaseRecordTrait
{
    public function getName(): string
    {
        return $this->getAttribute('name', '');
    }
}
