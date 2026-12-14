<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString;

?>
<tr>
    <td><a href="<?= EncodedHtmlString::encode($item->getViewURL()); ?>"><?= EncodedHtmlString::encode($item->name); ?></a></td>
</tr>
