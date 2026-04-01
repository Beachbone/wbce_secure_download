<?php
/**
 * Secure Download – modify.php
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

$s_id = (int)$section_id;
$data = $database->query("SELECT * FROM ".TABLE_PREFIX."mod_secure_download WHERE section_id = '$s_id'")->fetchRow();

// Fallback: Eintrag fehlt (add.php nicht ausgeführt) → jetzt anlegen
if (!$data) {
    $database->query("INSERT IGNORE INTO ".TABLE_PREFIX."mod_secure_download
        (section_id, page_id, form_title, form_description, success_text, warn_limit, is_active, error_url, token_blocks)
        VALUES ('$s_id', '".(int)$page_id."', '".$database->escapeString(MOD_SD_DEFAULT_TITLE)."',
                '".$database->escapeString(MOD_SD_DEFAULT_DESC)."',
                '".$database->escapeString(MOD_SD_DEFAULT_SUCCESS)."', 1, 1, '', 4)");
    $data = $database->query("SELECT * FROM ".TABLE_PREFIX."mod_secure_download WHERE section_id = '$s_id'")->fetchRow();
}

// Sicherstellen dass alle Keys existieren (Schutz gegen alte Tabellenstände)
$data = array_merge([
    'form_title'       => MOD_SD_DEFAULT_TITLE,
    'form_description' => '',
    'success_text'     => '',
    'warn_limit'       => 1,
    'is_active'        => 1,
    'filename'         => '',
    'error_url'        => '',
    'token_blocks'     => 4,
], (array)$data);

$target_dir = WB_PATH . MEDIA_DIRECTORY . '/secure_downloads/';
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
}
$sd_htaccess = rtrim($target_dir, '/') . '/.htaccess';
if (!file_exists($sd_htaccess)) {
    file_put_contents($sd_htaccess,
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
$allowed_ext = ['pdf', 'zip', 'docx', 'xlsx', 'pptx', 'doc', 'xls', 'ppt',
                'odt', 'ods', 'odp', 'txt', 'csv', 'rar', '7z', 'tar', 'gz',
                'jpg', 'jpeg', 'png', 'gif', 'svg', 'mp4', 'mp3', 'wav'];
$files = array_filter(scandir($target_dir), function($f) use ($allowed_ext) {
    return in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $allowed_ext, true);
});
$ftan_url = $admin->getFTAN(false); // "ftan=VALUE" für URL-Parameter

// Datei-Aktivstatus für JS-Toggle laden
$file_states = [];
$res_fs = $database->query(
    "SELECT filename, MIN(is_active) AS state
     FROM ".TABLE_PREFIX."mod_secure_download_codes
     WHERE section_id = '$s_id' AND filename != ''
     GROUP BY filename"
);
while ($fs = $res_fs->fetchRow()) {
    $file_states[$fs['filename']] = (int)$fs['state'];
}
$current_file_active = isset($file_states[$data['filename']]) ? $file_states[$data['filename']] : 1;

// Interne Seiten für Fehler-URL-Dropdown laden
$wb_pages = [];
$res_pages = $database->query(
    "SELECT page_id, menu_title, link, level
     FROM ".TABLE_PREFIX."pages
     WHERE visibility != 'none'
     ORDER BY position ASC"
);
while ($p = $res_pages->fetchRow()) { $wb_pages[] = $p; }
?>
<link rel="stylesheet" href="<?php echo WB_URL; ?>/modules/secure_download/css/backend.css">
<script>
var SD_FILE_STATES = <?php echo json_encode($file_states, JSON_HEX_TAG | JSON_HEX_AMP); ?>;
var SD_LANG = <?php echo json_encode([
    'confirm_del'  => MOD_SD_CONFIRM_DEL,
    'confirm_purge'=> MOD_SD_CONFIRM_PURGE,
    'dz_default'   => MOD_SD_DZ_DEFAULT,
    'dz_chosen'    => MOD_SD_DZ_CHOSEN,
    'dz_noapi'     => MOD_SD_DZ_NOAPI,
], JSON_HEX_TAG | JSON_HEX_AMP); ?>;
</script>

<div class="sd_admin_wrapper">
    <form action="<?php echo WB_URL; ?>/modules/secure_download/save.php" method="post" enctype="multipart/form-data">
        <?php echo $admin->getFTAN(); ?>
        <input type="hidden" name="section_id" value="<?php echo $s_id; ?>">
        <input type="hidden" name="page_id" value="<?php echo (int)$page_id; ?>">

        <div class="sd_grid">
            <div class="sd_card">
                <h3><?php echo MOD_SD_CARD_TEXTS; ?></h3>
                <label><?php echo MOD_SD_LABEL_TITLE; ?></label>
                <input type="text" name="form_title" value="<?php echo htmlspecialchars($data['form_title']); ?>">
                <small class="sd_bbcode_inline"><?php echo MOD_SD_BBCODE_FORMAT; ?>: <code>[b]</code> <code>[i]</code> <code>[u]</code> <code>[center]</code> <code>[br]</code></small>
                <label><?php echo MOD_SD_LABEL_DESC; ?></label>
                <textarea name="form_description"><?php echo htmlspecialchars($data['form_description']); ?></textarea>
                <label><?php echo MOD_SD_LABEL_SUCCESS; ?></label>
                <textarea name="success_text"><?php echo htmlspecialchars($data['success_text']); ?></textarea>
                <div class="sd_bbcode_hint">
                    <div class="sd_bbcode_section">
                        <span class="sd_bbcode_label"><?php echo MOD_SD_BBCODE_FORMAT; ?>:</span>
                        <div class="sd_bbcode_list">
                            <div><code>[b]...[/b]</code> &mdash; <?php echo MOD_SD_BBCODE_BOLD; ?></div>
                            <div><code>[i]...[/i]</code> &mdash; <?php echo MOD_SD_BBCODE_ITALIC; ?></div>
                            <div><code>[u]...[/u]</code> &mdash; <?php echo MOD_SD_BBCODE_UNDERLINE; ?></div>
                            <div><code>[center]...[/center]</code> &mdash; <?php echo MOD_SD_BBCODE_CENTER; ?></div>
                            <div><code>[br]</code> &mdash; <?php echo MOD_SD_BBCODE_BR; ?></div>
                            <div><code>[url=https://...]...[/url]</code> &mdash; <?php echo MOD_SD_BBCODE_URL; ?></div>
                        </div>
                    </div>
                    <div class="sd_bbcode_section">
                        <span class="sd_bbcode_label"><?php echo MOD_SD_BBCODE_PLACEHOLDER; ?>:</span>
                        <div class="sd_bbcode_list">
                            <div><code>{filename}</code> &mdash; <?php echo MOD_SD_BBCODE_FILENAME_DESC; ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sd_card">
                <h3><?php echo MOD_SD_CARD_FILES; ?></h3>
                <label><?php echo MOD_SD_LABEL_LIMIT; ?></label>
                <input type="number" name="warn_limit" value="<?php echo (int)$data['warn_limit']; ?>" min="1">
                <label><?php echo MOD_SD_LABEL_BLOCKS; ?></label>
                <input type="number" name="token_blocks" value="<?php echo (int)$data['token_blocks']; ?>" min="2" max="8">
                <label><?php echo MOD_SD_LABEL_ERRURL; ?></label>
                <input type="text" id="sd_error_url" name="error_url" value="<?php echo htmlspecialchars($data['error_url']); ?>" placeholder="<?php echo MOD_SD_PLACEHOLDER_ERRURL; ?>">
                <select id="sd_page_picker">
                    <option value=""><?php echo MOD_SD_PICK_PAGE; ?></option>
                    <?php foreach ($wb_pages as $p):
                        $indent = str_repeat('&nbsp;&nbsp;&nbsp;', (int)$p['level']);
                        $esc_title = htmlspecialchars($p['menu_title'], ENT_QUOTES, 'UTF-8');
                        $esc_link  = htmlspecialchars($admin->page_link($p['link']), ENT_QUOTES, 'UTF-8');
                    ?>
                    <option value="<?php echo $esc_link; ?>"><?php echo $indent.$esc_title; ?></option>
                    <?php endforeach; ?>
                </select>
                <label><?php echo MOD_SD_LABEL_FILE; ?></label>
                <select name="filename">
                    <option value=""><?php echo MOD_SD_PICK_FILE; ?></option>
                    <?php foreach($files as $f) if($f != '.' && $f != '..') echo '<option value="'.$f.'" '.($data['filename']==$f?'selected':'').'>'.$f.'</option>'; ?>
                </select>
                <div id="drop_zone" class="sd_drop_zone"><span><?php echo MOD_SD_DZ_DEFAULT; ?></span><input type="file" name="new_file" id="new_file" class="sd_hidden"></div>
                <button type="submit" name="upload_file" value="1" class="sd_btn_upload"><?php echo MOD_SD_BTN_UPLOAD; ?></button>
                <label class="sd_toggle_label" id="sd_file_toggle_wrap"<?php echo ($data['filename'] === '' ? ' style="opacity:.4"' : ''); ?>>
                    <span><?php echo MOD_SD_LABEL_ACTIVE; ?></span>
                    <span class="sd_toggle">
                        <input type="checkbox" name="is_active" value="1"
                               id="sd_is_active"
                               <?php echo ($current_file_active ? 'checked' : ''); ?>
                               <?php echo ($data['filename'] === '' ? 'disabled' : ''); ?>>
                        <span class="sd_toggle_slider"></span>
                    </span>
                </label>
            </div>
        </div>

        <div class="sd_action_bar">
            <button type="submit" class="sd_btn_save"><?php echo MOD_SD_BTN_SAVE; ?></button>
            <a href="<?php echo WB_URL; ?>/modules/secure_download/export.php?section_id=<?php echo $s_id; ?>&<?php echo $ftan_url; ?>" class="sd_btn_export"><?php echo MOD_SD_BTN_EXPORT; ?></a>
            <?php $esc_purge_url = htmlspecialchars(WB_URL.'/modules/secure_download/save.php?section_id='.$s_id.'&page_id='.(int)$page_id.'&purge_used=1&'.$ftan_url, ENT_QUOTES, 'UTF-8'); ?>
            <a href="#" data-url="<?php echo $esc_purge_url; ?>" onclick="confirm_purge(this.dataset.url); return false;" class="sd_btn_danger"><?php echo MOD_SD_BTN_PURGE; ?></a>
        </div>
    </form>

    <form action="<?php echo WB_URL; ?>/modules/secure_download/save.php" method="post" class="sd_generate_bar">
        <?php echo $admin->getFTAN(); ?>
        <input type="hidden" name="section_id" value="<?php echo $s_id; ?>">
        <input type="hidden" name="page_id"    value="<?php echo (int)$page_id; ?>">
        <span class="sd_generate_fileinfo"><?php echo MOD_SD_LABEL_FILE; ?>: <strong><?php echo $data['filename'] !== '' ? htmlspecialchars($data['filename'], ENT_QUOTES, 'UTF-8') : '<em>'.MOD_SD_PICK_FILE.'</em>'; ?></strong></span>
        <span class="sd_generate_label"><?php echo MOD_SD_GENERATE; ?></span>
        <span><?php echo MOD_SD_GENERATE_AMOUNT; ?>:
            <select name="gen_amount">
                <option value="5">5</option><option value="10" selected>10</option><option value="20">20</option><option value="30">30</option><option value="40">40</option><option value="50">50</option>
            </select>
        </span>
        <button type="submit" name="generate_tokens" value="1" class="sd_btn_generate"><?php echo MOD_SD_BTN_GENERATE; ?></button>
    </form>

    <?php
    $stat = $database->query(
        "SELECT
            COUNT(*)                                          AS total,
            COUNT(DISTINCT NULLIF(filename,''))               AS files,
            SUM(downloads < ".(int)$data['warn_limit'].")     AS free,
            SUM(downloads >= ".(int)$data['warn_limit'].")    AS used
         FROM ".TABLE_PREFIX."mod_secure_download_codes
         WHERE section_id = '$s_id'"
    )->fetchRow();
    ?>
    <div class="sd_stat_bar" id="sd_codes">
        <span class="sd_stat_item"><strong><?php echo (int)$stat['total']; ?></strong> <?php echo MOD_SD_STAT_TOTAL; ?></span>
        <span class="sd_stat_item"><strong><?php echo (int)$stat['files']; ?></strong> <?php echo MOD_SD_STAT_FILES; ?></span>
        <span class="sd_stat_item sd_tag_green"><strong><?php echo (int)$stat['free']; ?></strong> <?php echo MOD_SD_STAT_FREE; ?></span>
        <span class="sd_stat_item sd_tag_red"><strong><?php echo (int)$stat['used']; ?></strong> <?php echo MOD_SD_STAT_USED; ?></span>
    </div>

    <div class="sd_table_container">
        <form id="sd_bulk_form" action="<?php echo WB_URL; ?>/modules/secure_download/save.php" method="post">
            <?php echo $admin->getFTAN(); ?>
            <input type="hidden" name="section_id" value="<?php echo $s_id; ?>">
            <input type="hidden" name="page_id"    value="<?php echo (int)$page_id; ?>">
            <div class="sd_bulk_bar">
                <h3><?php echo MOD_SD_TABLE_TITLE; ?></h3>
                <button type="submit" name="delete_selected" value="1" class="sd_btn_danger"
                        onclick="return confirm('<?php echo addslashes(MOD_SD_CONFIRM_BULK); ?>')"><?php echo MOD_SD_BTN_DEL_SEL; ?></button>
            </div>
            <table class="sd_table">
                <thead><tr>
                    <th class="sd_chk_col"><input type="checkbox" id="sd_chk_all" title="<?php echo htmlspecialchars(MOD_SD_CHKALL_TITLE); ?>"></th>
                    <th data-sort="num"><?php echo MOD_SD_TH_ID; ?></th>
                    <th><?php echo MOD_SD_TH_TOKEN; ?></th>
                    <th data-sort="str"><?php echo MOD_SD_TH_FILE; ?></th>
                    <th data-sort="num"><?php echo MOD_SD_TH_USAGE; ?></th>
                    <th data-sort="num"><?php echo MOD_SD_TH_STATUS; ?></th>
                    <th><?php echo MOD_SD_TH_ACTION; ?></th>
                </tr></thead>
                <tbody>
                    <?php
                    $codes = $database->query("SELECT * FROM ".TABLE_PREFIX."mod_secure_download_codes WHERE section_id = '$s_id' ORDER BY id ASC");
                    while($c = $codes->fetchRow()) {
                        $is_blocked  = ($c['downloads'] >= (int)$data['warn_limit']);
                        $action_base = WB_URL."/modules/secure_download/save.php?section_id=$s_id&page_id=".(int)$page_id."&".$ftan_url;
                        $esc_token   = htmlspecialchars($c['token'] ?? '', ENT_QUOTES, 'UTF-8');
                        $code_file   = ($c['filename'] ?? '') !== '' ? $c['filename'] : ($data['filename'] !== '' ? $data['filename'] : '');
                        $esc_codefile = $code_file !== '' ? htmlspecialchars($code_file, ENT_QUOTES, 'UTF-8') : '<em style="color:#999">'.MOD_SD_PICK_FILE.'</em>';
                        $esc_del_url  = htmlspecialchars($action_base.'&delete_id='.(int)$c['id'], ENT_QUOTES, 'UTF-8');
                        echo "<tr>
                            <td class='sd_chk_col'><input type='checkbox' name='delete_ids[]' value='{$c['id']}' class='sd_chk_row'></td>
                            <td>{$c['id']}</td>
                            <td><code>{$esc_token}</code></td>
                            <td data-val='{$code_file}'>{$esc_codefile}</td>
                            <td data-val='{$c['downloads']}'><span class='".($is_blocked?'sd_tag_red':'sd_tag_green')."'>{$c['downloads']} / {$data['warn_limit']}</span></td>
                            <td data-val='{$c['is_active']}'><span class='".($c['is_active']?'sd_tag_green':'sd_tag_red')."'>".($c['is_active']?MOD_SD_STATUS_ACTIVE:MOD_SD_STATUS_OFFLINE)."</span></td>
                            <td class='sd_flex_actions'>
                                <a href='{$action_base}&reset_id={$c['id']}' class='sd_link_reset'>".MOD_SD_ACTION_RESET."</a> |
                                <a href=\"#\" data-url=\"{$esc_del_url}\" onclick=\"confirm_del(this.dataset.url); return false;\" class='sd_link_delete'>".MOD_SD_ACTION_DEL."</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </form>
    </div>
</div>
<script src="<?php echo WB_URL; ?>/modules/secure_download/js/backend.js"></script>
