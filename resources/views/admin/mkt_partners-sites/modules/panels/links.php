<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString as Html;

?>
<section class="card">
    <div class="card-header">
        <h3 class="card-title mb-0"><?= Html::encode($heading); ?></h3>
    </div>
    <div class="card-body d-flex flex-wrap gap-2">
        <?php foreach ($links as $link): ?>
            <a class="btn btn-outline-primary" href="<?= Html::encode($link['url']); ?>"
               target="_blank" rel="noopener">
                <?= Html::encode($link['label']); ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
