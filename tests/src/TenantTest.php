<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests;

use Marktic\Partners\AbstractBase\Models\Filters\TenantFilter;
use Marktic\Partners\AbstractBase\Models\Filters\TenantFilterManager;
use Marktic\Partners\Bundle\Admin\Controllers\Behaviours\HasTenantControllerTrait;
use Marktic\Partners\Partners\Actions\Find\GetPartnersByTenant;
use Marktic\Partners\Partners\Models\Partner;
use Marktic\Partners\Partners\Models\Partners;
use Marktic\Partners\Sites\Actions\Find\GetSitesByTenant;
use Marktic\Partners\Sites\Models\Site;
use Marktic\Partners\Sites\Models\Sites;
use Nip\Records\Record;
use Nip\Records\RecordManager;
use Nip\Records\Relations\MorphTo;
use Nip\Http\Request;
use PHPUnit\Framework\TestCase;

class TenantTest extends TestCase
{
    public function test_records_populate_both_tenant_fields(): void
    {
        $tenant = $this->tenant('companies', 42);
        foreach ([new Partner(), new Site()] as $record) {
            $record->populateFromTenant($tenant);

            self::assertSame('companies', $record->tenant);
            self::assertSame(42, $record->tenant_id);
            self::assertSame('companies', $record->toArray()['tenant']);
        }
    }

    public function test_both_repositories_expose_tenant_relations_and_filters(): void
    {
        foreach ([new Partners(), new Sites()] as $repository) {
            $relation = $repository->getRelation('Tenant');
            self::assertInstanceOf(MorphTo::class, $relation);
            self::assertSame('tenant', $relation->getMorphTypeField());
            self::assertSame('tenant_id', $relation->getFk());
            self::assertSame(TenantFilterManager::class, $repository->getFilterManagerClass());
        }
    }

    public function test_repository_filter_sessions_apply_tenant_scoping(): void
    {
        $repositories = [
            new class extends Partners {
                public function getRequest()
                {
                    return new Request();
                }
            },
            new class extends Sites {
                public function getRequest()
                {
                    return new Request();
                }
            },
        ];

        foreach ($repositories as $repository) {
            $manager = $repository->getFilterManager();
            $manager->createSession(['tenant' => $this->tenant('companies', 42)], 'tenant-test');
            $query = new class {
                public array $conditions = [];

                public function where($sql, $value): void
                {
                    $this->conditions[] = [$sql, $value];
                }
            };
            $manager->filterQuery($query, 'tenant-test');
            self::assertSame([['tenant = ?', 'companies'], ['tenant_id = ?', 42]], $query->conditions);
        }
    }

    public function test_tenant_filter_uses_type_and_id_and_rejects_non_records(): void
    {
        $tenant = $this->tenant('companies', 42);
        $filter = new TenantFilter();
        self::assertTrue($filter->isValidRequestValue($tenant));
        self::assertFalse($filter->isValidRequestValue('companies'));
        $filter->setValue($tenant);

        $query = new class {
            public array $conditions = [];

            public function where($sql, $value): void
            {
                $this->conditions[] = [$sql, $value];
            }
        };
        $filter->filterQuery($query);

        self::assertSame([['tenant = ?', 'companies'], ['tenant_id = ?', 42]], $query->conditions);
    }

    public function test_find_actions_scope_by_both_tenant_fields(): void
    {
        $tenant = $this->tenant('companies', 42);
        $actions = [
            new class extends GetPartnersByTenant {
                public function params(): array
                {
                    return $this->findParams();
                }
            },
            new class extends GetSitesByTenant {
                public function params(): array
                {
                    return $this->findParams();
                }
            },
        ];

        foreach ($actions as $action) {
            $action->setSubject($tenant);
            self::assertSame(
                ['where' => [['tenant = ?', 'companies'], ['tenant_id = ?', 42]]],
                $action->params()
            );
        }
    }

    public function test_admin_tenant_listing_and_new_records_use_the_resolved_tenant(): void
    {
        $tenant = $this->tenant('companies', 42);
        $controller = new TenantControllerFixture(new Request(['tenant' => 'companies']), $tenant);
        $controller->tenant();
        self::assertSame($tenant, $controller->filters());
        self::assertSame(42, $controller->addNewModel()->tenant_id);
        self::assertSame($tenant, $controller->filters());

        $globalController = new TenantControllerFixture(new Request(), $tenant);
        self::assertArrayNotHasKey('tenant_id', $globalController->addNewModel()->toArray());
    }

    public function test_admin_tenant_listing_rejects_an_unresolved_tenant(): void
    {
        $controller = new TenantControllerFixture(new Request(['tenant' => 'missing']), null);
        $this->expectException(\UnexpectedValueException::class);
        $controller->tenant();
    }

    private function tenant(string $type, int $id): Record
    {
        $manager = new RecordManager();
        $manager->setMorphName($type);
        $tenant = new Record();
        $tenant->setManager($manager);
        $tenant->id = $id;

        return $tenant;
    }

}

class TenantControllerParent
{
    public function __construct(private Request $request, private ?Record $tenant)
    {
    }

    public function getRequest(): Request
    {
        return $this->request;
    }

    public function addNewModel()
    {
        return new Partner();
    }

    protected function doModelsListing(): void
    {
    }

    protected function checkForeignModelFromRequest($name, $keys): ?Record
    {
        return $this->tenant;
    }

    protected function getRequestFilters($session = null)
    {
        return $this->request->attributes->get('tenant');
    }
}

class TenantControllerFixture extends TenantControllerParent
{
    use HasTenantControllerTrait;

    public function filters()
    {
        return $this->getRequestFilters();
    }
}
