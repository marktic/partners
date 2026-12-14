<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use ByTIC\MediaLibrary\Collections\Collection;
use Marktic\Partners\Bundle\Admin\Controllers\Async\PartnersControllerTrait;
use Marktic\Partners\Partners\Models\Partner;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

class AsyncLogosTest extends TestCase
{
    public function test_partner_logo_upload_uses_a_three_by_two_crop(): void
    {
        $constraint = (new Partner())->getMediaRepository()->getCollection('logos')->getConstraint();

        self::assertSame(300, $constraint->minWidth);
        self::assertSame(200, $constraint->minHeight);
    }

    public function test_async_actions_update_the_requested_partner_logo_collection(): void
    {
        $logos = $this->createMock(Collection::class);
        $logos->expects(self::once())->method('persistDefaultMediaFromName')->with('logo.png');
        $logos->expects(self::once())->method('deleteMediaByKey')->with('logo.png');
        $partner = $this->createMock(Partner::class);
        $partner->expects(self::exactly(2))->method('getMedia')->with('logos')->willReturn($logos);
        $controller = new class($partner) {
            use PartnersControllerTrait;

            public array $messages = [];

            public function __construct(private Partner $partner)
            {
            }

            public function getModelFromRequest(): Partner
            {
                return $this->partner;
            }

            public function getRequest(): Request
            {
                return Request::create('/', 'POST', [
                    'media_type' => 'logos',
                    'media_filename' => 'logo.png',
                ]);
            }

            public function sendSuccess($message): void
            {
                $this->messages[] = $message;
            }

            public function setResponseValues($values)
            {
                TestCase::fail('Unexpected legacy response.');
            }
        };

        $controller->setDefaultMediaItem();
        $controller->removeMediaItem();

        self::assertCount(2, $controller->messages);
    }
}
