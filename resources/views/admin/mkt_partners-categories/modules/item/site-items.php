<?php

declare(strict_types=1);

use Marktic\Partners\Utility\PartnersModels;
use Nip\Utility\EncodedHtmlString;

$siteItemsManager = PartnersModels::siteItems();
$siteItems = $siteItems ?? [];
$partnerManager = PartnersModels::partners();
?>
<section class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><?= EncodedHtmlString::encode($siteItemsManager->getLabel('title')); ?></h3>
        <a class="btn btn-primary" href="<?= EncodedHtmlString::encode($addUrl); ?>"><?= EncodedHtmlString::encode($siteItemsManager->getLabel('add')); ?></a>
    </div>
    <div class="card-body">
        <?php if (count($siteItems) === 0): ?>
            <p class="text-muted mb-0"><?= EncodedHtmlString::encode($siteItemsManager->getMessage('dnx')); ?></p>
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
                                        <a href="<?= EncodedHtmlString::encode($partner->getViewURL()); ?>">
                                            <img src="<?= EncodedHtmlString::encode($logoUrl); ?>" alt="<?= EncodedHtmlString::encode($partner->name); ?>" style="max-width: 120px; max-height: 80px;">
                                        </a>
                                    <?php endif; ?>
                                    <div>
                                        <a href="<?= EncodedHtmlString::encode($partner->getViewURL()); ?>"><?= EncodedHtmlString::encode($partner->label ?: $partner->name); ?></a>
                                        <?php if ($siteItem->label): ?>
                                            <div class="text-muted"><?= EncodedHtmlString::encode($siteItem->label); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <a class="btn btn-sm btn-outline-secondary" href="<?= EncodedHtmlString::encode($siteItem->getEditURL()); ?>"><?= EncodedHtmlString::encode(translator()->trans('edit')); ?></a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>