<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests;

use ByTIC\MediaLibrary\HasMedia\Interfaces\HasMedia;
use Marktic\Partners\Categories\Models\CategoriesTrait;
use Marktic\Partners\Categories\Models\CategoryTrait;
use Marktic\Partners\Partners\Models\PartnersTrait;
use Marktic\Partners\Partners\Models\PartnerTrait;
use Marktic\Partners\SiteItems\Models\SiteItemsTrait;
use Marktic\Partners\SiteItems\Models\SiteItemTrait;
use Marktic\Partners\Sites\Models\SitesTrait;
use Marktic\Partners\Sites\Models\SiteTrait;
use Nip\Records\Record;
use Nip\Records\RecordManager;
use Nip\Records\Relations\MorphTo;

class ModelTraitsTest extends TestCase
{
    public function test_application_records_can_use_the_traits_directly(): void
    {
        foreach ([new Partner(), new Category(), new Site()] as $record) {
            $record->name = 'Example';
            self::assertSame('Example', $record->getName());
        }

        $item = new SiteItem();
        $item->label = 'Sponsor';
        self::assertSame('Sponsor', $item->getName());
    }

    public function test_application_repositories_use_the_local_namespace_and_package_mapping(): void
    {
        foreach ([new Partners(), new Categories(), new Sites(), new SiteItems()] as $repository) {
            self::assertSame(__NAMESPACE__, $repository->getModelNamespace());
            self::assertSame($repository::TABLE, $repository->getTable());
            self::assertSame($repository::CONTROLLER, $repository->getController());
        }

        foreach ([new Partners(), new Sites()] as $repository) {
            self::assertInstanceOf(MorphTo::class, $repository->getRelation('Tenant'));
        }
    }
}

class Partner extends Record implements HasMedia
{
    use PartnerTrait;
}

class Partners extends RecordManager
{
    use PartnersTrait;
}

class Category extends Record
{
    use CategoryTrait;
}

class Categories extends RecordManager
{
    use CategoriesTrait;
}

class Site extends Record
{
    use SiteTrait;
}

class Sites extends RecordManager
{
    use SitesTrait;
}

class SiteItem extends Record
{
    use SiteItemTrait;
}

class SiteItems extends RecordManager
{
    use SiteItemsTrait;
}
