<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Partners;

use Marktic\Partners\Partners\Models\Partner;
use Marktic\Partners\Partners\Models\Partners;
use Marktic\Partners\Tests\TestCase;
use Nip\Database\Query\AbstractQuery;
use Nip\Database\Query\Insert;
use Nip\Records\AbstractModels\Record;

/**
 * Class PartnerTest
 */
class PartnerTest extends TestCase
{
    public function test_get_name_returns_the_name(): void
    {
        $record = new Partner();
        $record->name = 'Example';

        self::assertSame('Example', $record->getName());
    }

    public function test_partner_can_be_instantiated(): void
    {
        $partner = new Partner();
        self::assertInstanceOf(Partner::class, $partner);
    }

    public function test_partner_has_expected_class_name(): void
    {
        self::assertEquals('Partner', (new Partner())->getClassName());
    }

    public function test_saving_new_partners_assigns_unique_uuids_and_preserves_explicit_uuids(): void
    {
        $repository = new PartnerUuidTestRepository();
        $repository->setPrimaryKey('id');
        $repository->setModel(Partner::class);
        $repository->bootIfNotBooted();

        $uuids = [];
        foreach ([null, null, '3c21852c-9b93-4cba-a86f-2e507f2ca5d6'] as $providedUuid) {
            $partner = new Partner();
            $partner->setManager($repository);
            $partner->name = 'Example';
            if ($providedUuid !== null) {
                $partner->uuid = $providedUuid;
            }
            $partner->save();
            $uuids[] = $partner->uuid;
            self::assertSame($partner->uuid, $repository->insertedData['uuid']);
        }

        self::assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/', $uuids[0]);
        self::assertNotSame($uuids[0], $uuids[1]);
        self::assertSame('3c21852c-9b93-4cba-a86f-2e507f2ca5d6', $uuids[2]);
    }
}

class PartnerUuidTestRepository extends Partners
{
    public array $insertedData = [];

    public function exists(Record $item)
    {
        return false;
    }

    public function insertQuery($model, $onDuplicate)
    {
        $this->insertedData = $model->toArray();
        return new Insert();
    }

    protected function performInsert(AbstractQuery $query, Record $record)
    {
        $record->id = 1;
        return true;
    }
}
