<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Partners;

use Marktic\Partners\Partners\Models\Partner;
use PHPUnit\Framework\TestCase;

class PartnerMediaTest extends TestCase
{
    public function test_partner_hydrates_a_logo_collection_bound_to_the_record(): void
    {
        $partner = new Partner();
        $repository = $partner->getMediaRepository();
        $collection = $repository->getCollection('logos');

        self::assertSame($partner, $repository->getRecord());
        self::assertSame($partner, $collection->newMedia()->getModel());
        self::assertSame('images', $collection->getMediaType());
        self::assertSame('full', $collection->getOriginalPath());
    }
}
