<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString;
?>
<thead>
    <tr>
        <th><?= EncodedHtmlString::encode(translator()->trans('mkt_partners-partners.labels.logo')); ?></th>
        <th><?= EncodedHtmlString::encode(translator()->trans('mkt_partners-partners.labels.name')); ?></th>
        <th><?= EncodedHtmlString::encode(translator()->trans('mkt_partners-partners.labels.label')); ?></th>
        <th><?= EncodedHtmlString::encode(translator()->trans('mkt_partners-partners.labels.url')); ?></th>
    </tr>
</thead>
