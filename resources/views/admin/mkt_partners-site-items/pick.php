<?php

declare(strict_types=1);

use Nip\Utility\EncodedHtmlString as Html;

?>
<h5><?= Html::encode($categoryName); ?></h5>
<?php if (!$options): ?>
    <p class="text-muted"><?= Html::encode($emptyMessage); ?></p>
<?php else: ?>
    <form method="post" action="<?= Html::encode($submitUrl); ?>" class="partner-picker">
        <?php if ($error): ?>
            <div class="alert alert-warning" role="alert"><?= Html::encode($error); ?></div>
        <?php endif; ?>
        <div class="list-group overflow-auto mb-3">
            <?php foreach ($options as $option): ?>
                <label class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                    <input type="checkbox" class="form-check-input m-0" name="partners[]" value="<?= (int) $option['id']; ?>">
                    <?php if ($option['logo']): ?>
                        <img src="<?= Html::encode($option['logo']); ?>" alt="" loading="lazy">
                    <?php endif; ?>
                    <span>
                        <?= Html::encode($option['name']); ?>
                        <?php if ($option['label'] && $option['label'] !== $option['name']): ?>
                            <small class="d-block text-muted"><?= Html::encode($option['label']); ?></small>
                        <?php endif; ?>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
        <div class="text-end">
            <button type="submit" class="btn btn-primary"><?= Html::encode($submitLabel); ?></button>
        </div>
    </form>
<?php endif; ?>
