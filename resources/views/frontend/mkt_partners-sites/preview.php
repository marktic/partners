<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString as Html;

?>
<div class="partner-site-preview">
    <h3><?= Html::encode($title); ?></h3>
    <?php if ($content === ''): ?>
        <p class="text-muted"><?= Html::encode($emptyMessage); ?></p>
    <?php else: ?>
        <?= $content ?>
    <?php endif; ?>
</div>
