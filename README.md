# marktic/partners

[![Latest Version](https://img.shields.io/github/v/release/marktic/partners)](https://github.com/marktic/partners/releases)
[![License](https://img.shields.io/github/license/marktic/partners)](LICENSE)

Partnership management package for Marktic SaaS applications.

## Installation

```bash
composer require marktic/partners
```

## Features

- **Partner** management: Create, update, delete, and list partners
- **Category** management: Organize partners into categories
- **Site** management: Group partner categories and items per site
- **Site item** linking: Attach a partner to a site + category with a site-specific label
- Partner labels and URLs for linkable logo display
- Metadata support on partners (flexible JSON/array field)
- Filter partners by category
- Database migrations via Phinx
- Laravel-friendly via service provider

## Usage

### Register the Service Provider

```php
// config/app.php
'providers' => [
    Marktic\Partners\PartnersServiceProvider::class,
],
```

### Creating a Partner Category

```php
use Marktic\Partners\Categories\Actions\CreateCategory;

$action = new CreateCategory();
$category = $action->handle('Gold');
```

### Creating a Partner

```php
use Marktic\Partners\Partners\Actions\CreatePartner;

$action = new CreatePartner();
$partner = $action->handle(
    name: 'Acme Corp',
    label: 'Acme',
    url: 'https://acme.com',
    idCategory: $category->id,
    metadata: ['logo' => 'https://acme.com/logo.png'],
);
```

### Listing Partners

```php
use Marktic\Partners\Partners\Actions\ListPartners;

$action = new ListPartners();

// All partners
$all = $action->handle();

// Partners by category
$gold = $action->handle(categoryId: $category->id);
```

### Updating a Partner

```php
use Marktic\Partners\Partners\Actions\UpdatePartner;

$action = new UpdatePartner();
$partner = $action->handle($partner, name: 'Acme Corp Updated');
```

### Deleting a Partner

```php
use Marktic\Partners\Partners\Actions\DeletePartner;

$action = new DeletePartner();
$action->handle($partner);
```

### Bundle controllers and views

The bundle is split into `Bundle\Base`, `Bundle\Admin`, and `Bundle\Frontend`,
each holding its own `Controllers` (and `Forms`). All forms extend
`Marktic\Partners\Bundle\Base\Forms\FormModel`, which extends
`\Nip\Form\FormModel`. Existing integrations using `Bundle\Controllers\Admin`,
`Bundle\Controllers\Frontend`, or `Bundle\Forms\Admin` must update their imports
to the new namespaces. Use the matching model trait in a controller extending
your application's controller base:

```php
class PartnersController extends YourAdminController
{
    use \Marktic\Partners\Bundle\Admin\Controllers\PartnersControllerTrait;
}
```

Admin traits are available for partners, categories, sites, and site items. They
select the forms in `Bundle\Admin\Forms` and register the admin and shared base
view paths automatically, preserving the parent controller's view paths.

For frontend partner listings, use
`Bundle\Frontend\Controllers\PartnersControllerTrait`; it provides the index
action and registers frontend and base views. The repository must be configured
on your application's controller as usual.

Custom controllers can instead use the `AbstractControllerTrait` in `Base`,
`Admin`, or `Frontend` to register the corresponding view paths and form behavior.
Views are available both normally and through the `MarkticPartners` namespace,
for example `MarkticPartners::/mkt_partners-partners/index`. Frontend templates
also include `logo-inline`, `logo-list`, and `logo-carousel`.

Like `marktic/faq`, the service provider uses
`ByTIC\PackageBase\ServiceProviders\HasTranslationsTrait`, inherited from
`BaseBootableServiceProvider`, to register translations from `resources/lang`
during boot. The host must register the translator and `translation.languages`
services before booting the provider. Translation files use full, flat keys
such as `mkt_partners-partners.labels.title` and
`mkt_partners-partners.messages.dnx`. Each model has one controller-named file.
Repositories inherit `ByTIC\Records\Behaviors\I18n\I18nRecordsTrait`, so
`getLabel('title')`, `getMessage('dnx')`, and `translate('labels.name')` use the
repository's controller as their translation root. Forms translate through their
model with `getModelLabel('name')` (`{controller}.labels.name`) and
`getModelMessage('submit')` (`{controller}.messages.form.submit`). The partners
file also includes the shared `logos.*` aliases required by the media module.

### Partner logos

Partner logos use `bytic/media-library-module` and the MediaLibrary `logos`
collection. The partner edit page includes the module's gallery, crop/upload
dialog, delete and default-logo controls. Save a new partner before uploading
its logos.

Register the host application's assets, filesystem, and media services,
including `ByTIC\MediaLibrary\MediaLibraryServiceProvider` and
`ByTIC\MediaLibraryModule\MediaLibraryModuleServiceProvider`. Run MediaLibrary's
migrations and configure its filesystem disk and an image driver (GD or Imagick).
The module loads its bundled assets unless a `media-library` Webpack entry is
available; the host layout must render the registered assets.

On the application's admin async partner controller, use
`Marktic\Partners\Bundle\Admin\Controllers\Async\PartnersControllerTrait`.
It supplies the media module's upload, delete and default-logo endpoints.
The host controller must resolve the partner with `getModelFromRequest()` and
apply its usual authentication, authorization and request protection. Its
`AsyncUploadGallery`, `AsyncRemoveMediaItem`, and `AsyncSetDefaultMediaItem`
routes must match the URLs returned by the partner's `compileURL()` method.

All frontend logo templates use `$partner->getLogoUrl()`, preferring the default
logo in the `logos` collection. Existing `metadata['logo']` URLs remain supported
when no media-library logo is present.

## Database Tables

| Table | Description |
|-------|-------------|
| `mkt_partners_partners` | Partners with uuid, name, metadata, and category FK |
| `mkt_partners_categories` | Partner categories (optionally linked to a site via `id_site`) |
| `mkt_partners_sites` | Site groups for partner data |
| `mkt_partners_site_items` | Links partner + site + category with a site-specific label |

## License

MIT
