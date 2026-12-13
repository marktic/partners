<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use Marktic\Partners\Bundle\Admin\Forms\Partners\DetailsForm;
use Marktic\Partners\Bundle\Base\Forms\FormModel;
use Marktic\Partners\Categories\Models\Categories;
use Marktic\Partners\Partners\Models\Partner;
use Marktic\Partners\Partners\Models\Partners;
use Marktic\Partners\PartnersServiceProvider;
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
