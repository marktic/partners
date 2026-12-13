<?php

declare(strict_types=1);

namespace Marktic\Partners\Partners\Actions\Find;

use Bytic\Actions\Action;
use Bytic\Actions\Behaviours\Entities\FindRecords;
use Bytic\Actions\Behaviours\Entities\HasRepository;
use Bytic\Actions\Behaviours\HasSubject\HasSubject;
use Marktic\Partners\AbstractBase\Actions\Find\HasTenantTrait;
use Marktic\Partners\Utility\PartnersModels;
use Nip\Records\AbstractModels\RecordManager;
use Nip\Records\Record;

class GetPartnersByTenant extends Action
{
    use HasRepository;
    use HasSubject;
    use FindRecords, HasTenantTrait {
        HasTenantTrait::findParams insteadof FindRecords;
    }

    public function getTenant(): Record
    {
        return $this->getSubject();
    }

    protected function generateRepository(): RecordManager
    {
        return PartnersModels::partners();
    }
}
