<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use ArrayIterator;
use ByTIC\Assets\AssetsManager;
use ByTIC\MediaLibrary\Collections\Collection;
use ByTIC\MediaLibrary\MediaRepository\MediaRepository;
use ByTIC\MediaLibrary\Validation\Constraints\ImageConstraint;
use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Marktic\Partners\Partners\Models\Partner;
use Marktic\Partners\PartnersServiceProvider;
use Nip\Container\Container;
use Nip\I18n\Loader\PhpFileLoader;
use Nip\I18n\Translator;
use Nip\View\View;
use PHPUnit\Framework\TestCase;

class AdminLogosTest extends TestCase
{
    public function test_partner_detail_view_uses_the_media_module_for_logo_uploads(): void
    {
        $container = Container::getInstance();
        $previousServices = [];
        foreach (['translator', 'assets.manager'] as $name) {
            $previousServices[$name] = $container->has($name) ? $container->get($name) : null;
        }
        $translator = new Translator('en');
        $translator->addLoader('php', new PhpFileLoader());
        $providerContainer = new Container();
        $providerContainer->set('translator', $translator);
        $providerContainer->set('translation.languages', ['en']);
        $provider = new PartnersServiceProvider();
        $provider->setContainer($providerContainer);
        $provider->boot();
        $assets = $this->createStub(AssetsManager::class);
        $assets->method('hasEntrypoint')->willReturn(false);
        $container->set('translator', $translator);
        $container->set('assets.manager', $assets);

        try {
            $logos = $this->createStub(Collection::class);
            $logos->method('count')->willReturn(0);
            $logos->method('getIterator')->willReturn(new ArrayIterator());
            $logos->method('getConstraint')->willReturn(new ImageConstraint());
            $repository = $this->createStub(MediaRepository::class);
            $repository->method('getCollection')->willReturn($logos);
            $repository->method('getFilteredCollection')->willReturn($logos);
            $partner = $this->createMock(Partner::class);
            $partner->method('getMediaRepository')->willReturn($repository);
            $partner->method('getMedia')->willReturn($logos);
            $partner->expects(self::exactly(2))
                ->method('compileURL')
                ->with('AsyncUploadGallery')
                ->willReturn('/admin/async-mkt_partners-partners/upload-gallery?id=42');
            $view = new View();
            $view->addPath(TEST_FIXTURE_PATH . '/admin-partner-view');
            ViewUtility::registerViewPaths($view, 'admin');

            $html = $view->render(
                'MarkticPartners::/mkt_partners-partners/modules/item/logos',
                ['item' => $partner]
            );

            self::assertStringContainsString('name="media_type" value="logos"', $html);
            self::assertStringContainsString(
                'action="/admin/async-mkt_partners-partners/upload-gallery?id=42"',
                $html
            );
            self::assertStringContainsString('Upload logos', $html);
            self::assertStringContainsString('No logos have been added.', $html);
            self::assertStringContainsString('Crop &amp; upload all', $html);

            $pageHtml = $view->render('/mkt_partners-partners/view', ['item' => $partner]);

            self::assertStringContainsString('name="media_type" value="logos"', $pageHtml);
            self::assertStringContainsString(
                'action="/admin/async-mkt_partners-partners/upload-gallery?id=42"',
                $pageHtml
            );
        } finally {
            foreach ($previousServices as $name => $service) {
                if ($service === null) {
                    $container->remove($name);
                } else {
                    $container->set($name, $service);
                }
            }
        }
    }
}
