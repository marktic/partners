<?php

use Marktic\Partners\Partners\Models\Partner;
use Nip\Utility\EncodedHtmlString;

/** @var Partner[] $items */
?>
<?php if (count($items) === 0): ?>
    <?= $this->load('/partials/empty', ['message' => translator()->trans('mkt_partners-partners.messages.dnx')]); ?>
<?php endif; ?>
<div class="partners-grid">
    <?php foreach ($items as $item): ?>
        <?php $logo = $item->getLogoUrl(); ?>
        <?php $url = $item->url ?: ($item->metadata['website'] ?? null); ?>
        <div class="partner-item">
            <?php if ($logo): ?>
                <?php if ($url): ?><a href="<?= EncodedHtmlString::encode($url); ?>" target="_blank" rel="noopener"><?php endif; ?>
                    <img src="<?= EncodedHtmlString::encode($logo); ?>" alt="<?= EncodedHtmlString::encode($item->label ?: $item->name); ?>" class="partner-logo" />
                <?php if ($url): ?></a><?php endif; ?>
            <?php else: ?>
                <?php if ($url): ?><a href="<?= EncodedHtmlString::encode($url); ?>" target="_blank" rel="noopener"><?php endif; ?>
                    <span class="partner-name"><?= EncodedHtmlString::encode($item->label ?: $item->name); ?></span>
                <?php if ($url): ?></a><?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
