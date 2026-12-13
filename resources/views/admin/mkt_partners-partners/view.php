<?php

declare(strict_types=1);

echo $this->load('/abstract/view');
?>

<?php if (isset($item) || isset($this->item)): ?>
<div class="d-grid gap-6">
    <div class="row">
        <div class="col-md-6">
            <?= $this->load('/mkt_partners-partners/modules/panels/item-details', ['item' => $item ?? $this->item]); ?>
        </div>
        <div class="col-md-6">
            <?= $this->load('/mkt_partners-partners/modules/item/logos', ['item' => $item ?? $this->item]); ?>
        </div>
    </div>
</div>
<?php endif; ?>
