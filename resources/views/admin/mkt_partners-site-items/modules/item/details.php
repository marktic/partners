<?php

declare(strict_types=1);

$item = $item ?? $this->item;
$model = $item->getManager();
$escape = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<table class="details table table-striped">
    <tbody>
        <tr>
            <td class="name"><?= $escape($model->getLabel('label')); ?>:</td>
            <td class="value"><?= $escape($item->label); ?></td>
        </tr>
        <tr>
            <td class="name"><?= $escape($model->getLabel('id_partner')); ?>:</td>
            <td class="value"><?= $escape($item->id_partner); ?></td>
        </tr>
        <tr>
            <td class="name"><?= $escape($model->getLabel('id_site')); ?>:</td>
            <td class="value"><?= $escape($item->id_site); ?></td>
        </tr>
        <tr>
            <td class="name"><?= $escape($model->getLabel('id_category')); ?>:</td>
            <td class="value"><?= $escape($item->id_category); ?></td>
        </tr>
    </tbody>
</table>