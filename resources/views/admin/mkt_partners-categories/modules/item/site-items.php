<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString as Html;

$edit = Html::encode(translator()->trans('edit'));
?>
<section class="card border" data-category="<?= (int) $category['id']; ?>">
    <div class="card-header d-flex align-items-center flex-wrap gap-2">
        <?php if ($sortable): ?>
            <span class="category-handle fs-4 px-2">⠿</span>
        <?php endif; ?>
        <h4 class="mb-0 me-auto">
            <a href="<?= Html::encode($category['viewUrl']); ?>"><?= Html::encode($category['name']); ?></a>
        </h4>
        <a class="btn btn-sm btn-outline-secondary" href="<?= Html::encode($category['editUrl']); ?>"><?= $edit; ?></a>
        <a class="btn btn-sm btn-outline-primary"
           <?php if ($sortable): ?>data-bs-toggle="modalForm" data-bs-target="#modalForm"<?php endif; ?>
           href="<?= Html::encode($category['addUrl']); ?>"><?= Html::encode($addItem); ?></a>
    </div>
    <div class="partner-items d-flex flex-wrap gap-3 p-3">
        <span class="partner-empty text-muted align-self-center"><?= Html::encode($emptyItems); ?></span>
        <?php foreach ($category['cards'] as $siteItem): ?>
            <div class="card border p-2" data-item="<?= (int) $siteItem['id']; ?>">
                <div class="d-flex align-items-center justify-content-between">
                    <?php if ($sortable): ?>
                        <span class="item-handle fs-4 px-2">⠿</span>
                    <?php endif; ?>
                    <a class="btn btn-sm btn-outline-secondary" href="<?= Html::encode($siteItem['editUrl']); ?>"><?= $edit; ?></a>
                </div>
                <?php if ($siteItem['partnerUrl']): ?>
                    <a class="text-center" href="<?= Html::encode($siteItem['partnerUrl']); ?>">
                        <?php if ($siteItem['logo']): ?>
                            <img class="d-block mx-auto my-2" src="<?= Html::encode($siteItem['logo']); ?>" alt="<?= Html::encode($siteItem['partnerName']); ?>">
                        <?php endif; ?>
                        <?= Html::encode($siteItem['partnerName']); ?>
                    </a>
                <?php endif; ?>
                <small class="text-center text-muted"><?= Html::encode((string) $siteItem['label']); ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</section>
