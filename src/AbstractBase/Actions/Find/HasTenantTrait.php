<?php

declare(strict_types=1);

namespace Marktic\Partners\AbstractBase\Actions\Find;

use Nip\Records\Record;

trait HasTenantTrait
{
    abstract public function getTenant(): Record;

    protected function findParams(): array
    {
        $tenant = $this->getTenant();

        return ['where' => [
            ['tenant = ?', $tenant->getManager()->getMorphName()],
            ['tenant_id = ?', $tenant->id],
        ]];
    }
}
