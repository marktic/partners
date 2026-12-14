<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Cms;

use Marktic\Cms\PageBlocks\Models\PageBlock;
use Marktic\Partners\Bundle\Frontend\Views\SitePreviewFormat;
use Marktic\Partners\Cms\PageBlocks\Types\Partners\Partners;
use Marktic\Partners\Cms\PageBlocks\Types\Partners\Presenters\PartnersFormPresenter;
use Nip\View\View;
use PHPUnit\Framework\TestCase;

class PartnersBlockTest extends TestCase
{
    public function test_layout_defaults_to_grid_and_accepts_only_known_templates(): void
    {
        $block = new PageBlock();
        $type = new Partners();
        $type->setItem($block);

        self::assertSame('partners', $type->getName());
        self::assertInstanceOf(PartnersFormPresenter::class, $type->getAdminFormPresenter());
        self::assertSame(SitePreviewFormat::Grid, $type->getFormat());
        $block->getMetadata()->set(Partners::FORMAT, 'unknown');
        self::assertSame(SitePreviewFormat::Grid->template(), $type->getFrontendPresenter()->getTemplate());
    }

    public function test_inline_layout_renders_without_a_tenant(): void
    {
        $block = new class extends PageBlock {
            public function getCmsPage()
            {
                return null;
            }
        };
        $block->getMetadata()->set(Partners::FORMAT, 'inline');
        $type = new Partners();
        $type->setItem($block);

        $html = $type->getFrontendPresenter()->withView(new View())->render();
        self::assertStringContainsString('partner-logo-inline', $html);
    }

    public function test_unavailable_site_does_not_fall_back_to_all_partners(): void
    {
        $block = new PageBlock();
        $block->getMetadata()->set(Partners::SITE, 42);
        $type = new class extends Partners {
            public function availableSites(): iterable
            {
                return [];
            }
        };
        $type->setItem($block);

        self::assertSame('', $type->getFrontendPresenter()->render());
    }
}
