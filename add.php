<?php
/**
 * Secure Download – add.php
 *
 * @module    secure_download
 * @version   4.5.5
 * @author    WBCE Community
 * @copyright Copyright (C) 2026 WBCE Community
 * @license   GNU General Public License v2 or later
 * @platform  WBCE 1.6.5+
 */
defined('WB_PATH') or die("This file can't be accessed directly!");

require_once file_exists(__DIR__.'/languages/'.LANGUAGE.'.php')
    ? __DIR__.'/languages/'.LANGUAGE.'.php'
    : __DIR__.'/languages/EN.php';

// Standardwerte für eine neue Sektion setzen
$database->query("INSERT INTO ".TABLE_PREFIX."mod_secure_download (
    section_id,
    page_id,
    form_title,
    form_description,
    success_text,
    warn_limit,
    is_active
) VALUES (
    '".(int)$section_id."',
    '".(int)$page_id."',
    '".$database->escapeString(MOD_SD_DEFAULT_TITLE)."',
    '".$database->escapeString(MOD_SD_DEFAULT_DESC)."',
    '".$database->escapeString(MOD_SD_DEFAULT_SUCCESS)."',
    1,
    1
)");