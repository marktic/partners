<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Marktic\Partners\Categories\Models\Categories;
use Marktic\Partners\Categories\Models\Category;
use Marktic\Partners\Partners\Models\Partner;
use Marktic\Partners\Partners\Models\Partners;
use Marktic\Partners\PartnersServiceProvider;
use Marktic\Partners\SiteItems\Models\SiteItem;
use Marktic\Partners\SiteItems\Models\SiteItems;
use Marktic\Partners\Sites\Models\Site;
use Marktic\Partners\Sites\Models\Sites;
use Nip\Container\Container;
use Nip\I18n\Loader\PhpFileLoader;
use Nip\I18n\Translator;
use Nip\Records\Record;
use Nip\Records\RecordManager;
use Nip\View\View;
use PHPUnit\Framework\TestCase;

class AdminDetailViewsTest extends TestCase
{
    public function test_admin_detail_partials_render_translated_and_escaped_values(): void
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
            ViewUtility::registerViewPaths($view, 'admin');
            $editor = $view->render('/mkt_partners-sites/modules/item/categories', [
                'title' => 'Categories',
                'sortUrl' => '/sort?id=7',
                'addUrl' => '/add?id_site=7',
                'addCategory' => 'Add category',
                'addItem' => 'Add item',
                'emptyItems' => 'Empty',
                'sortError' => 'Save failed',
                'groups' => [[
                    'id' => 3,
                    'name' => 'Gold & Silver',
                    'editUrl' => '/category/edit',
                    'viewUrl' => '/category/view',
                    'addUrl' => '/item/add',
                    'cards' => [[
                        'id' => 42,
                        'label' => '<Sponsor>',
                        'partnerName' => 'Acme',
                        'partnerUrl' => '/partner/view',
                        'editUrl' => '/item/edit',
                        'logo' => '/logo.png',
                    ]],
                ]],
            ]);
            foreach (['data-order-url="/sort?id=7"', 'data-category="3"', 'data-item="42"',
                      'Gold &amp; Silver', '&lt;Sponsor&gt;', 'src="/logo.png"', 'href="/item/edit"'] as $value) {
                self::assertStringContainsString($value, $editor);
            }

            $cases = [
                [
                    'mkt_partners-categories/modules/item/details',
                    $this->makeItem(new Category(), new Categories(), ['name' => '<Category>', 'id_site' => 7], $translator),
                    ['&lt;Category&gt;', '7', 'Name', 'Site'],
                ],
                [
                    'mkt_partners-partners/modules/item/details',
                    $this->makeItem(new Partner(), new Partners(), [
                        'name' => '<Acme>',
                        'label' => 'Main & Co',
                        'url' => 'https://example.com/?a=1&b=2',
                    ], $translator),
                    ['&lt;Acme&gt;', 'Main &amp; Co', 'https://example.com/?a=1&amp;b=2', 'Name', 'Label', 'URL'],
                ],
                [
                    'mkt_partners-sites/modules/item/details',
                    $this->makeItem(new Site(), new Sites(), ['name' => '<Venue>'], $translator),
                    ['&lt;Venue&gt;', 'Name'],
                ],
                [
                    'mkt_partners-site-items/modules/item/details',
                    $this->makeItem(
                        new SiteItem(),
                        new SiteItems(),
                        ['label' => 'Gold & Silver', 'id_partner' => 2, 'id_site' => 3, 'id_category' => 4],
                        $translator
                    ),
                    ['Gold &amp; Silver', '2', '3', '4', 'Label', 'Partner', 'Site', 'Category'],
                ],
            ];

            foreach ($cases as [$template, $item, $expected]) {
                $html = $view->render('MarkticPartners::/' . $template, ['item' => $item]);

                foreach ($expected as $content) {
                    self::assertStringContainsString($content, $html);
                }
            }

        } finally {
            if ($hadTranslator) {
                $container->set('translator', $previousTranslator);
            } else {
                $container->remove('translator');
            }
        }
    }

    private function makeItem(Record $item, RecordManager $model, array $attributes, Translator $translator): Record
    {
        $model->setTranslator($translator);
        $item->setManager($model);

        foreach ($attributes as $name => $value) {
            $item->$name = $value;
        }

        return $item;
    }
}