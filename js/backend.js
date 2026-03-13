/*!
 * Secure Download Ultimate – backend.js
 * @copyright Copyright (C) 2026 WBCE Community
 * @license   GNU General Public License v2 or later
 */
function confirm_del(url)   { if(confirm(SD_LANG.confirm_del))   window.location.href = url; }
function confirm_purge(url) { if(confirm(SD_LANG.confirm_purge)) window.location.href = url; }
// Checkbox-Mehrfachauswahl
var chkAll  = document.getElementById('sd_chk_all');
var chkRows = document.querySelectorAll('.sd_chk_row');
var lastChk = null;

function updateChkAll() {
    if (!chkAll) return;
    var total   = chkRows.length;
    var checked = Array.from(chkRows).filter(function(c) { return c.checked; }).length;
    chkAll.checked       = checked === total && total > 0;
    chkAll.indeterminate = checked > 0 && checked < total;
}

if (chkAll) {
    chkAll.addEventListener('change', function() {
        chkRows.forEach(function(c) { c.checked = chkAll.checked; });
    });
}

chkRows.forEach(function(chk) {
    chk.addEventListener('click', function(e) {
        if (e.shiftKey && lastChk && lastChk !== chk) {
            var arr   = Array.from(chkRows);
            var start = arr.indexOf(lastChk);
            var end   = arr.indexOf(chk);
            var from  = Math.min(start, end);
            var to    = Math.max(start, end);
            for (var i = from; i <= to; i++) { arr[i].checked = lastChk.checked; }
            chk.checked = lastChk.checked;
        }
        lastChk = chk;
        updateChkAll();
    });
});

var sd_picker = document.getElementById('sd_page_picker');
var sd_url    = document.getElementById('sd_error_url');
if (sd_picker && sd_url) {
    sd_picker.onchange = function() {
        if (this.value !== '') {
            sd_url.value = this.value;
            this.value = '';
        }
    };
}
var dz        = document.getElementById('drop_zone');
var fi        = document.getElementById('new_file');
var sdFileSel = document.querySelector('select[name="filename"]');

function clearUpload() {
    if (!fi) return;
    fi.value = '';
    if (dz) dz.querySelector('span').textContent = SD_LANG.dz_default;
}
function clearDropdown() {
    if (sdFileSel) sdFileSel.value = '';
}

var sdToggleWrap   = document.getElementById('sd_file_toggle_wrap');
var sdToggleInput  = document.getElementById('sd_is_active');

function updateFileToggle(filename) {
    if (!sdToggleWrap || !sdToggleInput) return;
    if (filename === '') {
        sdToggleWrap.style.opacity = '0.4';
        sdToggleInput.disabled = true;
    } else {
        sdToggleWrap.style.opacity = '1';
        sdToggleInput.disabled = false;
        if (typeof SD_FILE_STATES !== 'undefined') {
            sdToggleInput.checked = !SD_FILE_STATES.hasOwnProperty(filename) || SD_FILE_STATES[filename] === 1;
        }
    }
}

if (sdFileSel) {
    sdFileSel.addEventListener('change', function() {
        if (this.value !== '') clearUpload();
        updateFileToggle(this.value);
    });
}

if (dz && fi) {
    dz.onclick = function() { fi.click(); };
    dz.ondragover  = function(e) { e.preventDefault(); dz.style.borderColor = '#28a745'; dz.style.background = '#e8f9ee'; };
    dz.ondragleave = function()  { dz.style.borderColor = '#007bff'; dz.style.background = '#ebf5ff'; };
    dz.ondrop = function(e) {
        e.preventDefault();
        dz.style.borderColor = '#007bff';
        dz.style.background  = '#ebf5ff';
        var files = e.dataTransfer.files;
        if (files.length > 0) {
            try {
                var dt = new DataTransfer();
                dt.items.add(files[0]);
                fi.files = dt.files;
                dz.querySelector('span').textContent = files[0].name + SD_LANG.dz_chosen;
                clearDropdown();
            } catch (err) {
                dz.querySelector('span').textContent = SD_LANG.dz_noapi;
            }
        }
    };
    fi.onchange = function() {
        if (this.files.length > 0) {
            dz.querySelector('span').textContent = this.files[0].name + SD_LANG.dz_chosen;
            clearDropdown();
        }
    };
}

// Tabellen-Sortierung (clientseitig, kein Reload)
(function () {
    var table = document.querySelector('.sd_table');
    if (!table) return;
    var tbody = table.querySelector('tbody');
    var ths   = table.querySelectorAll('thead th[data-sort]');
    var curTh = null, curAsc = true;

    ths.forEach(function (th) {
        var ind = document.createElement('span');
        ind.textContent = ' \u21c5';
        th.appendChild(ind);
        th.style.userSelect = 'none';

        th.addEventListener('click', function () {
            var idx  = Array.from(th.parentNode.children).indexOf(th);
            var type = th.getAttribute('data-sort');

            if (curTh === th) {
                curAsc = !curAsc;
            } else {
                if (curTh) curTh.querySelector('span').textContent = ' \u21c5';
                curTh = th;
                curAsc = true;
            }
            ind.textContent = curAsc ? ' \u25b2' : ' \u25bc';

            var rows = Array.from(tbody.querySelectorAll('tr'));
            rows.sort(function (a, b) {
                var aCell = a.querySelectorAll('td')[idx];
                var bCell = b.querySelectorAll('td')[idx];
                var aVal  = aCell.hasAttribute('data-val') ? aCell.getAttribute('data-val') : aCell.textContent.trim();
                var bVal  = bCell.hasAttribute('data-val') ? bCell.getAttribute('data-val') : bCell.textContent.trim();
                if (type === 'num') return curAsc ? +aVal - +bVal : +bVal - +aVal;
                return curAsc ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal);
            });
            rows.forEach(function (r) { tbody.appendChild(r); });
        });
    });
}());
