<?php

declare(strict_types=1);

use Marktic\Partners\Utility\PartnersModels;
use Nip\Utility\EncodedHtmlString;

$site = $item ?? $this->item;
$categoryManager = PartnersModels::categories();
$addUrl = $categoryManager->compileURL('Add', ['id_site' => $site->id]);
?>
<section class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><?= EncodedHtmlString::encode($categoryManager->getLabel('title')); ?></h3>
        <a class="btn btn-primary" href="<?= EncodedHtmlString::encode($addUrl); ?>"><?= EncodedHtmlString::encode($categoryManager->getLabel('add')); ?></a>
    </div>
    <div class="card-body">
        <?php if (count($categories) === 0): ?>
            <p class="text-muted mb-0"><?= EncodedHtmlString::encode($categoryManager->getMessage('dnx')); ?></p>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach ($categories as $category): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="<?= EncodedHtmlString::encode($category->getViewURL()); ?>"><?= EncodedHtmlString::encode($category->name); ?></a>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= EncodedHtmlString::encode($category->getEditURL()); ?>"><?= EncodedHtmlString::encode(translator()->trans('edit')); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>