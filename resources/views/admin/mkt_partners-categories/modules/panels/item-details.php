<?php

declare(strict_types=1);

use ByTIC\AdminBase\Screen\Actions\Dto\ButtonAction;
use ByTIC\AdminBase\Widgets\Cards\Card;
use ByTIC\Icons\Icons;

$item = $item ?? $this->item;
$model = $item->getManager();
$card = Card::make()
    ->withTitle($model->getLabel('title.singular'))
    ->withIcon(Icons::list_ul())
    ->addHeaderTool(
        ButtonAction::make()
            ->setUrl($item->getEditURL())
            ->addHtmlClass('btn-xs')
            ->setLabel(translator()->trans('edit'))
    )
    ->wrapBody(false)
    ->withView($this)
    ->withViewContent('/mkt_partners-categories/modules/item/details', ['item' => $item]);
?>
<?= $card->render(); ?>