<?php

declare(strict_types=1);

namespace Marktic\Partners\Categories\Actions\Find;

use Bytic\Actions\Action;
use Bytic\Actions\Behaviours\Entities\FindRecords;
use Bytic\Actions\Behaviours\Entities\HasRepository;
use Bytic\Actions\Behaviours\HasSubject\HasSubject;
use Marktic\Partners\Sites\Models\Site;
use Marktic\Partners\Utility\PartnersModels;
use Nip\Records\AbstractModels\RecordManager;

class GetCategoriesForSite extends Action
{
    use HasRepository;
    use HasSubject;
    use FindRecords;

    public function getSite(): Site
    {
        return $this->getSubject();
    }

    protected function findParams(): array
    {
        return [
            'where' => [['id_site = ?', $this->getSite()->id]],
            'order' => ['pos', 'name'],
        ];
    }

    protected function generateRepository(): RecordManager
    {
        return PartnersModels::categories();
    }
}