<?php

declare(strict_types=1);

?>

<?php if (isset($item) || isset($this->item)): ?>
<div class="d-grid gap-6">
    <div class="row">
        <div class="col-12">
            <?= $this->load('/mkt_partners-categories/modules/panels/item-details', ['item' => $item ?? $this->item, 'editUrl' => $editUrl ?? $this->editUrl]); ?>
        </div>
        <div class="col-12">
            <?= $this->load('/mkt_partners-sites/modules/item/categories', $categoryEditor ?? $this->categoryEditor); ?>
        </div>
    </div>
</div>
<?php endif; ?>
