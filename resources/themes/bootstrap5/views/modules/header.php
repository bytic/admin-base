<?php

use ByTIC\AdminBase\Screen\Layouts\Dto\BaseLayout;
use function Nip\Router\route;

/** @var BaseLayout $layout */
$layout = $this->get('_adminBaseLayout');
$branding = $layout->branding();
$currentSection = $branding->showSection() ? $branding->getSection() : null;
$baseUrl = function_exists('Nip\Router\route') && function_exists('request') ? route(request()->getModuleName()) : '#';
$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES);
?>
<header id="header" class="navbar navbar-expand-lg bg-body border-bottom">
    <div class="navbar-header d-flex align-items-center">
        <?php if ($branding->hasHeaderLogo()) : ?>
            <?php $subheader = $branding->getLogoSubheader(); ?>
            <a class="navbar-brand navbar-brand-logo d-flex flex-column justify-content-center py-0 me-2"
               href="<?= $baseUrl; ?>">
                <img src="<?= $escape($branding->getHeaderLogo()); ?>"
                     alt="<?= $escape($branding->getName()); ?>"
                     class="navbar-brand-img">
                <?php if ($subheader) : ?>
                    <small class="navbar-brand-subtitle text-body-secondary text-truncate"><?= $escape($subheader); ?></small>
                <?php endif; ?>
            </a>
        <?php else : ?>
            <a class="navbar-brand btn btn-info d-flex align-items-center gap-2 me-2" href="<?= $baseUrl; ?>">
                <?php if ($currentSection) : ?>
                    <span class="section-icon"
                          style="<?= ($currentSection->color) ? 'background-color:' . $currentSection->color : ''; ?>">
                        <?= $currentSection->printIcon(); ?>
                    </span>
                <?php endif; ?>
                <span class="navbar-brand-text"><?= $branding->getName(); ?></span>
            </a>
        <?php endif; ?>

        <?= $this->load('/modules/header/section'); ?>

        <button type="button" class="navbar-toggler ms-auto" data-click="sidebar-toggled"
                aria-controls="sidebar" aria-label="Toggle sidebar">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>

    <?= $this->load('/modules/header/toolbars'); ?>
</header>
