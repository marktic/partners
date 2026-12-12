<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use ByTIC\MediaLibrary\Collections\Collection;
use ByTIC\MediaLibrary\Media\Media;
use ByTIC\MediaLibrary\MediaRepository\MediaRepository;
use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Marktic\Partners\Partners\Models\Partner;
use Marktic\Partners\PartnersServiceProvider;
use Nip\Container\Container;
use Nip\I18n\Loader\PhpFileLoader;
use Nip\I18n\Translator;
use Nip\View\View;
use PHPUnit\Framework\TestCase;

class FrontendViewsTest extends TestCase
{
    public function test_empty_listing_renders_the_translated_shared_partial(): void
    {
        $container = Container::getInstance();
        $hadTranslator = $container->has('translator');
        $previousTranslator = $hadTranslator ? $container->get('translator') : null;
        $translator = new Translator('en');
        $translator->addLoader('php', new PhpFileLoader());
        $container->set('translator', $translator);

        try {
            $providerContainer = new Container();
            $providerContainer->set('translator', $translator);
            $providerContainer->set('translation.languages', ['en']);
            $provider = new PartnersServiceProvider();
            $provider->setContainer($providerContainer);
            $provider->boot();

            $view = new View();
            ViewUtility::registerViewPaths($view, 'frontend');
            $html = $view->render('MarkticPartners::/mkt_partners-partners/index', ['items' => []]);

            self::assertStringContainsString('No partners found.', $html);
            self::assertStringNotContainsString('mkt_partners-partners.messages.dnx', $html);
        } finally {
            if ($hadTranslator) {
                $container->set('translator', $previousTranslator);
            } else {
                $container->remove('translator');
            }
        }
    }

    public function test_nonempty_listing_preserves_escaped_partner_links_and_labels(): void
    {
        $partner = $this->partnerWithLogo(null);
        $partner->name = 'Acme';
        $partner->label = '<Acme & Partners>';
        $partner->url = 'https://example.com/?a=1&b=2';
        $partner->metadata = [];
        $view = new View();
        ViewUtility::registerViewPaths($view, 'frontend');

        $html = $view->render('MarkticPartners::/mkt_partners-partners/index', ['items' => [$partner]]);

        self::assertStringContainsString('&lt;Acme &amp; Partners&gt;', $html);
        self::assertStringContainsString('href="https://example.com/?a=1&amp;b=2"', $html);
        self::assertStringNotContainsString('partners-empty', $html);
    }

    public function test_all_frontend_templates_prefer_the_media_library_logo(): void
    {
        $partner = $this->partnerWithLogo('https://example.com/logo.png?a=1&b=2');
        $partner->name = 'Acme';
        $partner->url = '';
        $partner->setMetadataValue('logo', 'https://example.com/legacy.png');
        $view = new View();
        ViewUtility::registerViewPaths($view, 'frontend');

        foreach (['index', 'logo-inline', 'logo-list', 'logo-carousel'] as $template) {
            $html = $view->render('MarkticPartners::/mkt_partners-partners/' . $template, ['items' => [$partner]]);

            self::assertStringContainsString('src="https://example.com/logo.png?a=1&amp;b=2"', $html);
            self::assertStringNotContainsString('legacy.png', $html);
        }
    }

    public function test_all_frontend_templates_keep_legacy_metadata_logos(): void
    {
        $partner = $this->partnerWithLogo(null);
        $partner->name = 'Acme';
        $partner->url = '';
        $partner->setMetadataValue('logo', 'https://example.com/legacy.png');
        $view = new View();
        ViewUtility::registerViewPaths($view, 'frontend');

        foreach (['index', 'logo-inline', 'logo-list', 'logo-carousel'] as $template) {
            $html = $view->render('MarkticPartners::/mkt_partners-partners/' . $template, ['items' => [$partner]]);

            self::assertStringContainsString('src="https://example.com/legacy.png"', $html);
        }
    }

    private function partnerWithLogo(?string $url): Partner
    {
        $collection = $this->createStub(Collection::class);
        $collection->method('count')->willReturn($url === null ? 0 : 1);
        if ($url !== null) {
            $media = $this->createStub(Media::class);
            $media->method('getFullUrl')->willReturn($url);
            $collection->method('getDefaultMedia')->willReturn($media);
        }
        $repository = $this->createMock(MediaRepository::class);
        $repository->expects(self::atLeastOnce())
            ->method('getFilteredCollection')
            ->with('logos', [])
            ->willReturn($collection);
        $partner = new Partner();
        $partner->setMediaRepository($repository);

        return $partner;
    }
}
