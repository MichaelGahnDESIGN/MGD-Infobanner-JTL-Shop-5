<?php

declare(strict_types=1);

namespace Plugin\MGD_Infobanner\Migrations;

use JTL\Plugin\Migration;
use JTL\Update\IMigration;

/**
 * Eine kleine Tabelle für alle Banner Einstellungen
 */
class Migration20261203000000 extends Migration implements IMigration
{
    public function up(): void
    {
        $this->execute(
            'CREATE TABLE IF NOT EXISTS xplugin_mgd_infobanner ('
            . 'id TINYINT UNSIGNED NOT NULL PRIMARY KEY, '
            . 'data MEDIUMTEXT NOT NULL'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
    }

    public function down(): void
    {
        if ($this->doDeleteData()) {
            $this->execute('DROP TABLE IF EXISTS xplugin_mgd_infobanner');
        }
    }
}
