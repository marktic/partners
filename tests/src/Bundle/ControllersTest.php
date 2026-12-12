<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use Marktic\Partners\Bundle\Admin\Controllers as Admin;
use Marktic\Partners\Bundle\Base\Controllers as Base;
use Marktic\Partners\Bundle\Frontend\Controllers as Frontend;
use Marktic\Partners\Bundle\Admin\Forms\Partners\DetailsForm;
use Marktic\Partners\Partners\Models\Partner;
use Nip\Controllers\Controller;
use Nip\View\View;
use PHPUnit\Framework\TestCase;

class ControllersTest extends TestCase
{
    public function test_admin_controller_creates_the_bundle_form_and_binds_the_model(): void
    {
        $controller = new class extends ParentViewController {
            use Admin\PartnersControllerTrait;
        };
        $partner = new Partner();

        $form = $controller->getModelForm($partner, 'edit');

        self::assertInstanceOf(DetailsForm::class, $form);
        self::assertSame($partner, $form->getModel());
    }

    public function test_controller_traits_register_module_and_base_views_without_losing_parent_paths(): void
    {
        $controllers = [
            [new class extends ParentViewController {
                use Base\AbstractControllerTrait;
            }, null],
            [new class extends ParentViewController {
                use Admin\PartnersControllerTrait;
            }, 'admin/mkt_partners-partners/index'],
            [new class extends ParentViewController {
                use Admin\CategoriesControllerTrait;
            }, 'admin/mkt_partners-categories/index'],
            [new class extends ParentViewController {
                use Admin\SitesControllerTrait;
            }, 'admin/mkt_partners-sites/index'],
            [new class extends ParentViewController {
                use Admin\SiteItemsControllerTrait;
            }, 'admin/mkt_partners-site-items/index'],
            [new class extends ParentViewController {
                use Frontend\PartnersControllerTrait;
            }, 'frontend/mkt_partners-partners/index'],
        ];
        $viewsPath = PROJECT_BASE_PATH . '/src/Bundle/Resources/views/';

        foreach ($controllers as [$controller, $template]) {
            $view = new View();
            $controller->registerViewPaths($view);

            self::assertSame(
                TEST_FIXTURE_PATH . '/config/partners.php',
                realpath($view->buildPath('/partners'))
            );
            foreach (['', 'MarkticPartners::'] as $namespace) {
                self::assertSame(
                    realpath($viewsPath . 'base/partials/empty.php'),
                    realpath($view->buildPath($namespace . '/partials/empty'))
                );
                if ($template !== null) {
                    [, $name] = explode('/', $template, 2);
                    self::assertSame(
                        realpath($viewsPath . $template . '.php'),
                        realpath($view->buildPath($namespace . '/' . $name))
                    );
                }
            }
        }
    }
}

class ParentViewController extends Controller
{
    public function getView()
    {
        return new View();
    }

    public function registerViewPaths(View $view): void
    {
        $view->addPath(TEST_FIXTURE_PATH . '/config');
    }
}
