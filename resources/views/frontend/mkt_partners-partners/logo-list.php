<?php

use Marktic\Partners\Partners\Models\Partner;
use Nip\Utility\EncodedHtmlString;

/** @var Partner[] $items */
?>
<ul class="partner-logo-list">
    <?php foreach ($items as $item): ?>
        <?php $url = $item->url ?: ($item->metadata['website'] ?? null); ?>
        <li>
            <?php if ($url): ?><a href="<?= EncodedHtmlString::encode($url); ?>" target="_blank" rel="noopener"><?php endif; ?>
                <?php $logo = $item->getLogoUrl(); ?>
                <?php if ($logo): ?>
                    <img src="<?= EncodedHtmlString::encode($logo); ?>" alt="<?= EncodedHtmlString::encode($item->label ?: $item->name); ?>" />
                <?php else: ?>
                    <?= EncodedHtmlString::encode($item->label ?: $item->name); ?>
                <?php endif; ?>
            <?php if ($url): ?></a><?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
