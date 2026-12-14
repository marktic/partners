<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use Marktic\Partners\Bundle\Admin\Controllers\SitesControllerTrait;
use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Marktic\Partners\Bundle\Frontend\Views\SitePreviewFormat;
use Marktic\Partners\Bundle\Frontend\Views\SiteRenderer;
use Marktic\Partners\Categories\Actions\SiteCategoryList;
use Marktic\Partners\Partners\Models\Partner;
use Marktic\Partners\Sites\Models\Site;
use Marktic\Partners\Sites\Models\Sites;
use Nip\Controllers\Controller;
use Nip\View\View;
use PHPUnit\Framework\TestCase;

final class SitePreviewTest extends TestCase
{
    public function test_card_links_target_frontend_site_previews(): void
    {
        $controller = new class extends Controller {
            use SitesControllerTrait {
                sitePreviewLinks as public links;
            }
            public function getView() { return new View(); }
        };
        $site = $this->createMock(Site::class);
        $manager = $this->createStub(Sites::class);
        $manager->method('getLabel')->willReturnArgument(0);
        $site->method('getManager')->willReturn($manager);
        $site->expects(self::exactly(4))->method('compileURL')
            ->with('preview', self::isArray(), 'frontend')
            ->willReturnCallback(static fn ($action, $params) => '/preview?id=7&format=' . $params['format']);

        $view = new View();
        ViewUtility::registerViewPaths($view, 'admin');
        $html = $view->render('/mkt_partners-sites/modules/panels/links', $controller->links($site));
        foreach (['grid', 'inline', 'list', 'carousel'] as $format) {
            self::assertStringContainsString('href="/preview?id=7&amp;format=' . $format . '"', $html);
        }
        self::assertStringNotContainsString('modalForm', $html);
    }

    public function test_frontend_previews_use_the_matching_logo_layout_and_site_label(): void
    {
        $view = new View();
        $partner = $this->getMockBuilder(Partner::class)->onlyMethods(['getLogoUrl'])->getMock();
        $partner->expects(self::exactly(4))->method('getLogoUrl')->willReturn('/logo.png');
        $partner->name = 'One';
        $partner->url = 'https://example.com';
        $list = new SiteCategoryList(
            [(object) ['id' => 1, 'name' => '<Gold>']],
            [(object) ['id' => 1, 'id_category' => 1, 'id_partner' => 7, 'label' => 'A & B']],
        );
        $classes = ['grid' => 'partners-grid', 'inline' => 'partner-logo-inline',
                    'list' => 'partner-logo-list', 'carousel' => 'partner-logo-carousel'];
        foreach (SitePreviewFormat::cases() as $format) {
            $content = SiteRenderer::renderListing($list, [7 => $partner], $format, $view);
            self::assertStringNotContainsString('partner-site-preview', $content);
            $html = $view->render('/mkt_partners-sites/preview', [
                'title' => 'Example',
                'content' => $content,
            ]);
            self::assertStringContainsString($classes[$format->value], $html);
            self::assertStringContainsString('&lt;Gold&gt;', $html);
            self::assertStringContainsString('alt="A &amp; B"', $html);
            self::assertStringContainsString('src="/logo.png"', $html);
        }
    }

    public function test_standalone_rendering_skips_missing_partners_and_empty_categories(): void
    {
        $partner = $this->getMockBuilder(Partner::class)->onlyMethods(['getLogoUrl'])->getMock();
        $partner->expects(self::exactly(2))->method('getLogoUrl')->willReturn(null);
        $partner->name = 'One';
        $partner->url = 'https://example.com';
        $list = new SiteCategoryList(
            [(object) ['id' => 1, 'name' => 'Gold'], (object) ['id' => 2, 'name' => 'Silver']],
            [
                (object) ['id' => 1, 'id_category' => 1, 'id_partner' => 7, 'label' => 'A & B'],
                (object) ['id' => 2, 'id_category' => 2, 'id_partner' => 8, 'label' => null],
            ],
        );

        $html = SiteRenderer::renderListing($list, [7 => $partner]);
        self::assertStringContainsString('partners-grid', $html);
        self::assertStringContainsString('A &amp; B', $html);
        self::assertStringNotContainsString('Silver', $html);
        self::assertSame('', SiteRenderer::renderListing($list, [7 => $partner], SitePreviewFormat::Inline));
    }
}
