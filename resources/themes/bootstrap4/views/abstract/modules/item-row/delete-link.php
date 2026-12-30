<?php
if (empty($url)) {
    $url = $item->getDeleteURL();
}
?>

<td class="cell-t1">
    <div class="buttons inline">
        <a class="button confirm" href="#" rel="<?php echo $url; ?>"
           title="<?php echo translator()->trans('general.messages.confirm'); ?>">
            <img src="<?php echo $this->Url()->image("ico/cancel.png"); ?>" alt=""/>
        </a>
    </div>
</td>
