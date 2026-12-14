<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString as Html;

?>
<div class="partner-site-preview">
    <h3><?= Html::encode($title); ?></h3>
    <?php if (!$groups): ?>
        <p class="text-muted"><?= Html::encode($emptyMessage); ?></p>
    <?php endif; ?>
    <?php foreach ($groups as $group): ?>
        <section class="mt-4">
            <h4><?= Html::encode($group['name']); ?></h4>
            <?= $this->load($template, ['items' => $group['items']]); ?>
        </section>
    <?php endforeach; ?>
</div>
