<?php

declare(strict_types=1);

$item = $item ?? $this->item;
$model = $item->getManager();
$escape = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<table class="details table table-striped">
    <tbody>
        <tr>
            <td class="name"><?= $escape($model->getLabel('name')); ?>:</td>
            <td class="value"><?= $escape($item->name); ?></td>
        </tr>
        <tr>
            <td class="name"><?= $escape($model->getLabel('label')); ?>:</td>
            <td class="value"><?= $escape($item->label); ?></td>
        </tr>
        <tr>
            <td class="name"><?= $escape($model->getLabel('url')); ?>:</td>
            <td class="value"><?= $escape($item->url); ?></td>
        </tr>
    </tbody>
</table>