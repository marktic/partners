<?php

use Marktic\Partners\Partners\Models\Partner;
use Nip\Utility\EncodedHtmlString;

/** @var Partner[] $items */
?>
<div class="partner-logo-carousel">
    <?php foreach ($items as $item): ?>
        <?php $url = $item->url ?: ($item->metadata['website'] ?? null); ?>
        <?php $logo = $item->getLogoUrl(); ?>
        <?php if ($logo): ?>
            <?php if ($url): ?><a href="<?= EncodedHtmlString::encode($url); ?>" target="_blank" rel="noopener"><?php endif; ?>
                <img src="<?= EncodedHtmlString::encode($logo); ?>" alt="<?= EncodedHtmlString::encode($item->label ?: $item->name); ?>" />
            <?php if ($url): ?></a><?php endif; ?>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
