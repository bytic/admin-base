<?php

namespace ByTIC\AdminBase\Tests\Views;

use ByTIC\AdminBase\Tests\AbstractTest;
use ByTIC\AdminBase\Utility\Paths;
use Nip\View\View;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Renders the ready-made views without any view or function of an application.
 */
class AbstractViewsTest extends AbstractTest
{
    protected function setUp(): void
    {
        parent::setUp();

        // bytic/translation brings this function, but admin-base does not require it
        if (!function_exists('translator')) {
            require TEST_FIXTURE_PATH . '/translator.php';
        }
    }

    /**
     * @dataProvider dataThemes
     */
    #[DataProvider('dataThemes')]
    public function testItemRow(string $theme)
    {
        $html = $this->view($theme)->getContents('/abstract/modules/item-row', ['item' => $this->item()]);

        self::assertStringContainsString('Item name', $html);
        self::assertStringContainsString('action="/delete/7"', $html);
    }

    /**
     * @dataProvider dataThemes
     */
    #[DataProvider('dataThemes')]
    public function testViewPage(string $theme)
    {
        $view = $this->view($theme);
        $view->with(['controller' => 'items', 'title' => 'Title', 'item' => $this->item()]);

        self::assertStringContainsString('Title', $view->getContents('/abstract/view'));

        $view->addMethod('renderTabControls', fn () => 'TAB CONTROLS');
        $view->addMethod('renderTabContents', fn () => 'TAB CONTENTS');
        $html = $view->getContents('/abstract/view');

        self::assertStringContainsString('TAB CONTROLS', $html);
        self::assertStringContainsString('TAB CONTENTS', $html);
    }

    public static function dataThemes(): array
    {
        return [['bootstrap4'], ['bootstrap5']];
    }

    private function view(string $theme): View
    {
        $view = new View();
        $view->addPath(Paths::themePath('/views/', $theme));
        $view->addMethod('Flash', fn () => new class () {
            public function render($name)
            {
                return '';
            }
        });

        return $view;
    }

    private function item(): object
    {
        return new class () {
            public int $id = 7;
            public string $name = 'Item name';

            public function getURL()
            {
                return '/view/7';
            }

            public function getDeleteURL()
            {
                return '/delete/7';
            }
        };
    }
}
