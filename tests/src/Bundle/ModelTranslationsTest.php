<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use Marktic\Partners\Bundle\Admin\Forms\Categories\DetailsForm as CategoryDetailsForm;
use Marktic\Partners\Bundle\Admin\Forms\Partners\DetailsForm;
use Marktic\Partners\Bundle\Admin\Forms\SiteItems\DetailsForm as SiteItemDetailsForm;
use Marktic\Partners\Bundle\Base\Forms\FormModel;
use Marktic\Partners\Categories\Models\Category;
use Marktic\Partners\Categories\Models\Categories;
use Marktic\Partners\Partners\Models\Partner;
use Marktic\Partners\Partners\Models\Partners;
use Marktic\Partners\PartnersServiceProvider;
use Marktic\Partners\SiteItems\Models\SiteItem;
use Marktic\Partners\SiteItems\Models\SiteItems;
use Marktic\Partners\Sites\Models\Sites;
use Nip\Container\Container;
use Nip\I18n\Loader\PhpFileLoader;
use Nip\I18n\Translator;
use PHPUnit\Framework\TestCase;

class ModelTranslationsTest extends TestCase
{
    public function test_romanian_translations_cover_every_english_key(): void
    {
        $translator = $this->bootTranslator('ro');

        $path = PROJECT_BASE_PATH . '/resources/lang/';
        foreach (glob($path . 'en/*.php') as $file) {
            $english = require $file;
            $romanian = require $path . 'ro/' . basename($file);
            self::assertEqualsCanonicalizing(array_keys($english), array_keys($romanian));
            foreach ($romanian as $key => $value) {
                self::assertNotSame('', trim($value), $key);
                self::assertSame($value, $translator->trans($key), $key);
            }
        }
        self::assertSame('Nu s-au găsit parteneri.', $translator->trans('mkt_partners-partners.messages.dnx'));
    }

    public function test_repositories_translate_labels_messages_and_fields_using_their_controllers(): void
    {
        $translator = $this->bootTranslator('en');

        foreach ([
            [new Partners(), 'Partners', 'Partner added successfully.', 'Name'],
            [new Categories(), 'Partner Categories', 'Partner category added successfully.', 'Name'],
            [new Sites(), 'Partner Sites', 'Partner site added successfully.', 'Name'],
            [new SiteItems(), 'Partner Site Items', 'Partner site item added successfully.', 'Label'],
        ] as [$repository, $title, $message, $field]) {
            $repository->setTranslator($translator);

            self::assertSame($repository::CONTROLLER, $repository->getTranslateRoot());
            self::assertSame($title, $repository->getLabel('title', [], null));
            self::assertSame($message, $repository->getMessage('add', [], null));
            self::assertSame(
                $field,
                $repository->translate($repository instanceof SiteItems ? 'labels.label' : 'labels.name', [], null)
            );
        }
    }

    public function test_forms_translate_labels_and_messages_through_their_model(): void
    {
        $translator = $this->bootTranslator('en');

        $repository = new Partners();
        $repository->setTranslator($translator);
        $partner = new Partner();
        $partner->setManager($repository);

        $form = new DetailsForm();
        $form->setModel($partner);
        $form->initializeIfNotInitialized();

        self::assertInstanceOf(FormModel::class, $form);
        self::assertSame('Name', $form->getElement('name')->getLabel());
        self::assertSame('Save', $form->getButton('save')->getLabel());
    }

    public function test_category_form_registers_site_options_before_selecting_the_model_site(): void
    {
        $translator = $this->bootTranslator('en');

        $repository = new Categories();
        $repository->setTranslator($translator);
        $category = new Category();
        $category->setManager($repository);
        $category->id_site = 1;

        $form = new class extends CategoryDetailsForm {
            protected function siteOptions(): array
            {
                return ['1' => 'Site One'];
            }
        };
        $form->setModel($category);
        $form->initializeIfNotInitialized();

        self::assertSame(1, $form->getElement('id_site')->getValue());
        self::assertSame('Site One', $form->getElement('id_site')->getOptions()[1]['label']);
        self::assertSame('number', $form->getElement('pos')->getType());
        self::assertSame(0, $form->getElement('pos')->getValue());
    }

    public function test_site_item_form_registers_select_options_and_exposes_position(): void
    {
        $translator = $this->bootTranslator('en');

        $repository = new SiteItems();
        $repository->setTranslator($translator);
        $siteItem = new SiteItem();
        $siteItem->setManager($repository);
        $siteItem->id_partner = 2;
        $siteItem->id_site = 3;
        $siteItem->id_category = 4;

        $form = new class extends SiteItemDetailsForm {
            protected function partnerOptions(): array
            {
                return ['2' => 'Partner Two'];
            }

            protected function siteOptions(): array
            {
                return ['3' => 'Site Three'];
            }

            protected function categoryOptions(): array
            {
                return ['4' => 'Category Four'];
            }
        };
        $form->setModel($siteItem);
        $form->initializeIfNotInitialized();

        self::assertSame(2, $form->getElement('id_partner')->getValue());
        self::assertSame(3, $form->getElement('id_site')->getValue());
        self::assertSame(4, $form->getElement('id_category')->getValue());
        self::assertSame('number', $form->getElement('pos')->getType());
        self::assertSame(0, $form->getElement('pos')->getValue());
    }

    private function bootTranslator(string $locale): Translator
    {
        $translator = new Translator($locale);
        $translator->addLoader('php', new PhpFileLoader());
        $container = new Container();
        $container->set('translator', $translator);
        $container->set('translation.languages', [$locale]);
        $provider = new PartnersServiceProvider();
        $provider->setContainer($container);
        $provider->boot();

        return $translator;
    }
}
