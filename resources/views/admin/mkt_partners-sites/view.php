<?php

declare(strict_types=1);

?>

<?php if (isset($item) || isset($this->item)): ?>
    <div class="d-grid gap-6">
        <?= $this->load('/mkt_partners-sites/modules/panels/item-details', ['item' => $item ?? $this->item, 'editUrl' => $editUrl ?? $this->editUrl]); ?>
        <?= $this->load('/mkt_partners-sites/modules/panels/links', $siteLinks ?? $this->siteLinks); ?>
        <?= $this->load('/mkt_partners-sites/modules/item/categories', $categoryEditor ?? $this->categoryEditor); ?>
    </div>
<?php endif; ?>
