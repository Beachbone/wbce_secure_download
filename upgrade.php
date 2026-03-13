<?php
/**
 * Secure Download Ultimate – upgrade.php
 *
 * @module    secure_download
 * @version   4.5.0
 * @author    WBCE Community
 * @copyright Copyright (C) 2026 WBCE Community
 * @license   GNU General Public License v2 or later
 * @platform  WBCE 1.6.5+
 */
defined('WB_PATH') or die("This file can't be accessed directly!");

// --- Codes-Tabelle ---
$cols = [];
$res = $database->query("SHOW COLUMNS FROM `".TABLE_PREFIX."mod_secure_download_codes`");
while ($row = $res->fetchRow()) { $cols[] = $row['Field']; }

if (in_array('username', $cols)) {
    // Upgrade von < 3.8.0: Tabelle komplett neu aufbauen (Format inkompatibel)
    $database->query("DROP TABLE IF EXISTS `".TABLE_PREFIX."mod_secure_download_codes`");
    $database->query("CREATE TABLE `".TABLE_PREFIX."mod_secure_download_codes` (
        `id` INT NOT NULL AUTO_INCREMENT,
        `section_id` INT NOT NULL DEFAULT '0',
        `token` VARCHAR(100) NOT NULL DEFAULT '',
        `filename` VARCHAR(255) NOT NULL DEFAULT '',
        `downloads` INT NOT NULL DEFAULT '0',
        `is_active` TINYINT(1) NOT NULL DEFAULT '1',
        `download_token` VARCHAR(64) NULL DEFAULT NULL,
        `token_expires` INT UNSIGNED NULL DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `token` (`token`),
        UNIQUE KEY `download_token` (`download_token`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} else {
    // Upgrade von 3.8.x: nur fehlende Spalten nachziehen
    if (!in_array('download_token', $cols)) {
        $database->query("ALTER TABLE `".TABLE_PREFIX."mod_secure_download_codes`
            ADD COLUMN `download_token` VARCHAR(64) NULL DEFAULT NULL AFTER `downloads`,
            ADD COLUMN `token_expires` INT UNSIGNED NULL DEFAULT NULL AFTER `download_token`,
            ADD UNIQUE KEY `download_token` (`download_token`)");
    }
    if (!in_array('filename', $cols)) {
        $database->query("ALTER TABLE `".TABLE_PREFIX."mod_secure_download_codes`
            ADD COLUMN `filename` VARCHAR(255) NOT NULL DEFAULT '' AFTER `token`");
        $database->query("UPDATE `".TABLE_PREFIX."mod_secure_download_codes` c
            INNER JOIN `".TABLE_PREFIX."mod_secure_download` s ON s.section_id = c.section_id
            SET c.filename = s.filename WHERE c.filename = ''");
    }
    if (!in_array('is_active', $cols)) {
        $database->query("ALTER TABLE `".TABLE_PREFIX."mod_secure_download_codes`
            ADD COLUMN `is_active` TINYINT(1) NOT NULL DEFAULT '1' AFTER `downloads`");
    }
}

// --- Haupt-Tabelle: neue Spalten für 4.0.0 ---
$main_cols = [];
$res2 = $database->query("SHOW COLUMNS FROM `".TABLE_PREFIX."mod_secure_download`");
while ($row = $res2->fetchRow()) { $main_cols[] = $row['Field']; }

if (!in_array('error_url', $main_cols)) {
    $database->query("ALTER TABLE `".TABLE_PREFIX."mod_secure_download`
        ADD COLUMN `error_url` VARCHAR(255) NOT NULL DEFAULT '' AFTER `is_active`");
}
if (!in_array('token_blocks', $main_cols)) {
    $database->query("ALTER TABLE `".TABLE_PREFIX."mod_secure_download`
        ADD COLUMN `token_blocks` TINYINT UNSIGNED NOT NULL DEFAULT 4 AFTER `error_url`");
    // Token-Spalte auf Variable Länge erweitern
    $database->query("ALTER TABLE `".TABLE_PREFIX."mod_secure_download_codes`
        MODIFY COLUMN `token` VARCHAR(100) NOT NULL DEFAULT ''");
}

// .htaccess anlegen falls noch nicht vorhanden (Upgrade von älterer Version)
$sd_dir   = WB_PATH . MEDIA_DIRECTORY . '/secure_downloads';
$htaccess = $sd_dir . '/.htaccess';
if (is_dir($sd_dir) && !file_exists($htaccess)) {
    file_put_contents($htaccess,
        "# Direktzugriff auf Dateien verbieten (Apache 2.2 + 2.4)\n" .
        "<IfModule mod_authz_core.c>\n" .
        "    Require all denied\n" .
        "</IfModule>\n" .
        "<IfModule !mod_authz_core.c>\n" .
        "    Order deny,allow\n" .
        "    Deny from all\n" .
        "</IfModule>\n"
    );
}
