<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString;
?>
<thead>
    <tr>
        <th><?= EncodedHtmlString::encode(translator()->trans('mkt_partners-site-items.labels.label')); ?></th>
        <th><?= EncodedHtmlString::encode(translator()->trans('mkt_partners-site-items.labels.id_partner')); ?></th>
        <th><?= EncodedHtmlString::encode(translator()->trans('mkt_partners-site-items.labels.id_site')); ?></th>
        <th><?= EncodedHtmlString::encode(translator()->trans('mkt_partners-site-items.labels.id_category')); ?></th>
    </tr>
</thead>
