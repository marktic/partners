<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class AddTenantsAndRemovePartnerCategory extends AbstractMigration
{
    public function up(): void
    {
        foreach (['mkt_partners_partners', 'mkt_partners_sites'] as $tableName) {
            $this->table($tableName)
                ->addColumn('tenant_id', 'biginteger', ['null' => true, 'default' => null])
                ->addColumn('tenant', 'string', ['limit' => 255, 'null' => true, 'default' => null])
                ->addIndex(['tenant_id', 'tenant'])
                ->update();
        }

        $this->table('mkt_partners_partners')
            ->removeIndex(['id_category'])
            ->removeColumn('id_category')
            ->update();
    }

    public function down(): void
    {
        $this->table('mkt_partners_partners')
            ->addColumn('id_category', 'biginteger', ['signed' => false, 'null' => true, 'default' => null])
            ->addIndex(['id_category'])
            ->update();

        foreach (['mkt_partners_partners', 'mkt_partners_sites'] as $tableName) {
            $this->table($tableName)
                ->removeIndex(['tenant_id', 'tenant'])
                ->removeColumn('tenant_id')
                ->removeColumn('tenant')
                ->update();
        }
    }
}
