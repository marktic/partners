<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString;

$logoUrl = $itemLogoUrls[$item->id];
?>
<tr>
    <td class="cell-t2">
        <?php if ($logoUrl): ?>
            <img src="<?= EncodedHtmlString::encode($logoUrl); ?>" alt="" loading="lazy" class="partner-table-logo">
        <?php endif; ?>
    </td>
    <td><a href="<?= EncodedHtmlString::encode($itemViewUrls[$item->id]); ?>"><?= EncodedHtmlString::encode($item->name); ?></a></td>
    <td><?= EncodedHtmlString::encode($item->label); ?></td>
    <td><?= EncodedHtmlString::encode($item->url); ?></td>
</tr>
