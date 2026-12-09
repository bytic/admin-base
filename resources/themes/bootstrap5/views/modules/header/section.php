<?php

use ByTIC\AdminBase\Utility\PackageConfig;
use ByTIC\Icons\Icons;
use function Nip\Router\route;

if (!PackageConfig::headerSections() || !function_exists('mvc_sections') || !function_exists('request')) {
    return;
}
$module = request()->getModuleName();
$sections = mvc_sections()->visibleIn($module);
if (!$sections) {
    return;
}
$currentSection = mvc_sections()->getCurrent();
?>

<ul class="navbar-nav navbar-sections">
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle me-md-2 px-2" href="#" id="admin-sections" role="button"
           data-bs-toggle="dropdown" aria-expanded="false" aria-label="Sections">
            <?= Icons::chevronCircleDown(); ?>
        </a>
        <div class="dropdown-menu dropdown-menu-md-end" aria-labelledby="admin-sections">
            <?php foreach ($sections as $section) { ?>
                <?php $isCurrent = $section === $currentSection; ?>
                <a class="dropdown-item<?= $isCurrent ? ' active' : ''; ?>"
                   <?= $isCurrent ? 'aria-current="page"' : ''; ?> target="_blank" rel="noopener"
                   href="<?= $section->getURL(route(request()->getModuleName())); ?>"
                >
                    <span class="section-icon"
                          style="<?php echo ($section->color) ? 'background-color:' . $section->color : ''; ?>">
                        <?= $section->printIcon(); ?>
                    </span>
                    <?= $section->getName(); ?>
                </a>
            <?php } ?>
        </div>
    </li>
</ul>