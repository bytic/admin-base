<?php

namespace ByTIC\AdminBase\Tests\Screen\Navigation\Dto;

use ByTIC\AdminBase\Screen\Actions\Dto\LinkAction;
use ByTIC\AdminBase\Screen\ActionsGroups\Dto\ActionsGroup;
use ByTIC\AdminBase\Screen\Navigation\Dto\HeaderNav;
use ByTIC\AdminBase\Tests\AbstractTest;

/**
 *
 */
class HeaderNavTest extends AbstractTest
{
    public function test_addToolbarAction()
    {
        $testAction = LinkAction::make('test');

        $headerNav = new HeaderNav();
        $headerNav->addGroupAction($testAction, 'test');

        $toolbar = $headerNav->actionsGroup('test');
        self::assertInstanceOf(ActionsGroup::class, $toolbar);

        $actions = $toolbar->actions();
        self::assertCount(1, $actions);

        $action = $actions->current();
        self::assertInstanceOf(LinkAction::class, $action);
        self::assertSame($testAction, $action);
    }

    public function testSectionsMenuIsAvailableAsAnActionGroup(): void
    {
        $first = $this->section('Events', 'events');
        $second = $this->section('Reports', 'reports');
        $headerNav = new HeaderNav();
        $headerNav->addSectionsMenu([$first, $second], $second, '/admin');

        $actions = $headerNav->actionsGroup(HeaderNav::GROUP_SECTIONS)->actions();
        self::assertCount(2, $actions);
        $firstAction = $actions->get('section-0');
        $secondAction = $actions->get('section-1');
        self::assertSame('Events', $firstAction->getLabel());
        self::assertSame('/admin/events', $firstAction->getUrl());
        self::assertFalse($firstAction->isSelected());
        self::assertTrue($secondAction->isSelected());
        self::assertTrue($secondAction->hasHtmlClass('active'));
        self::assertTrue($secondAction->hasHtmlClass('nav-link'));
        self::assertSame('page', $secondAction->getHtmlAttribute('aria-current'));
        self::assertStringContainsString('section-icon', $secondAction->getIcon());
        self::assertStringContainsString('background-color:#123456', $secondAction->getIcon());
    }

    private function section(string $name, string $path): object
    {
        return new class ($name, $path) {
            public string $color = '#123456';

            public function __construct(private string $name, private string $path)
            {
            }

            public function getName(): string
            {
                return $this->name;
            }

            public function getURL(string $base): string
            {
                return $base . '/' . $this->path;
            }

            public function printIcon(): string
            {
                return '<i></i>';
            }
        };
    }
}
