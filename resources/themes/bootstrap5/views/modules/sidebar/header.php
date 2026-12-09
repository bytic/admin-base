<?php
$branding = $this->_adminBaseLayout->branding();
if (false === $branding->hasLogo()) {
    return;
}
?>
<li class="nav-profile">
    <img src="<?= htmlspecialchars((string) $branding->getLogo(), ENT_QUOTES); ?>" class="img-fluid" alt="<?= htmlspecialchars($branding->getName(), ENT_QUOTES); ?>">
</li>