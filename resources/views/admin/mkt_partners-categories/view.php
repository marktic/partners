<?php

declare(strict_types=1);

?>

<?php if (isset($item) || isset($this->item)): ?>
<div class="d-grid gap-6">
    <div class="row">
        <div class="col-12">
            <?= $this->load('/mkt_partners-categories/modules/panels/item-details', ['item' => $item ?? $this->item]); ?>
        </div>
        <div class="col-12">
            <?= $this->load('/mkt_partners-categories/modules/item/site-items', [
                'siteItems' => $siteItems ?? [],
                'addUrl' => $addSiteItemUrl,
            ]); ?>
        </div>
    </div>
</div>
<?php endif; ?>
