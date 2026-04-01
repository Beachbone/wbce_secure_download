<?php
/**
 * Secure Download – save.php
 *
 * @module    secure_download
 * @version   4.5.5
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
$admin = new admin('Pages', 'pages_modify');
$ftan_mode = ($_SERVER['REQUEST_METHOD'] === 'GET') ? 'GET' : 'POST';
if (!$admin->checkFTAN($ftan_mode)) { $admin->print_error(MOD_SD_ERR_FTAN); }

$s_id = isset($_POST['section_id']) ? (int)$_POST['section_id'] : (int)($_GET['section_id'] ?? 0);
$p_id = isset($_POST['page_id'])    ? (int)$_POST['page_id']    : (int)($_GET['page_id']    ?? 0);

// Aktionen (Entsperren / Löschen)
if (isset($_GET['reset_id'])) {
    $database->query("UPDATE ".TABLE_PREFIX."mod_secure_download_codes SET downloads = 0 WHERE id = '".(int)$_GET['reset_id']."' AND section_id = '$s_id'");
    header("Location: ".ADMIN_URL."/pages/modify.php?page_id=".$p_id); exit;
}
if (isset($_GET['delete_id'])) {
    $database->query("DELETE FROM ".TABLE_PREFIX."mod_secure_download_codes WHERE id = '".(int)$_GET['delete_id']."' AND section_id = '$s_id'");
    header("Location: ".ADMIN_URL."/pages/modify.php?page_id=".$p_id); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_selected'])) {
    $ids = array_filter(array_map('intval', (array)($_POST['delete_ids'] ?? [])));
    if (!empty($ids)) {
        $database->query(
            "DELETE FROM ".TABLE_PREFIX."mod_secure_download_codes
             WHERE section_id = '$s_id' AND id IN (".implode(',', $ids).")"
        );
    }
    header("Location: ".ADMIN_URL."/pages/modify.php?page_id=".$p_id); exit;
}
if (isset($_GET['purge_used'])) {
    $limit = (int)$database->query(
        "SELECT warn_limit FROM ".TABLE_PREFIX."mod_secure_download WHERE section_id = '$s_id'"
    )->fetchRow()['warn_limit'];
    $database->query(
        "DELETE FROM ".TABLE_PREFIX."mod_secure_download_codes
         WHERE section_id = '$s_id' AND downloads >= $limit"
    );
    header("Location: ".ADMIN_URL."/pages/modify.php?page_id=".$p_id); exit;
}

// POST Speichern
// Token generieren (eigene Aktion, unabhängig vom Einstellungs-Speichern)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_tokens'])) {
    $amt = max(0, (int)($_POST['gen_amount'] ?? 0));
    if ($amt > 0) {
        $cfg          = $database->query("SELECT token_blocks, filename FROM ".TABLE_PREFIX."mod_secure_download WHERE section_id = '$s_id'")->fetchRow();
        $token_blocks = max(2, min(8, (int)($cfg['token_blocks'] ?? 4)));
        $filename     = $database->escapeString($cfg['filename'] ?? '');
        $chars = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        for ($i = 0; $i < $amt; $i++) {
            $tries = 0;
            do {
                $groups = [];
                for ($g = 0; $g < $token_blocks; $g++) {
                    $group = '';
                    for ($c = 0; $c < 5; $c++) { $group .= $chars[random_int(0, strlen($chars) - 1)]; }
                    $groups[] = $group;
                }
                $token  = implode('-', $groups);
                $exists = $database->query("SELECT id FROM ".TABLE_PREFIX."mod_secure_download_codes WHERE token = '$token'")->fetchRow();
            } while ($exists && ++$tries < 100);
            if ($tries >= 100) { break; } // Keyspace-Erschöpfung – Generierung abbrechen
            $database->query("INSERT INTO ".TABLE_PREFIX."mod_secure_download_codes
                (section_id, token, filename) VALUES ('$s_id', '$token', '$filename')");
        }
    }
    header("Location: ".ADMIN_URL."/pages/modify.php?page_id=".$p_id); exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $raw_fn      = basename(trim($_POST['filename'] ?? ''));
    $allowed_ext = ['pdf','zip','rar','7z','tar','gz','docx','xlsx','pptx','doc','xls','ppt',
                    'odt','ods','odp','txt','csv','jpg','jpeg','png','gif','svg','mp4','mp3','wav'];
    if ($raw_fn !== '') {
        $ext_fn    = strtolower(pathinfo($raw_fn, PATHINFO_EXTENSION));
        $disk_path = WB_PATH . MEDIA_DIRECTORY . '/secure_downloads/' . $raw_fn;
        if (!in_array($ext_fn, $allowed_ext, true) || !file_exists($disk_path)) {
            $raw_fn = '';
        }
    }
    $filename    = $database->escapeString($raw_fn);
    $upload_only = isset($_POST['upload_file']);

    if (isset($_FILES['new_file']) && $_FILES['new_file']['error'] === 0) {
        // Datei-Upload nur für Administratoren
        if (!$admin->isAdmin()) {
            $admin->print_error(MOD_SD_ERR_ADMIN_ONLY);
        }
        // Extension → erlaubte MIME-Types
        $allowed_mime_map = [
            'pdf'  => ['application/pdf'],
            'zip'  => ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'],
            'rar'  => ['application/x-rar-compressed', 'application/vnd.rar', 'application/octet-stream'],
            '7z'   => ['application/x-7z-compressed', 'application/octet-stream'],
            'tar'  => ['application/x-tar'],
            'gz'   => ['application/gzip', 'application/x-gzip'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation'],
            'doc'  => ['application/msword'],
            'xls'  => ['application/vnd.ms-excel'],
            'ppt'  => ['application/vnd.ms-powerpoint'],
            'odt'  => ['application/vnd.oasis.opendocument.text'],
            'ods'  => ['application/vnd.oasis.opendocument.spreadsheet'],
            'odp'  => ['application/vnd.oasis.opendocument.presentation'],
            'txt'  => ['text/plain'],
            'csv'  => ['text/csv', 'text/plain'],
            'jpg'  => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png'  => ['image/png'],
            'gif'  => ['image/gif'],
            'svg'  => ['image/svg+xml', 'text/plain'],
            'mp4'  => ['video/mp4'],
            'mp3'  => ['audio/mpeg'],
            'wav'  => ['audio/wav', 'audio/x-wav'],
        ];
        $clean = preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['new_file']['name']);
        $ext   = strtolower(pathinfo($clean, PATHINFO_EXTENSION));

        // 1. Extension-Whitelist
        if (!array_key_exists($ext, $allowed_mime_map)) {
            $admin->print_error(MOD_SD_ERR_FILETYPE . implode(', ', array_keys($allowed_mime_map)));
        }

        // 2. MIME-Type des tatsächlichen Dateiinhalts prüfen (OOP-API, kompatibel ab PHP 5.3)
        if (class_exists('finfo')) {
            $real_mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['new_file']['tmp_name']);
            if (!in_array($real_mime, $allowed_mime_map[$ext], true)) {
                $admin->print_error(MOD_SD_ERR_MIME . htmlspecialchars($real_mime) . ').');
            }
        }

        $upload_dir = WB_PATH . MEDIA_DIRECTORY . '/secure_downloads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $htaccess = rtrim($upload_dir, '/') . '/.htaccess';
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
        move_uploaded_file($_FILES['new_file']['tmp_name'], $upload_dir . $clean);
        $filename = $clean;
    }

    // Nur hochladen – keine weiteren Einstellungen speichern
    if ($upload_only) {
        $database->query("UPDATE ".TABLE_PREFIX."mod_secure_download
            SET filename='".$database->escapeString($filename)."'
            WHERE section_id='$s_id'");
        header("Location: ".ADMIN_URL."/pages/modify.php?page_id=".$p_id); exit;
    }

    $token_blocks = max(2, min(8, (int)($_POST['token_blocks'] ?? 4)));
    $raw_error_url = trim($_POST['error_url'] ?? '');
    if ($raw_error_url === '') {
        $error_url = '';
    } elseif (filter_var($raw_error_url, FILTER_VALIDATE_URL)) {
        $error_url = $raw_error_url;                         // externe URL (https://...)
    } elseif (substr($raw_error_url, 0, 1) === '/') {
        $error_url = $raw_error_url;                         // interner Pfad (/seite/fehler/)
    } else {
        $error_url = '';                                     // ungültig → verwerfen
    }

    $database->query("UPDATE ".TABLE_PREFIX."mod_secure_download SET
        filename='".$database->escapeString($filename)."',
        form_title='".$database->escapeString($_POST['form_title'])."',
        form_description='".$database->escapeString($_POST['form_description'])."',
        success_text='".$database->escapeString($_POST['success_text'])."',
        warn_limit='".max(1, (int)$_POST['warn_limit'])."',
        error_url='".$database->escapeString($error_url)."',
        token_blocks='$token_blocks'
        WHERE section_id='$s_id'");

    // Toggle: is_active aller Codes der gewählten Datei setzen
    if ($filename !== '') {
        $codes_active = isset($_POST['is_active']) ? 1 : 0;
        $database->query("UPDATE ".TABLE_PREFIX."mod_secure_download_codes
            SET is_active = $codes_active
            WHERE section_id = '$s_id' AND filename = '$filename'");
    }

    $admin->print_success(MOD_SD_SAVED, ADMIN_URL.'/pages/modify.php?page_id='.$p_id);
    $admin->print_footer();
    exit;
}
