<?php

declare(strict_types=1);

use Marktic\Partners\Utility\PartnersModels;

$category = $item ?? $this->item;
$siteItemsManager = PartnersModels::siteItems();
$siteItems = $siteItems ?? [];
$addParams = ['id_category' => $category->id];
if ($category->id_site) {
    $addParams['id_site'] = $category->id_site;
}
$addUrl = $siteItemsManager->compileURL('Add', $addParams);
$partnerManager = PartnersModels::partners();
$escape = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<section class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><?= $escape($siteItemsManager->getLabel('title')); ?></h3>
        <a class="btn btn-primary" href="<?= $escape($addUrl); ?>"><?= $escape($siteItemsManager->getLabel('add')); ?></a>
    </div>
    <div class="card-body">
        <?php if (count($siteItems) === 0): ?>
            <p class="text-muted mb-0"><?= $escape($siteItemsManager->getMessage('dnx')); ?></p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($siteItems as $siteItem): ?>
                    <?php $partner = $partnerManager->findOne($siteItem->id_partner); ?>
                    <?php if ($partner): ?>
                        <?php $logoUrl = $partner->getLogoUrl(); ?>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="card h-100">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <?php if ($logoUrl): ?>
                                        <a href="<?= $escape($partner->getViewURL()); ?>">
                                            <img src="<?= $escape($logoUrl); ?>" alt="<?= $escape($partner->name); ?>" style="max-width: 120px; max-height: 80px;">
                                        </a>
                                    <?php endif; ?>
                                    <div>
                                        <a href="<?= $escape($partner->getViewURL()); ?>"><?= $escape($partner->label ?: $partner->name); ?></a>
                                        <?php if ($siteItem->label): ?>
                                            <div class="text-muted"><?= $escape($siteItem->label); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <a class="btn btn-sm btn-outline-secondary" href="<?= $escape($siteItem->getEditURL()); ?>"><?= $escape(translator()->trans('edit')); ?></a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>