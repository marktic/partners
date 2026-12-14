<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString as Html;

?>
<section class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><?= Html::encode($title); ?></h3>
        <?php if ($sortUrl): ?>
            <a class="btn btn-primary" data-bs-toggle="modalForm" data-bs-target="#modalForm"
               href="<?= Html::encode($addUrl); ?>">
                <?= Html::encode($addCategory); ?>
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body d-grid gap-3" id="partner-categories" data-order-url="<?= Html::encode($sortUrl); ?>"
         data-error="<?= Html::encode($sortError); ?>">
        <?php if (!$groups): ?>
            <p class="text-muted mb-0"><?= Html::encode($emptyCategories); ?></p>
        <?php endif; ?>
        <?php foreach ($groups as $category): ?>
            <?= $this->load('/mkt_partners-categories/modules/item/site-items', [
                'category' => $category,
                'addItem' => $addItem,
                'emptyItems' => $emptyItems,
                'sortable' => (bool) $sortUrl,
            ]); ?>
        <?php endforeach; ?>
    </div>
</section>
