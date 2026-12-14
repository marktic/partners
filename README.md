# marktic/partners

[![Latest Version](https://img.shields.io/github/v/release/marktic/partners)](https://github.com/marktic/partners/releases)
[![License](https://img.shields.io/github/license/marktic/partners)](LICENSE)

Partnership management package for Marktic SaaS applications.

## Installation

```bash
composer require marktic/partners
```

## Rendering a partner site

```php
use Marktic\Partners\Bundle\Frontend\Views\SitePreviewFormat;
use Marktic\Partners\Bundle\Frontend\Views\SiteRenderer;

$html = SiteRenderer::render($site);
$logos = SiteRenderer::render($site, SitePreviewFormat::Inline);
```

Pass a partner `Site` model. The renderer loads its ordered categories and
placements, applies placement labels and returns an HTML fragment. Empty sites
and layouts with no matching partners return an empty string. Pass an existing
`Nip\View\View` as the third argument to use application template overrides.
For email tags, use the fragment with your mailer's styling and URL handling.

## CMS page block

In applications using `marktic/cms`, add this entry to `blocks.discovery` in the
`mkt_cms` configuration alongside the built-in CMS entry.

```php
'partners' => [
    'namespace' => \Marktic\Partners\Cms\PageBlocks\Types\Partners\Partners::NAMESPACE,
    'path' => \Marktic\Partners\Cms\PageBlocks\Types\Partners\Partners::TYPES_DIR,
],
```

Choose **Partners** in the page builder and select a partner site belonging
to the page's tenant. The block uses the same renderer as the site preview.
Leave **All partners** selected for a flat tenant-wide listing.
The default layout is a grid. List, inline and carousel layouts are also
available. Inline and carousel show only partners with logos.

## Features

- **Partner** management: Create, update, delete, and list partners
- **Category** management: Organize site items into categories
- **Site** management: Group partner categories and items per site
- **Site item** linking: Attach a partner to a site + category with a site-specific label
- Partner labels and URLs for linkable logo display
- Metadata support on partners (flexible JSON/array field)
- Associate partners and sites with a polymorphic tenant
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

### Admin assets

Install the JavaScript dependency declared in `package.json` and include
`resources/assets/js/admin.js` and `resources/assets/scss/admin.scss` in the
host application's admin build. Load both bundles on site and category detail
pages. The category editor uses SortableJS and admin-base's Bootstrap 5
`modalForm` plugin and `#modalForm` markup.

### Site preview links

The Links card on the admin site page opens the frontend
`mkt_partners-sites/preview` action in a new tab. Use
`Marktic\Partners\Bundle\Frontend\Controllers\SitesControllerTrait` on the
host's frontend sites controller. Configure `getModelFromRequest()` to resolve
the site by `id` with the application's usual visibility checks. Include
`resources/assets/scss/frontend.scss` in the frontend build.

The `format` parameter accepts `grid` (default), `inline`, `list` and `carousel`.
Inline and carousel previews include only partners with logos.

### Managing partners and categories

Use the admin controller traits and forms described below to create, edit,
list, and delete partners and categories. Partner UUIDs are generated when a
new record is saved.

Partners do not belong directly to categories. Assign a partner to a category
for a site using `mkt_partners_site_items`; the category can be associated with
that site through `id_site`.

### Using application models

Each model has a record trait and a repository trait in its `Models` namespace.
Use the pair on your own ORM classes to keep your application's base classes.
For example, place these classes in separate files under `App\Models`.

```php
namespace App\Models;

use ByTIC\MediaLibrary\HasMedia\Interfaces\HasMedia;
use Marktic\Partners\Partners\Models\PartnerTrait;
use Marktic\Partners\Partners\Models\PartnersTrait;

class Partner extends \Nip\Records\Record implements HasMedia
{
    use PartnerTrait;
}

class Partners extends \Nip\Records\RecordManager
{
    use PartnersTrait;
}
```

Set `PartnersModels::PARTNERS` in the package's `models` configuration to
`App\Models\Partners::class`. Keep the record and repository in the same
namespace. The other pairs are `CategoryTrait` and `CategoriesTrait`,
`SiteTrait` and `SitesTrait`, and `SiteItemTrait` and `SiteItemsTrait`.

### Tenants

Partners and sites use the same polymorphic `tenant` and `tenant_id` fields as
`marktic/faq`. Call `$partner->populateFromTenant($tenant)` or
`$site->populateFromTenant($tenant)` before saving. Tenant-scoped find actions
are available as `GetPartnersByTenant::for($tenant)->fetch()` and
`GetSitesByTenant::for($tenant)->fetch()` in their respective `Actions\Find`
namespaces. Their repositories also provide a `tenant` filter that accepts a
tenant record. Admin partner and site controllers support the `tenant` listing
action and populate new records when a tenant is provided in the request.

Tenant fields are nullable for existing and global records. Queries are not
automatically scoped: host applications must select the tenant filter or
tenant-scoped actions and enforce authorization on their routes.

**Upgrade:** the tenant migration removes `mkt_partners_partners.id_category`
and discards its existing assignments. Create any required site items before
running it; rolling back restores the column but not its data.

The former partner and category CRUD action classes have been removed;
integrations using them must switch to the admin controllers and forms.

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
Admin templates load `/abstract/index` and `/abstract/edit`. Detail pages for
partners, sites, and categories load `/abstract/view`. These paths omit the
namespace so applications can override the templates.

For frontend partner listings, use
`Bundle\Frontend\Controllers\PartnersControllerTrait`; it provides the index
action and registers frontend and base views. The repository must be configured
on your application's controller as usual.

Custom controllers can instead use the `AbstractControllerTrait` in `Base`,
`Admin`, or `Frontend` to register the corresponding view paths and form behavior.
Views in `resources/views` are available both normally and through the `MarkticPartners` namespace,
for example `MarkticPartners::/mkt_partners-partners/index`. Frontend templates
also include `logo-inline`, `logo-list`, and `logo-carousel`.

Like `marktic/faq`, the service provider uses
`ByTIC\PackageBase\ServiceProviders\HasTranslationsTrait`, inherited from
`BaseBootableServiceProvider`, to register translations from `resources/lang`
during boot. The package includes English (`en`) and Romanian (`ro`).
The host must register the translator and `translation.languages`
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
its logos. Upload images at least 300 × 200 px and review the 3:2 crop before saving.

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
| `mkt_partners_partners` | Partners with uuid, name, metadata, and optional tenant |
| `mkt_partners_categories` | Partner categories (optionally linked to a site via `id_site`) |
| `mkt_partners_sites` | Site groups for partner data with an optional tenant |
| `mkt_partners_site_items` | Links partner + site + category with a site-specific label |

## License

MIT
