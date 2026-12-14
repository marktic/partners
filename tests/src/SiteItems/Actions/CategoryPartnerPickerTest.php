<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\SiteItems\Actions;

use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Marktic\Partners\Categories\Models\Category;
use Marktic\Partners\SiteItems\Actions\CategoryPartnerPicker;
use Marktic\Partners\SiteItems\Models\SiteItem;
use Marktic\Partners\SiteItems\Models\SiteItems;
use Marktic\Partners\Sites\Models\Site;
use Nip\Database\Connections\Connection;
use Nip\View\View;
use PHPUnit\Framework\TestCase;

final class CategoryPartnerPickerTest extends TestCase
{
    private function picker(): CategoryPartnerPicker
    {
        $category = new Category();
        $category->id = 4;
        $category->id_site = 7;

        return new CategoryPartnerPicker($category, [
            (object) ['id' => 1], (object) ['id' => 2], (object) ['id' => 3],
        ], [(object) ['id_partner' => 1, 'pos' => 8]]);
    }

    public function test_appends_selected_partners_once_in_one_transaction(): void
    {
        $items = $this->createMock(SiteItems::class);
        $db = $this->createMock(Connection::class);
        $queries = [];
        $db->expects(self::exactly(2))->method('execute')->willReturnCallback(
            static function ($query) use (&$queries) {
                $queries[] = $query;
            }
        );
        $items->method('getDB')->willReturn($db);
        $items->method('getNew')->willReturnCallback(static fn () => new SiteItem());
        $rows = [];
        $items->expects(self::exactly(2))->method('insert')->willReturnCallback(
            static function ($item) use (&$rows) {
                $rows[] = [$item->id_site, $item->id_category, $item->id_partner, $item->pos];
                return true;
            }
        );

        self::assertTrue($this->picker()->add(['2', '2', '3'], $items));
        self::assertSame([[7, 4, 2, 9], [7, 4, 3, 10]], $rows);
        self::assertSame(['START TRANSACTION', 'COMMIT'], $queries);
    }

    public function test_rejects_empty_existing_and_unavailable_selections(): void
    {
        $items = $this->createMock(SiteItems::class);
        $items->expects(self::never())->method('getDB');
        foreach ([[], ['1'], ['2', '99'], [['3']]] as $ids) {
            self::assertFalse($this->picker()->add($ids, $items));
        }
    }

    public function test_rejects_categories_from_another_site(): void
    {
        $site = new Site();
        $site->id = 7;
        $category = new Category();
        $category->id_site = 8;
        $this->expectException(\InvalidArgumentException::class);
        CategoryPartnerPicker::forSite($site, $category);
    }

    public function test_modal_renders_checkboxes_and_escaped_partner_names(): void
    {
        $view = new View();
        ViewUtility::registerViewPaths($view, 'admin');
        $html = $view->render('/mkt_partners-site-items/pick', [
            'categoryName' => 'Gold',
            'options' => [
                ['id' => 2, 'name' => '<Two>', 'label' => null, 'logo' => '/two.png'],
                ['id' => 3, 'name' => 'Three', 'label' => 'Third', 'logo' => null],
            ],
            'submitUrl' => '/mkt_partners-site-items/pick?id_site=7&id_category=4',
            'submitLabel' => 'Add',
            'error' => null,
        ]);

        self::assertSame(2, substr_count($html, 'name="partners[]"'));
        self::assertStringContainsString('&lt;Two&gt;', $html);
        self::assertStringContainsString('action="/mkt_partners-site-items/pick?id_site=7&amp;id_category=4"', $html);
        self::assertStringContainsString('>Add</button>', $html);
    }
}
