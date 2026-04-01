<?php
/**
 * Secure Download – download.php
 *
 * @module    secure_download
 * @version   4.5.5
 * @author    WBCE Community
 * @copyright Copyright (C) 2026 WBCE Community
 * @license   GNU General Public License v2 or later
 * @platform  WBCE 1.6.5+
 */
require('../../config.php');
require_once file_exists(__DIR__.'/languages/'.LANGUAGE.'.php')
    ? __DIR__.'/languages/'.LANGUAGE.'.php'
    : __DIR__.'/languages/EN.php';

$s_id  = (int)($_GET['sid'] ?? 0);
$c_id  = (int)($_GET['cid'] ?? 0);
$token = (string)($_GET['t'] ?? '');

// Sektion laden (nur für warn_limit, is_active und error_url)
$data = $database->query(
    "SELECT warn_limit, error_url FROM ".TABLE_PREFIX."mod_secure_download WHERE section_id = $s_id AND is_active = 1"
)->fetchRow();

function sd_deny($error_url) {
    if ($error_url !== '') {
        header('Location: ' . preg_replace('/[\r\n]/', '', $error_url));
    } else {
        http_response_code(403);
        echo MOD_SD_ERR_DENIED;
    }
    exit;
}

if (!$data) sd_deny('');

$error_url = $data['error_url'] ?? '';
$base_dir  = realpath(WB_PATH . MEDIA_DIRECTORY . '/secure_downloads');
if (!$base_dir) sd_deny($error_url);

// Atomare Transaktion: Einmal-Token validieren + konsumieren + Limit prüfen
$database->query("START TRANSACTION");

$row = $database->query(
    "SELECT downloads, download_token, token_expires, filename, is_active
     FROM ".TABLE_PREFIX."mod_secure_download_codes
     WHERE id = $c_id AND section_id = $s_id FOR UPDATE"
)->fetchRow();

// Dateipfad aus dem Code-Eintrag lesen (jeder Code hat seine eigene Datei)
$f_name   = $row ? basename($row['filename'] ?? '') : '';
$real_file = $f_name !== '' ? realpath($base_dir . DIRECTORY_SEPARATOR . $f_name) : false;

$token_ok = $row
    && !empty($row['download_token'])
    && hash_equals((string)$row['download_token'], $token)
    && (int)$row['token_expires'] >= time()
    && (int)($row['is_active'] ?? 1) === 1
    && (int)$row['downloads'] < (int)$data['warn_limit']
    && $real_file !== false
    && strncmp($real_file, $base_dir . DIRECTORY_SEPARATOR, strlen($base_dir) + 1) === 0
    && file_exists($real_file);

if (!$token_ok) {
    $database->query("ROLLBACK");
    sd_deny($error_url);
}

// Token konsumieren und Zähler erhöhen – in einem einzigen UPDATE
$database->query(
    "UPDATE ".TABLE_PREFIX."mod_secure_download_codes
     SET downloads = downloads + 1, download_token = NULL, token_expires = NULL
     WHERE id = $c_id"
);
$database->query("COMMIT");

// Datei ausliefern
session_write_close();
while (ob_get_level() && ob_end_clean()) {}
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($real_file) . '"');
header('Content-Length: ' . filesize($real_file));
header('Cache-Control: no-cache, must-revalidate');
$fp = fopen($real_file, 'rb');
fpassthru($fp);
fclose($fp);
exit;
