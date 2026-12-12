<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use Marktic\Partners\Categories\Models\Categories;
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
    public function test_repositories_translate_labels_messages_and_fields_using_their_controllers(): void
    {
        $translator = new Translator('en');
        $translator->addLoader('php', new PhpFileLoader());
        $container = new Container();
        $container->set('translator', $translator);
        $container->set('translation.languages', ['en']);
        $provider = new PartnersServiceProvider();
        $provider->setContainer($container);
        $provider->boot();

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
                $repository->translate($repository instanceof SiteItems ? 'fields.label' : 'fields.name', [], null)
            );
        }
    }
}
