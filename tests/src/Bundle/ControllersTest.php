<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests\Bundle;

use Marktic\Partners\Bundle\Admin\Controllers as Admin;
use Marktic\Partners\Bundle\Base\Controllers as Base;
use Marktic\Partners\Bundle\Frontend\Controllers as Frontend;
use Marktic\Partners\Bundle\Admin\Forms\Partners\DetailsForm;
use Marktic\Partners\Bundle\Base\Library\View\ViewUtility;
use Marktic\Partners\Partners\Models\Partner;
use Nip\Controllers\Controller;
use Nip\Http\Request;
use Nip\View\View;
use PHPUnit\Framework\TestCase;

class ControllersTest extends TestCase
{
    public function test_admin_templates_render_application_abstract_overrides(): void
    {
        $view = new View();
        $view->addPath(TEST_FIXTURE_PATH . '/admin-overrides');
        $view->addPath(TEST_FIXTURE_PATH . '/admin-overrides', 'MarkticPartners');
        ViewUtility::registerViewPaths($view, 'admin');

        foreach (['partners', 'categories', 'sites', 'site-items'] as $model) {
            foreach (['index', 'add', 'edit'] as $action) {
                $html = $view->render('/mkt_partners-' . $model . '/' . $action, ['item' => new Partner()]);
                $override = $action === 'index' ? 'application index override' : 'application edit override';
                self::assertStringContainsString($override, $html);
            }
        }

        foreach (['partners', 'sites', 'categories'] as $model) {
            $html = $view->render('/mkt_partners-' . $model . '/view');
            self::assertStringContainsString('application view override', $html);
        }

        foreach (['partners', 'sites'] as $model) {
            $html = $view->render('/mkt_partners-' . $model . '/tenant');
            self::assertStringContainsString('application index override', $html);
        }
    }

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

    public function test_created_category_requests_a_modal_refresh(): void
    {
        $controller = new class extends AdminControllerParent {
            use Admin\CategoriesControllerTrait;
        };
        $controller->setRequestForTest(new Request(['_format' => 'modal']));
        $controller->addRedirect($controller->addNewModel());

        self::assertSame('json', $controller->payload()->getFormat());
        self::assertTrue($controller->payload()['refresh']);
    }

    public function test_category_and_site_item_add_actions_keep_the_site_context(): void
    {
        $categoryController = new class extends AdminControllerParent {
            use Admin\CategoriesControllerTrait;
        };
        $categoryController->setRequestForTest(new Request(['id_site' => 42]));

        self::assertSame(42, $categoryController->addNewModel()->id_site);

        $siteItemController = new class extends AdminControllerParent {
            use Admin\SiteItemsControllerTrait;
        };
        $siteItemController->setRequestForTest(new Request(['id_site' => 42]));

        self::assertSame(42, $siteItemController->addNewModel()->id_site);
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
        $viewsPath = PROJECT_BASE_PATH . '/resources/views/';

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

class AdminControllerParent extends ParentViewController
{
    private ?Request $requestForTest = null;

    public function getRequest($autoInit = false)
    {
        return $this->requestForTest;
    }

    public function setRequestForTest(Request $request): void
    {
        $this->requestForTest = $request;
    }

    public function addNewModel()
    {
        return new Partner();
    }
}
