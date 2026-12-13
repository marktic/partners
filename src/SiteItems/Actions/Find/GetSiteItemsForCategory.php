<?php

declare(strict_types=1);

namespace Marktic\Partners\SiteItems\Actions\Find;

use Bytic\Actions\Action;
use Bytic\Actions\Behaviours\Entities\FindRecords;
use Bytic\Actions\Behaviours\Entities\HasRepository;
use Bytic\Actions\Behaviours\HasSubject\HasSubject;
use Marktic\Partners\Categories\Models\Category;
use Marktic\Partners\Utility\PartnersModels;
use Nip\Records\AbstractModels\RecordManager;

class GetSiteItemsForCategory extends Action
{
    use HasRepository;
    use HasSubject;
    use FindRecords;

    public function getCategory(): Category
    {
        return $this->getSubject();
    }

    protected function findParams(): array
    {
        $category = $this->getCategory();
        $where = [['id_category = ?', $category->id]];

        if ($category->id_site) {
            $where[] = ['id_site = ?', $category->id_site];
        }

        return [
            'where' => $where,
            'order' => ['pos', 'id'],
        ];
    }

    protected function generateRepository(): RecordManager
    {
        return PartnersModels::siteItems();
    }
}