<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Categories\Actions;

use Marktic\Partners\Categories\Actions\Find\GetCategoriesForSite;
use Marktic\Partners\Sites\Models\Site;
use PHPUnit\Framework\TestCase;

class GetCategoriesForSiteTest extends TestCase
{
    public function test_find_params_scope_categories_to_the_site_and_order_by_name(): void
    {
        $action = new class extends GetCategoriesForSite {
            public function params(): array
            {
                return $this->findParams();
            }
        };
        $site = new Site();
        $site->id = 42;
        $action->setSubject($site);

        self::assertSame(
            ['where' => [['id_site = ?', 42]], 'order' => ['pos', 'name']],
            $action->params()
        );
    }
}