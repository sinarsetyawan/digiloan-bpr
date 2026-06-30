/* ──────────────────────────────────────────────────────────────
 * SearchableSelect — combobox ringan tanpa dependency.
 * Membungkus <select data-searchable> dengan kotak tampilan yang
 * bisa diklik + panel dropdown berisi input filter & daftar opsi
 * yang difilter secara substring. Saat opsi dipilih, value pada
 * <select> asli di-set lalu event 'change' di-dispatch sehingga
 * logika cascade (kota/kecamatan/kelurahan) tetap berjalan.
 *
 * API:
 *   SearchableSelect.enhance(selectEl)  -> pasang widget
 *   SearchableSelect.refresh(selectEl)  -> baca ulang opsi setelah
 *                                          <select> diisi via AJAX
 * Auto-enhance semua [data-searchable] saat DOMContentLoaded.
 * ────────────────────────────────────────────────────────────── */
(function () {
    'use strict';

    var STYLE_ID = 'searchable-select-style';
    function injectStyle() {
        if (document.getElementById(STYLE_ID)) return;
        var css =
            '.ss-wrap{position:relative}' +
            '.ss-display{display:flex;align-items:center;justify-content:space-between;gap:.5rem;width:100%;cursor:pointer;' +
                'padding:.5rem .75rem;border:1px solid #e5e7eb;border-radius:.5rem;font-size:.875rem;background:#fff;color:#374151}' +
            '.ss-display:hover{border-color:#d1d5db}' +
            '.ss-wrap.ss-open .ss-display{border-color:#6366f1;box-shadow:0 0 0 1px #6366f1}' +
            '.ss-display .ss-label{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}' +
            '.ss-display .ss-label.ss-placeholder{color:#9ca3af}' +
            '.ss-caret{flex:0 0 auto;color:#9ca3af;font-size:.7rem}' +
            '.ss-panel{position:absolute;z-index:50;left:0;right:0;margin-top:.25rem;background:#fff;border:1px solid #e5e7eb;' +
                'border-radius:.5rem;box-shadow:0 8px 24px rgba(0,0,0,.12);display:none;overflow:hidden}' +
            '.ss-wrap.ss-open .ss-panel{display:block}' +
            '.ss-search-wrap{padding:.4rem}' +
            '.ss-search{width:100%;padding:.4rem .6rem;border:1px solid #e5e7eb;border-radius:.4rem;font-size:.8125rem;outline:none}' +
            '.ss-search:focus{border-color:#6366f1}' +
            '.ss-list{max-height:14rem;overflow-y:auto}' +
            '.ss-opt{padding:.45rem .75rem;font-size:.8125rem;color:#374151;cursor:pointer;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}' +
            '.ss-opt:hover,.ss-opt.ss-active{background:#eef2ff;color:#4338ca}' +
            '.ss-opt.ss-selected{font-weight:600}' +
            '.ss-empty{padding:.5rem .75rem;font-size:.8125rem;color:#9ca3af}';
        var st = document.createElement('style');
        st.id = STYLE_ID;
        st.textContent = css;
        document.head.appendChild(st);
    }

    function readOptions(select) {
        return Array.prototype.map.call(select.options, function (o) {
            return { value: o.value, label: o.textContent };
        });
    }

    function currentLabel(select) {
        var opt = select.options[select.selectedIndex];
        return opt ? opt.textContent : '';
    }

    function buildList(state) {
        var q = (state.searchEl.value || '').trim().toLowerCase();
        var html = '';
        state.options.forEach(function (o) {
            if (o.value === '') return; // lewati placeholder di daftar
            if (q && o.label.toLowerCase().indexOf(q) === -1) return;
            var cls = 'ss-opt' + (o.value === state.select.value ? ' ss-selected' : '');
            html += '<div class="' + cls + '" data-value="' + escapeHtml(o.value) + '">' + escapeHtml(o.label) + '</div>';
        });
        state.listEl.innerHTML = html || '<div class="ss-empty">Tidak ada hasil</div>';
        state.activeIdx = -1;
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function syncDisplay(state) {
        var label = currentLabel(state.select);
        var isPlaceholder = state.select.value === '';
        state.labelEl.textContent = isPlaceholder ? (state.placeholder || '— Pilih —') : label;
        state.labelEl.classList.toggle('ss-placeholder', isPlaceholder);
    }

    function open(state) {
        closeAll();
        state.wrap.classList.add('ss-open');
        state.searchEl.value = '';
        buildList(state);
        setTimeout(function () { state.searchEl.focus(); }, 0);
    }
    function close(state) {
        state.wrap.classList.remove('ss-open');
    }
    function closeAll() {
        document.querySelectorAll('.ss-wrap.ss-open').forEach(function (w) {
            w.classList.remove('ss-open');
        });
    }

    function pick(state, value) {
        state.select.value = value;
        syncDisplay(state);
        close(state);
        state.select.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function moveActive(state, dir) {
        var opts = state.listEl.querySelectorAll('.ss-opt');
        if (!opts.length) return;
        state.activeIdx += dir;
        if (state.activeIdx < 0) state.activeIdx = opts.length - 1;
        if (state.activeIdx >= opts.length) state.activeIdx = 0;
        opts.forEach(function (o, i) { o.classList.toggle('ss-active', i === state.activeIdx); });
        opts[state.activeIdx].scrollIntoView({ block: 'nearest' });
    }

    function enhance(select) {
        if (!select || select.dataset.ssDone === '1') return;
        injectStyle();
        select.dataset.ssDone = '1';
        select.style.display = 'none';

        var placeholderOpt = select.querySelector('option[value=""]');
        var placeholder = placeholderOpt ? placeholderOpt.textContent : '— Pilih —';

        var wrap = document.createElement('div');
        wrap.className = 'ss-wrap';
        wrap.innerHTML =
            '<div class="ss-display"><span class="ss-label"></span><span class="ss-caret">▼</span></div>' +
            '<div class="ss-panel">' +
                '<div class="ss-search-wrap"><input type="text" class="ss-search" placeholder="Cari..." autocomplete="off"></div>' +
                '<div class="ss-list"></div>' +
            '</div>';
        select.parentNode.insertBefore(wrap, select.nextSibling);

        var state = {
            select: select,
            wrap: wrap,
            displayEl: wrap.querySelector('.ss-display'),
            labelEl: wrap.querySelector('.ss-label'),
            panelEl: wrap.querySelector('.ss-panel'),
            searchEl: wrap.querySelector('.ss-search'),
            listEl: wrap.querySelector('.ss-list'),
            options: readOptions(select),
            placeholder: placeholder,
            activeIdx: -1,
        };
        select._ssState = state;
        syncDisplay(state);

        state.displayEl.addEventListener('click', function () {
            if (select.disabled) return;
            if (wrap.classList.contains('ss-open')) close(state);
            else open(state);
        });
        state.searchEl.addEventListener('input', function () { buildList(state); });
        state.searchEl.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') { e.preventDefault(); moveActive(state, 1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); moveActive(state, -1); }
            else if (e.key === 'Enter') {
                e.preventDefault();
                var act = state.listEl.querySelector('.ss-opt.ss-active') || state.listEl.querySelector('.ss-opt');
                if (act) pick(state, act.dataset.value);
            } else if (e.key === 'Escape') { close(state); }
        });
        state.listEl.addEventListener('click', function (e) {
            var opt = e.target.closest('.ss-opt');
            if (opt) pick(state, opt.dataset.value);
        });
    }

    function refresh(select) {
        var state = select && select._ssState;
        if (!state) { enhance(select); return; }
        state.options = readOptions(select);
        syncDisplay(state);
        if (state.wrap.classList.contains('ss-open')) buildList(state);
    }

    // tutup panel saat klik di luar
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.ss-wrap')) closeAll();
    });

    function enhanceAll(root) {
        (root || document).querySelectorAll('select[data-searchable]').forEach(enhance);
    }

    document.addEventListener('DOMContentLoaded', function () { enhanceAll(document); });

    window.SearchableSelect = { enhance: enhance, refresh: refresh, enhanceAll: enhanceAll };
})();
