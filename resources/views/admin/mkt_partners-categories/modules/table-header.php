<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString;
?>
<thead>
    <tr>
        <th><?= EncodedHtmlString::encode(translator()->trans('mkt_partners-categories.labels.name')); ?></th>
        <th><?= EncodedHtmlString::encode(translator()->trans('mkt_partners-categories.labels.id_site')); ?></th>
    </tr>
</thead>
