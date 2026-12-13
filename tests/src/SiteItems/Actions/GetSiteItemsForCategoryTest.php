<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\SiteItems\Actions;

use Marktic\Partners\Categories\Models\Category;
use Marktic\Partners\SiteItems\Actions\Find\GetSiteItemsForCategory;
use PHPUnit\Framework\TestCase;

class GetSiteItemsForCategoryTest extends TestCase
{
    public function test_find_params_scope_site_items_to_the_category_and_its_site(): void
    {
        $action = new class extends GetSiteItemsForCategory {
            public function params(): array
            {
                return $this->findParams();
            }
        };
        $category = new Category();
        $category->id = 42;
        $category->id_site = 7;
        $action->setSubject($category);

        self::assertSame(
            [
                'where' => [['id_category = ?', 42], ['id_site = ?', 7]],
                'order' => ['pos', 'id'],
            ],
            $action->params()
        );
    }

    public function test_find_params_allow_categories_without_a_site(): void
    {
        $action = new class extends GetSiteItemsForCategory {
            public function params(): array
            {
                return $this->findParams();
            }
        };
        $category = new Category();
        $category->id = 42;
        $action->setSubject($category);

        self::assertSame(
            [
                'where' => [['id_category = ?', 42]],
                'order' => ['pos', 'id'],
            ],
            $action->params()
        );
    }
}