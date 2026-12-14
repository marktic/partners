<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString;

$item = $item ?? $this->item;
$model = $item->getManager();
?>
<table class="details table table-striped">
    <tbody>
        <tr>
            <td class="name"><?= EncodedHtmlString::encode($model->getLabel('name')); ?>:</td>
            <td class="value"><?= EncodedHtmlString::encode($item->name); ?></td>
        </tr>
        <tr>
            <td class="name"><?= EncodedHtmlString::encode($model->getLabel('label')); ?>:</td>
            <td class="value"><?= EncodedHtmlString::encode($item->label); ?></td>
        </tr>
        <tr>
            <td class="name"><?= EncodedHtmlString::encode($model->getLabel('url')); ?>:</td>
            <td class="value"><?= EncodedHtmlString::encode($item->url); ?></td>
        </tr>
    </tbody>
</table>