<?php
/**
 * Secure Download Ultimate – export.php
 *
 * @module    secure_download
 * @version   4.5.0
 * @author    WBCE Community
 * @copyright Copyright (C) 2026 WBCE Community
 * @license   GNU General Public License v2 or later
 * @platform  WBCE 1.6.5+
 */
require('../../config.php');
require_once(WB_PATH.'/framework/class.admin.php');
require_once file_exists(__DIR__.'/languages/'.LANGUAGE.'.php')
    ? __DIR__.'/languages/'.LANGUAGE.'.php'
    : __DIR__.'/languages/EN.php';
$admin = new admin('Pages', 'pages_modify', false);
if (!$admin->is_authenticated() || !$admin->isAdmin() || !$admin->checkFTAN('GET')) {
    die(MOD_SD_ERR_DENIED);
}
$s_id = (int)$_GET['section_id'];

$section = $database->query(
    "SELECT warn_limit FROM ".TABLE_PREFIX."mod_secure_download WHERE section_id = '$s_id'"
)->fetchRow();
$warn_limit = $section ? (int)$section['warn_limit'] : 1;

while (ob_get_level() && ob_end_clean()) {}
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="codes_'.$s_id.'.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM für Excel
fputcsv($out, [MOD_SD_CSV_ID, MOD_SD_CSV_TOKEN, MOD_SD_CSV_FILE, MOD_SD_CSV_DL, MOD_SD_CSV_LIMIT, MOD_SD_CSV_STATUS], ';');
$res = $database->query(
    "SELECT id, token, filename, downloads FROM ".TABLE_PREFIX."mod_secure_download_codes
     WHERE section_id = '$s_id' ORDER BY id ASC"
);
while ($r = $res->fetchRow()) {
    $status = ((int)$r['downloads'] >= $warn_limit) ? MOD_SD_CSV_BLOCKED : MOD_SD_CSV_ACTIVE;
    fputcsv($out, [
        $r['id'],
        $r['token'],
        $r['filename'],
        $r['downloads'],
        $warn_limit,
        $status,
    ], ';');
}
fclose($out);
exit;
