<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Categories\Actions;

use Marktic\Partners\Categories\Actions\SiteCategoryList;
use Nip\Database\Connections\Connection;
use PHPUnit\Framework\TestCase;

class SiteCategoryListTest extends TestCase
{
    private function listing(): SiteCategoryList
    {
        return new SiteCategoryList(
            [new SortRecord(1), new SortRecord(2)],
            [new SortRecord(10, 1), new SortRecord(11, 1), new SortRecord(12, 1)]
        );
    }

    public function test_reorders_categories_and_moves_items_into_empty_categories(): void
    {
        $list = $this->listing();
        $db = $this->createMock(Connection::class);
        $db->expects(self::exactly(2))->method('execute');
        self::assertTrue($list->saveOrder([
            ['id' => 2, 'items' => [11]],
            ['id' => 1, 'items' => [12, 10]],
        ], $db));
        self::assertSame(1, $list->categories[1]->pos);
        self::assertSame(0, $list->categories[2]->pos);
        self::assertSame(2, $list->items[11]->id_category);
        self::assertSame(0, $list->items[11]->pos);
        self::assertSame(1, $list->items[10]->pos);
        self::assertSame(0, $list->items[12]->pos);
    }

    public function test_rejects_foreign_duplicate_or_missing_records_before_writing(): void
    {
        $list = $this->listing();
        $db = $this->createMock(Connection::class);
        $db->expects(self::never())->method('execute');
        foreach ([[10, 11], [10, 11, 99], [10, 11, 12, 10]] as $items) {
            self::assertFalse($list->saveOrder([
                ['id' => 1, 'items' => $items],
                ['id' => 2, 'items' => []],
            ], $db));
        }
        self::assertFalse($list->saveOrder([
            ['id' => 1, 'items' => [10, 11, 12]],
            ['id' => 99, 'items' => []],
        ], $db));
    }
}

final class SortRecord
{
    public int $pos = 0;

    public function __construct(public int $id, public ?int $id_category = null)
    {
    }

    public function update(): bool
    {
        return true;
    }
}
