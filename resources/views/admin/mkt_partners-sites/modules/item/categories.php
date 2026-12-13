<?php

declare(strict_types=1);

use Marktic\Partners\Utility\PartnersModels;

$site = $item ?? $this->item;
$categoryManager = PartnersModels::categories();
$addUrl = $categoryManager->compileURL('Add', ['id_site' => $site->id]);
$escape = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<section class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><?= $escape($categoryManager->getLabel('title')); ?></h3>
        <a class="btn btn-primary" href="<?= $escape($addUrl); ?>"><?= $escape($categoryManager->getLabel('add')); ?></a>
    </div>
    <div class="card-body">
        <?php if (count($categories) === 0): ?>
            <p class="text-muted mb-0"><?= $escape($categoryManager->getMessage('dnx')); ?></p>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach ($categories as $category): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="<?= $escape($category->getViewURL()); ?>"><?= $escape($category->name); ?></a>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= $escape($category->getEditURL()); ?>"><?= $escape(translator()->trans('edit')); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>