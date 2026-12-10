<?php
$menu = isset($menu) ? $menu : [];
?>
<ul class="navbar-nav navbar-tenant me-auto mt-2 mt-lg-0">
    <?php echo $this->load('/modules/header/menu-items', ['menu' => $menu]); ?>
</ul>
