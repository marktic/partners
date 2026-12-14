<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString;

$item = $item ?? $this->item;
$model = $item->getManager();
?>
<table class="details table table-striped">
    <tbody>
        <tr>
            <td class="name"><?= EncodedHtmlString::encode($model->getLabel('label')); ?>:</td>
            <td class="value"><?= EncodedHtmlString::encode($item->label); ?></td>
        </tr>
        <tr>
            <td class="name"><?= EncodedHtmlString::encode($model->getLabel('id_partner')); ?>:</td>
            <td class="value"><?= EncodedHtmlString::encode($item->id_partner); ?></td>
        </tr>
        <tr>
            <td class="name"><?= EncodedHtmlString::encode($model->getLabel('id_site')); ?>:</td>
            <td class="value"><?= EncodedHtmlString::encode($item->id_site); ?></td>
        </tr>
        <tr>
            <td class="name"><?= EncodedHtmlString::encode($model->getLabel('id_category')); ?>:</td>
            <td class="value"><?= EncodedHtmlString::encode($item->id_category); ?></td>
        </tr>
    </tbody>
</table>