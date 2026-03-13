<?php
/**
 * Secure Download Ultimate – uninstall.php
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
$database->query("DROP TABLE IF EXISTS `".TABLE_PREFIX."mod_secure_download_codes` ");