<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use Marktic\Partners\Bundle\Library\View\ViewUtility;
use Marktic\Partners\Partners\Models\Partner;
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
        $translator->addResource('php', PROJECT_BASE_PATH . '/resources/lang/en', 'en');
        $container->set('translator', $translator);

        try {
            $view = new View();
            ViewUtility::registerViewPaths($view, 'frontend');
            $html = $view->render('MarkticPartners::/mkt_partners-partners/index', ['items' => []]);

            self::assertStringContainsString('No partners found.', $html);
            self::assertStringNotContainsString('mkt_partners-frontend.partners.empty', $html);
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
        $partner = new Partner();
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
}
