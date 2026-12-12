<?php

declare(strict_types=1);
?>
<?= $this->load(
    'AdminBase::/abstract/edit',
    ['add' => true]
); ?>

<?= $this->load('MarkticPartners::/mkt_partners-partners/modules/item/logos', ['item' => $this->item]); ?>
