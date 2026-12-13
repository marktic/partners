<?php

declare(strict_types=1);

namespace Marktic\Partners\Tests;

use PDO;
use Phinx\Db\Adapter\SQLiteAdapter;
use PHPUnit\Framework\TestCase;

class TenantMigrationTest extends TestCase
{
    public function test_migration_removes_legacy_category_and_adds_nullable_tenant_fields(): void
    {
        require_once PROJECT_BASE_PATH . '/database/migrations/20261018000004_add_tenants_and_remove_partner_category.php';

        $db = new PDO('sqlite::memory:');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->exec('PRAGMA foreign_keys = ON');
        $db->exec('CREATE TABLE mkt_partners_partners (id INTEGER PRIMARY KEY, name TEXT, id_category BIGINT)');
        $db->exec('CREATE INDEX partner_category ON mkt_partners_partners (id_category)');
        $db->exec('CREATE TABLE mkt_partners_sites (id INTEGER PRIMARY KEY, name TEXT)');
        $db->exec('CREATE TABLE mkt_partners_site_items (id INTEGER PRIMARY KEY, id_partner INTEGER REFERENCES mkt_partners_partners(id) ON DELETE CASCADE)');
        $db->exec("INSERT INTO mkt_partners_partners VALUES (1, 'Acme', 7)");
        $db->exec("INSERT INTO mkt_partners_sites VALUES (1, 'Site')");
        $db->exec('INSERT INTO mkt_partners_site_items VALUES (1, 1)');

        $adapter = new SQLiteAdapter([]);
        $adapter->setConnection($db);
        $migration = new \AddTenantsAndRemovePartnerCategory('test', 20261018000004);
        $migration->setAdapter($adapter);
        $migration->up();

        foreach (['mkt_partners_partners', 'mkt_partners_sites'] as $table) {
            $row = $db->query("SELECT * FROM $table")->fetch(PDO::FETCH_ASSOC);
            self::assertArrayHasKey('tenant', $row);
            self::assertArrayHasKey('tenant_id', $row);
            self::assertNull($row['tenant']);
            self::assertNull($row['tenant_id']);
        }
        $partner = $db->query('SELECT * FROM mkt_partners_partners')->fetch(PDO::FETCH_ASSOC);
        self::assertSame('Acme', $partner['name']);
        self::assertArrayNotHasKey('id_category', $partner);
        self::assertSame(1, (int) $db->query('SELECT COUNT(*) FROM mkt_partners_site_items')->fetchColumn());

        $migration->down();
        $partner = $db->query('SELECT * FROM mkt_partners_partners')->fetch(PDO::FETCH_ASSOC);
        self::assertArrayHasKey('id_category', $partner);
        self::assertNull($partner['id_category']);
        self::assertArrayNotHasKey('tenant', $partner);
        self::assertSame(1, (int) $db->query('SELECT COUNT(*) FROM mkt_partners_site_items')->fetchColumn());
    }
}
