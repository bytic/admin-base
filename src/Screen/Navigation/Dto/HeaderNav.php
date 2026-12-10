<?php

namespace ByTIC\AdminBase\Screen\Navigation\Dto;

use ByTIC\AdminBase\Screen\Actions\Dto\MenuItem;
use ByTIC\AdminBase\Utility\PackageConfig;
use function Nip\Router\route;

/**
 *
 */
class HeaderNav extends AbstractNav
{
    public const GROUP_SECTIONS = 'sections';

    protected $menu = [];

    protected $sections = [];

    public function __construct()
    {
        parent::__construct();

        if (!PackageConfig::headerSectionsMenu()
            || !function_exists('mvc_sections')
            || !function_exists('request')
            || !function_exists('Nip\Router\route')) {
            return;
        }

        $module = request()->getModuleName();
        $registry = mvc_sections();
        $this->addSectionsMenu($registry->visibleIn($module), $registry->getCurrent(), route($module));
    }

    public function addSectionsMenu(iterable $sections, $currentSection, string $baseUrl): void
    {
        foreach ($sections as $section) {
            $item = MenuItem::make('section-' . count($this->actionsGroup(self::GROUP_SECTIONS)->actions()))
                ->setLabel($section->getName())
                ->setUrl($section->getURL($baseUrl))
                ->addHtmlClass('nav-link');

            $style = $section->color ? 'background-color:' . $section->color : '';
            $item->withIcon('<span class="section-icon" style="'
                . htmlspecialchars($style, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                . '">' . $section->printIcon() . '</span>');

            if ($section === $currentSection) {
                $item->setDataItem('selected', true)
                    ->addHtmlClass('active')
                    ->setHtmlAttribute('aria-current', 'page');
            }

            $this->addGroupAction($item, self::GROUP_SECTIONS);
        }
    }
}
