<?php
/**
 * Secure Download Ultimate – Language file English
 *
 * @module    secure_download
 * @version   4.5.0
 * @author    WBCE Community
 * @copyright Copyright (C) 2026 WBCE Community
 * @license   GNU General Public License v2 or later
 * @platform  WBCE 1.6.5+
 */
defined('WB_PATH') or die("This file can't be accessed directly!");

// Defaults for new sections
define('MOD_SD_DEFAULT_TITLE',   'Download Area');
define('MOD_SD_DEFAULT_DESC',    'Please enter your access code.');
define('MOD_SD_DEFAULT_SUCCESS', 'Thank you! You can now download the file.');

// Backend – Error / system messages
define('MOD_SD_ERR_FTAN',       'FTAN security error.');
define('MOD_SD_ERR_ADMIN_ONLY', 'Only administrators can upload files.');
define('MOD_SD_ERR_FILETYPE',   'File type not allowed. Allowed: ');
define('MOD_SD_ERR_MIME',       'File content does not match the file extension (');
define('MOD_SD_SAVED',          'Data saved');

// Backend – Card headings
define('MOD_SD_CARD_TEXTS', 'Texts &amp; Content');
define('MOD_SD_CARD_FILES', 'File &amp; Settings');

// Backend – Labels
define('MOD_SD_LABEL_TITLE',   'Title');
define('MOD_SD_LABEL_DESC',    'Description (Frontend)');
define('MOD_SD_LABEL_SUCCESS', 'Text after download (success page)');
define('MOD_SD_LABEL_LIMIT',   'Download limit per code');
define('MOD_SD_LABEL_BLOCKS',  'Token blocks (2–8, 5 chars each)');
define('MOD_SD_LABEL_ERRURL',  'Error URL (optional – or choose internal page from list)');
define('MOD_SD_LABEL_FILE',    'Active file');
define('MOD_SD_LABEL_ACTIVE',   'Tokens of this file online');
define('MOD_SD_STATUS_ACTIVE',  'active');
define('MOD_SD_STATUS_OFFLINE', 'offline');
define('MOD_SD_TH_STATUS',      'Status');

// Backend – Placeholders / options
define('MOD_SD_PLACEHOLDER_ERRURL', 'https://example.com/error');
define('MOD_SD_PICK_PAGE',          '— Choose internal page —');
define('MOD_SD_PICK_FILE',          '-- Choose file --');

// Backend – Buttons
define('MOD_SD_BTN_SAVE',    '💾 Save settings');
define('MOD_SD_BTN_EXPORT',  '📥 CSV Export');
define('MOD_SD_BTN_PURGE',   '🗑 Delete used');
define('MOD_SD_BTN_UPLOAD',  '📤 Upload file');
define('MOD_SD_BTN_DEL_SEL',     '🗑 Delete selected');
define('MOD_SD_GENERATE',        'Generate tokens');
define('MOD_SD_GENERATE_AMOUNT', 'Amount');
define('MOD_SD_BTN_GENERATE',    '⚙ Generate new tokens');

// Backend – Table
define('MOD_SD_TABLE_TITLE',  'Code list (sorted ascending)');
define('MOD_SD_TH_ID',        'ID');
define('MOD_SD_TH_TOKEN',     'Download token');
define('MOD_SD_TH_FILE',      'Linked file');
define('MOD_SD_TH_USAGE',     'Usage');
define('MOD_SD_TH_ACTION',    'Action');
define('MOD_SD_ACTION_RESET', 'Unlock');
define('MOD_SD_ACTION_DEL',   'Delete');
define('MOD_SD_CHKALL_TITLE', 'Select all');

// Backend – JS confirm dialogs
define('MOD_SD_CONFIRM_DEL',  'Permanently delete code?');
define('MOD_SD_CONFIRM_PURGE','Permanently delete all used codes?');
define('MOD_SD_CONFIRM_BULK', 'Permanently delete all selected codes?');

// Backend – Drop zone
define('MOD_SD_DZ_DEFAULT', 'Drag file here or click');
define('MOD_SD_DZ_CHOSEN',  ' — Click Upload');
define('MOD_SD_DZ_NOAPI',   'Direct drop not supported — please select via click');

// Frontend – view.php
define('MOD_SD_ERR_INVALID',  'Invalid or expired code.');
define('MOD_SD_BTN_SUBMIT',   'Verify code &amp; download');
define('MOD_SD_BTN_DOWNLOAD', '⬇ Download file now');

// Frontend – download.php
define('MOD_SD_ERR_DENIED', 'Access denied.');

// Backend – BB code hint
define('MOD_SD_BBCODE_FORMAT',       'Formatting');
define('MOD_SD_BBCODE_PLACEHOLDER',  'Placeholder');
define('MOD_SD_BBCODE_FILENAME_DESC','File name of the linked file');
define('MOD_SD_BBCODE_BOLD',        'Bold');
define('MOD_SD_BBCODE_ITALIC',      'Italic');
define('MOD_SD_BBCODE_UNDERLINE',   'Underline');
define('MOD_SD_BBCODE_CENTER',      'Centered');
define('MOD_SD_BBCODE_BR',          'Line break');
define('MOD_SD_BBCODE_URL',         'Link');

// Backend – Statistics
define('MOD_SD_STAT_TOTAL',   'Total tokens');
define('MOD_SD_STAT_FILES',   'Distinct files');
define('MOD_SD_STAT_FREE',    'Tokens available');
define('MOD_SD_STAT_USED',    'Tokens used');

// Export – CSV headers and status
define('MOD_SD_CSV_ID',      'ID');
define('MOD_SD_CSV_TOKEN',   'Token');
define('MOD_SD_CSV_FILE',    'Linked file');
define('MOD_SD_CSV_DL',      'Downloads');
define('MOD_SD_CSV_LIMIT',   'Limit');
define('MOD_SD_CSV_STATUS',  'Status');
define('MOD_SD_CSV_ACTIVE',  'active');
define('MOD_SD_CSV_BLOCKED', 'blocked');
