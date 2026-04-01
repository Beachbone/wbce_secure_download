<?php
/**
 * Secure Download – view.php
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

/**
 * Einfacher BB-Code-Parser mit optionalem {filename}-Platzhalter.
 * Unterstützte Tags: [b] [i] [u] [url] [url=...]
 */
function sd_bbcode($text, $filename = '') {
    // 1. HTML escapen (Sicherheit)
    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

    // 2. {filename}-Platzhalter ersetzen
    if ($filename !== '') {
        $text = str_replace('{filename}', htmlspecialchars($filename, ENT_QUOTES, 'UTF-8'), $text);
    }

    // 3. BB-Codes umwandeln
    $text = preg_replace('/\[b\](.*?)\[\/b\]/si',      '<strong>$1</strong>',              $text);
    $text = preg_replace('/\[i\](.*?)\[\/i\]/si',      '<em>$1</em>',                      $text);
    $text = preg_replace('/\[u\](.*?)\[\/u\]/si',      '<u>$1</u>',                        $text);
    $text = preg_replace('/\[center\](.*?)\[\/center\]/si', '<div style="text-align:center">$1</div>', $text);
    $text = str_replace('[br]', '<br>',                $text);

    // [url]https://...[/url]
    $text = preg_replace_callback(
        '/\[url\](https?:\/\/[^\[]+)\[\/url\]/i',
        function ($m) {
            $url = $m[1];
            return '<a href="' . $url . '" target="_blank" rel="noopener noreferrer">' . $url . '</a>';
        },
        $text
    );

    // [url=https://...]Linktext[/url]
    $text = preg_replace_callback(
        '/\[url=(https?:\/\/[^\]]+)\](.*?)\[\/url\]/si',
        function ($m) {
            return '<a href="' . $m[1] . '" target="_blank" rel="noopener noreferrer">' . $m[2] . '</a>';
        },
        $text
    );

    // 4. Zeilenumbrüche
    $text = nl2br($text);

    return $text;
}

$s_id = (int)$section_id;
$data = $database->query("SELECT * FROM ".TABLE_PREFIX."mod_secure_download WHERE section_id = '$s_id' AND is_active = 1")->fetchRow();
if (!$data) return;

$msg = ''; $show_dl = false; $dl_filename = '';

if (isset($_POST['token'])) {
    $token_input = strtoupper(trim($database->escapeString($_POST['token'])));
    $c = $database->query(
        "SELECT * FROM ".TABLE_PREFIX."mod_secure_download_codes
         WHERE token = '$token_input' AND section_id = '$s_id'"
    )->fetchRow();
    if ($c && (int)$c['downloads'] < (int)$data['warn_limit'] && (int)($c['is_active'] ?? 1) === 1) {
        // Einmal-Download-Token generieren (64 Hex-Zeichen, 15 Min. gültig)
        $dl_token    = bin2hex(random_bytes(32));
        $dl_expires  = time() + 900;
        $dl_filename = $c['filename'] !== '' ? $c['filename'] : ($data['filename'] ?? '');
        $database->query("UPDATE ".TABLE_PREFIX."mod_secure_download_codes
            SET download_token = '$dl_token', token_expires = '$dl_expires'
            WHERE id = ".(int)$c['id']);
        $show_dl = true;
        $dl_url  = WB_URL."/modules/secure_download/download.php?sid=$s_id&cid=".$c['id']."&t=".$dl_token;
    } else {
        $error_url = $data['error_url'] ?? '';
        if ($error_url !== '') {
            header('Location: ' . preg_replace('/[\r\n]/', '', $error_url));
            exit;
        }
        $msg = MOD_SD_ERR_INVALID;
    }
}
?>
<link rel="stylesheet" href="<?php echo WB_URL; ?>/modules/secure_download/css/frontend.css">
<div class="sd_box">
    <h2><?php echo sd_bbcode($data['form_title']); ?></h2>
    <?php if (!$show_dl): ?>
        <p><?php echo sd_bbcode($data['form_description']); ?></p>
        <?php if ($msg) echo "<p class='sd_err'>".htmlspecialchars($msg)."</p>"; ?>
        <?php
            $blocks      = max(2, min(8, (int)($data['token_blocks'] ?? 4)));
            $maxlength   = $blocks * 6 - 1;
            $pattern     = '[A-Za-z0-9]{5}' . str_repeat('-[A-Za-z0-9]{5}', $blocks - 1);
            $ph_names    = ['XXXXX','YYYYY','ZZZZZ','AAAAA','BBBBB','CCCCC','DDDDD','EEEEE'];
            $placeholder = implode('-', array_slice($ph_names, 0, $blocks));
        ?>
        <form method="post" class="sd_form">
            <input type="text" name="token"
                   placeholder="<?php echo $placeholder; ?>"
                   maxlength="<?php echo $maxlength; ?>"
                   pattern="<?php echo $pattern; ?>"
                   style="text-transform:uppercase;letter-spacing:0.05em"
                   autocomplete="off" required>
            <button type="submit"><?php echo MOD_SD_BTN_SUBMIT; ?></button>
        </form>
    <?php else: ?>
        <div class="sd_success_box">
            <p><?php echo sd_bbcode($data['success_text'], $dl_filename); ?></p>
            <a href="<?php echo $dl_url; ?>" class="sd_dl_link"
               onclick="setTimeout(function(){ window.location.href = window.location.pathname; }, 2000);"><?php echo MOD_SD_BTN_DOWNLOAD; ?></a>
        </div>
    <?php endif; ?>
</div>
