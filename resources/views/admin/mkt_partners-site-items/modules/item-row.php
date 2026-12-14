<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString;

?>
<tr>
    <td><a href="<?= EncodedHtmlString::encode($itemViewUrls[$item->id]); ?>"><?= EncodedHtmlString::encode($item->label ?: '#' . $item->id); ?></a></td>
    <td><?= EncodedHtmlString::encode($item->id_partner); ?></td>
    <td><?= EncodedHtmlString::encode($item->id_site); ?></td>
    <td><?= EncodedHtmlString::encode($item->id_category); ?></td>
</tr>
