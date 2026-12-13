<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class AddPositionToCategoriesAndSiteItems extends AbstractMigration
{
    public function up(): void
    {
        $this->table('mkt_partners_categories')
            ->addColumn('pos', 'integer', ['signed' => false, 'default' => 0, 'after' => 'name'])
            ->update();

        $this->table('mkt_partners_site_items')
            ->addColumn('pos', 'integer', ['signed' => false, 'default' => 0, 'after' => 'label'])
            ->update();
    }

    public function down(): void
    {
        $this->table('mkt_partners_categories')
            ->removeColumn('pos')
            ->update();

        $this->table('mkt_partners_site_items')
            ->removeColumn('pos')
            ->update();
    }
}