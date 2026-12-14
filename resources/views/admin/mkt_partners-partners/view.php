<?php

declare(strict_types=1);

?>

<?php if (isset($item) || isset($this->item)): ?>
<div class="d-grid gap-6">
    <div class="row">
        <div class="col-md-6">
            <?= $this->load('/mkt_partners-partners/modules/panels/item-details', ['item' => $item ?? $this->item, 'editUrl' => $editUrl ?? $this->editUrl]); ?>
        </div>
        <div class="col-md-6">
            <?= $this->load('/mkt_partners-partners/modules/item/logos', ['item' => $item ?? $this->item, 'uploadURL' => $uploadURL ?? $this->uploadURL]); ?>
        </div>
    </div>
</div>
<?php endif; ?>
