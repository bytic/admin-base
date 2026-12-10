<?php

use ByTIC\AdminBase\Utility\PackageConfig;
use function Nip\Router\route;

if (!PackageConfig::headerSectionsMenu() || !function_exists('mvc_sections') || !function_exists('request')) {
    return;
}

$module = request()->getModuleName();
$sections = mvc_sections()->visibleIn($module);
$currentSection = mvc_sections()->getCurrent();
$baseUrl = route($module);
$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES);
?>

<ul class="navbar-nav navbar-sections">
    <?php foreach ($sections as $section) : ?>
        <?php $isCurrent = $section === $currentSection; ?>
        <li class="nav-item">
            <a class="nav-link<?= $isCurrent ? ' active' : ''; ?>"
               href="<?= $escape($section->getURL($baseUrl)); ?>"
               <?= $isCurrent ? 'aria-current="page"' : ''; ?>>
                <span class="section-icon"
                      style="<?= $escape($section->color ? 'background-color:' . $section->color : ''); ?>">
                    <?= $section->printIcon(); ?>
                </span>
                <?= $escape($section->getName()); ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
