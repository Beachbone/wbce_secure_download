<?php
/**
 * Secure Download Ultimate – Sprachdatei Deutsch
 *
 * @module    secure_download
 * @version   4.5.0
 * @author    WBCE Community
 * @copyright Copyright (C) 2026 WBCE Community
 * @license   GNU General Public License v2 or later
 * @platform  WBCE 1.6.5+
 */
defined('WB_PATH') or die("This file can't be accessed directly!");

// Standardwerte für neue Sektionen
define('MOD_SD_DEFAULT_TITLE',   'Download Bereich');
define('MOD_SD_DEFAULT_DESC',    'Bitte geben Sie Ihren Zugangscode ein.');
define('MOD_SD_DEFAULT_SUCCESS', 'Vielen Dank! Sie können die Datei jetzt herunterladen.');

// Backend – Fehlermeldungen / Systemmeldungen
define('MOD_SD_ERR_FTAN',       'FTAN Sicherheitsfehler.');
define('MOD_SD_ERR_ADMIN_ONLY', 'Nur Administratoren können Dateien hochladen.');
define('MOD_SD_ERR_FILETYPE',   'Dateityp nicht erlaubt. Erlaubt: ');
define('MOD_SD_ERR_MIME',       'Dateiinhalt entspricht nicht der Dateiendung (');
define('MOD_SD_SAVED',          'Daten gespeichert');

// Backend – Karten-Überschriften
define('MOD_SD_CARD_TEXTS', 'Texte &amp; Inhalte');
define('MOD_SD_CARD_FILES', 'Datei &amp; Einstellungen');

// Backend – Labels
define('MOD_SD_LABEL_TITLE',   'Titel');
define('MOD_SD_LABEL_DESC',    'Beschreibung (Frontend)');
define('MOD_SD_LABEL_SUCCESS', 'Text nach Download (Erfolgsseite)');
define('MOD_SD_LABEL_LIMIT',   'Download-Limit pro Code');
define('MOD_SD_LABEL_BLOCKS',  'Token-Blöcke (2–8, je 5 Zeichen)');
define('MOD_SD_LABEL_ERRURL',  'Fehler-URL (optional – oder interne Seite aus Liste wählen)');
define('MOD_SD_LABEL_FILE',    'Aktive Datei');
define('MOD_SD_LABEL_ACTIVE',   'Tokens dieser Datei online');
define('MOD_SD_STATUS_ACTIVE',  'aktiv');
define('MOD_SD_STATUS_OFFLINE', 'offline');
define('MOD_SD_TH_STATUS',      'Status');

// Backend – Platzhalter / Optionen
define('MOD_SD_PLACEHOLDER_ERRURL', 'https://example.com/fehler');
define('MOD_SD_PICK_PAGE',          '— Interne Seite wählen —');
define('MOD_SD_PICK_FILE',          '-- Datei wählen --');

// Backend – Buttons
define('MOD_SD_BTN_SAVE',    '💾 Einstellungen Speichern');
define('MOD_SD_BTN_EXPORT',  '📥 CSV Export');
define('MOD_SD_BTN_PURGE',   '🗑 Verbrauchte löschen');
define('MOD_SD_BTN_UPLOAD',  '📤 Datei hochladen');
define('MOD_SD_BTN_DEL_SEL',     '🗑 Markierte löschen');
define('MOD_SD_GENERATE',        'Token generieren');
define('MOD_SD_GENERATE_AMOUNT', 'Anzahl');
define('MOD_SD_BTN_GENERATE',    '⚙ Neue Token generieren');

// Backend – Tabelle
define('MOD_SD_TABLE_TITLE',  'Codeliste (Aufsteigend sortiert)');
define('MOD_SD_TH_ID',        'ID');
define('MOD_SD_TH_TOKEN',     'Download-Token');
define('MOD_SD_TH_FILE',      'Verlinkte Datei');
define('MOD_SD_TH_USAGE',     'Nutzung');
define('MOD_SD_TH_ACTION',    'Aktion');
define('MOD_SD_ACTION_RESET', 'Entsperren');
define('MOD_SD_ACTION_DEL',   'Löschen');
define('MOD_SD_CHKALL_TITLE', 'Alle markieren');

// Backend – JS-Bestätigungsdialoge
define('MOD_SD_CONFIRM_DEL',  'Code unwiderruflich löschen?');
define('MOD_SD_CONFIRM_PURGE','Alle verbrauchten Codes unwiderruflich löschen?');
define('MOD_SD_CONFIRM_BULK', 'Alle markierten Codes unwiderruflich löschen?');

// Backend – Drop-Zone
define('MOD_SD_DZ_DEFAULT', 'Datei hierher ziehen oder klicken');
define('MOD_SD_DZ_CHOSEN',  ' — Hochladen klicken');
define('MOD_SD_DZ_NOAPI',   'Direkt-Ablage nicht unterstützt — bitte über Klick auswählen');

// Frontend – view.php
define('MOD_SD_ERR_INVALID',  'Ungültiger oder nicht mehr gültiger Code.');
define('MOD_SD_BTN_SUBMIT',   'Code prüfen & Download');
define('MOD_SD_BTN_DOWNLOAD', '⬇ Datei jetzt herunterladen');

// Frontend – download.php
define('MOD_SD_ERR_DENIED', 'Zugriff verweigert.');

// Backend – BB-Code-Hilfe
define('MOD_SD_BBCODE_FORMAT',       'Formatierung');
define('MOD_SD_BBCODE_PLACEHOLDER',  'Platzhalter');
define('MOD_SD_BBCODE_FILENAME_DESC','Dateiname der verknüpften Datei');
define('MOD_SD_BBCODE_BOLD',        'Fett');
define('MOD_SD_BBCODE_ITALIC',      'Kursiv');
define('MOD_SD_BBCODE_UNDERLINE',   'Unterstrichen');
define('MOD_SD_BBCODE_CENTER',      'Zentriert');
define('MOD_SD_BBCODE_BR',          'Zeilenumbruch');
define('MOD_SD_BBCODE_URL',         'Link');

// Backend – Statistik
define('MOD_SD_STAT_TOTAL',   'Token gesamt');
define('MOD_SD_STAT_FILES',   'Unterschiedliche Dateien');
define('MOD_SD_STAT_FREE',    'Token frei');
define('MOD_SD_STAT_USED',    'Token verbraucht');

// Export – CSV-Spaltenköpfe und Status
define('MOD_SD_CSV_ID',      'ID');
define('MOD_SD_CSV_TOKEN',   'Token');
define('MOD_SD_CSV_FILE',    'Verlinkte Datei');
define('MOD_SD_CSV_DL',      'Downloads');
define('MOD_SD_CSV_LIMIT',   'Limit');
define('MOD_SD_CSV_STATUS',  'Status');
define('MOD_SD_CSV_ACTIVE',  'aktiv');
define('MOD_SD_CSV_BLOCKED', 'gesperrt');
