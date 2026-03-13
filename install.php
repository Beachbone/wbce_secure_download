<?php
/**
 * Secure Download Ultimate – install.php
 *
 * @module    secure_download
 * @version   4.5.0
 * @author    WBCE Community
 * @copyright Copyright (C) 2026 WBCE Community
 * @license   GNU General Public License v2 or later
 * @platform  WBCE 1.6.5+
 */
defined('WB_PATH') or die("This file can't be accessed directly!");

$database->query("DROP TABLE IF EXISTS `".TABLE_PREFIX."mod_secure_download` ");
$database->query("CREATE TABLE `".TABLE_PREFIX."mod_secure_download` (
    `section_id` INT NOT NULL DEFAULT '0',
    `page_id` INT NOT NULL DEFAULT '0',
    `filename` VARCHAR(255) NOT NULL DEFAULT '',
    `form_title` VARCHAR(255) NOT NULL DEFAULT '',
    `form_description` TEXT NULL,
    `success_text` TEXT NULL,
    `warn_limit` INT NOT NULL DEFAULT '1',
    `is_active` INT NOT NULL DEFAULT '1',
    `error_url` VARCHAR(255) NOT NULL DEFAULT '',
    `token_blocks` TINYINT UNSIGNED NOT NULL DEFAULT '4',
    PRIMARY KEY (`section_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$database->query("DROP TABLE IF EXISTS `".TABLE_PREFIX."mod_secure_download_codes` ");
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

// Upload-Verzeichnis anlegen und gegen Direktzugriff absichern
$sd_dir = WB_PATH . MEDIA_DIRECTORY . '/secure_downloads';
if (!is_dir($sd_dir)) {
    mkdir($sd_dir, 0755, true);
}
$htaccess = $sd_dir . '/.htaccess';
if (!file_exists($htaccess)) {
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