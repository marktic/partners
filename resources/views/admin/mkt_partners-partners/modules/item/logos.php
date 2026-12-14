<?php

declare(strict_types=1);

use ByTIC\MediaLibraryModule\MediaModule;
use Marktic\Partners\Partners\Models\Partner;

/** @var Partner $item */
?>
<div class="partner-logo-gallery">
    <?= MediaModule::getAdminPanelForModel($item, $this, 'logos'); ?>
</div>
