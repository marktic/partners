<?php

declare(strict_types=1);

use ByTIC\MediaLibraryModule\MediaModule;
use Marktic\Partners\Partners\Models\Partner;

/** @var Partner $item */
?>
<?= MediaModule::getAdminPanelForModel($item, $this, 'logos'); ?>
