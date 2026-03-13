# Secure Download – Page-Modul für WBCE CMS

**Version:** 4.5.0 | **Lizenz:** GPL v2 or later | **Kompatibilität:** WBCE 1.6.5+

Secure Download ist ein Page-Modul für WBCE CMS, das Dateien per personalisierter Zugangscodes schützt. Besucher geben ihren Code im Frontend ein und erhalten daraufhin einen zeitlich begrenzten Einmal-Download-Link. Die Codes lassen sich im Backend bequem in beliebiger Menge generieren und per CSV exportieren. Jedem Code kann eine eigene Datei sowie ein individuelles Download-Limit zugewiesen werden. Das Modul sichert den Download-Vorgang durch atomare Datenbank-Transaktionen, timing-sichere Token-Vergleiche und MIME-Type-Validierung ab. Bei ungültigen Codes ist eine konfigurierbare Fehlerweiterleitung möglich.

---

Secure Download is a page module for WBCE CMS that protects files using personalized access codes. Visitors enter their code on the frontend and receive a time-limited, single-use download link in return. Codes can be generated in bulk from the backend and exported as a CSV file. Each code can be assigned its own file and an individual download limit. The module secures the download process through atomic database transactions, timing-safe token comparisons, and MIME type validation. A configurable error redirect is available for invalid or expired codes.

---

## Features

**Sicherheit / Security:**
- Einmal-Download-Token (64 Hex-Zeichen, 15 Min. gültig) / Single-use download token (64 hex chars, valid 15 min.)
- Atomare Datenbank-Transaktionen gegen Race Conditions / Atomic DB transactions to prevent race conditions
- Timing-sicherer Token-Vergleich (`hash_equals`) / Timing-safe token comparison
- Upload-Verzeichnis per `.htaccess` gesperrt / Upload directory protected via `.htaccess`
- MIME-Type-Validierung (Extension-Whitelist + `finfo`) / MIME type validation

**Code-Verwaltung / Code Management:**
- Codes im Format `XXXXX-YYYYY-ZZZZZ-AAAAA` (2–8 Blöcke konfigurierbar)
- Massengenerierung: 5–50 Codes per Klick / Bulk generation: 5–50 codes per click
- Pro Code: eigene Datei & individuelles Download-Limit / Per code: individual file & download limit
- CSV-Export mit UTF-8 BOM (Excel-kompatibel)

**Frontend:**
- BB-Code-Unterstützung & `{filename}`-Platzhalter in allen Texten
- Optionale Fehlerweiterleitung bei ungültigem Code / Optional error redirect for invalid codes

---

## Installation

Das Modul als ZIP-Datei über **Backend → Addons → Module installieren** hochladen.
Upload the module as a ZIP file via **Backend → Addons → Install module**.

---

## Lizenz / License

GNU General Public License v2 or later – see [LICENSE.txt](LICENSE.txt)
