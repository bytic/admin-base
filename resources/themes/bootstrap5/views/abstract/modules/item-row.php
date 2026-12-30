<?php
$item = $item ?? null;
?>
<tr id="item-<?= $item->id; ?>">
    <td>
        <a href="<?= $item->getURL(); ?>" title="<?= $item->name; ?>" class="ico ico-folder">
            <?= $item->name; ?>
        </a>
    </td>
    <?= $this->loadWithFallback(
        "/models/modules/item-row/delete",
        "/abstract/modules/item-row/delete",
        ["item" => $item]
    ); ?>
</tr>