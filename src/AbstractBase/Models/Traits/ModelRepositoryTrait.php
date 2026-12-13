<?php

declare(strict_types=1);

namespace Marktic\Partners\AbstractBase\Models\Traits;

use Marktic\Partners\Utility\PackageConfig;

trait ModelRepositoryTrait
{
    use BaseRepositoryTrait;

    public function getTable(): string
    {
        return PackageConfig::tableName(static::TABLE, static::TABLE);
    }

    public function generateMorphName()
    {
        return $this->getController();
    }

    public function getModelNamespace(): string
    {
        return (new \ReflectionClass(self::class))->getNamespaceName();
    }

    protected function initRelations(): void
    {
        parent::initRelations();

        $this->initRelationsPartners();
    }

    protected function initRelationsPartners(): void
    {
    }
}
