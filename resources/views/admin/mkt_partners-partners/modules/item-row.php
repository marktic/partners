<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString;

$logoUrl = $itemLogoUrls[$item->id];
?>
<tr>
    <td class="cell-t2">
        <?php if ($logoUrl): ?>
            <img src="<?= EncodedHtmlString::encode($logoUrl); ?>" alt="" loading="lazy" style="max-width: 80px; max-height: 40px;">
        <?php endif; ?>
    </td>
    <td><a href="<?= EncodedHtmlString::encode($itemViewUrls[$item->id]); ?>"><?= EncodedHtmlString::encode($item->name); ?></a></td>
    <td><?= EncodedHtmlString::encode($item->label); ?></td>
    <td><?= EncodedHtmlString::encode($item->url); ?></td>
</tr>
