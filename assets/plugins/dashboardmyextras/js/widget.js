/**
 * DashboardMyExtras: costruisce la tabella degli aggiornamenti e, se il catalogo è vecchio, lo fa aggiornare a MyExtras
 * in secondo piano. Il widget resta nascosto finché non c'è qualcosa da mostrare.
 */
(function () {
    var box = document.getElementById('dashboardmyextras');
    if (!box) { return; }
    var q = function (c) { return box.querySelector('.' + c); };
    var list = q('dme-list'), cfg;
    try { cfg = JSON.parse(list.getAttribute('data-widget')); } catch (e) { return; }

    function cell(row, tag, text, bold) {
        var el = document.createElement(tag), to = el;
        if (bold) { to = el.appendChild(document.createElement('b')); }
        to.textContent = text;
        row.appendChild(el);
    }

    // più recenti in cima, senza data in fondo; "datetime" (con l'ora) se MyExtras lo fornisce
    function byDate(a, b) {
        var x = a.datetime || a.date || '', y = b.datetime || b.date || '';
        if (x !== y) { return x < y ? 1 : -1; }
        return String(a.title).localeCompare(String(b.title));
    }

    function render(d) {
        var items = d.updates.slice().sort(byDate), t = cfg.text;
        list.textContent = '';
        if (items.length) {
            var wrap = document.createElement('div'), table = document.createElement('table');
            wrap.className = 'table-responsive';
            table.className = 'table data';
            var head = table.createTHead().insertRow();
            ['Extra', t.type, t.installed, t.version, t.date].forEach(function (s) { cell(head, 'th', s); });
            var body = table.appendChild(document.createElement('tbody'));
            items.forEach(function (it) {
                var r = body.insertRow();
                cell(r, 'td', it.title, true);
                cell(r, 'td', it.type_label);
                cell(r, 'td', it.installed);
                cell(r, 'td', it.version, true);
                cell(r, 'td', it.date_display);
            });
            wrap.appendChild(table);
            list.appendChild(wrap);
        } else {
            var p = list.appendChild(document.createElement('p'));
            p.className = 'dme-none';
            p.textContent = t.none;
        }
        q('dme-count').textContent = items.length;
        q('dme-when').textContent = d.when;
        var show = items.length > 0 || (cfg.empty && d.updated);
        box.className = box.className.replace(/\s*dme-hidden/g, '') + (show ? '' : ' dme-hidden');
    }

    render(cfg.data);
    if (!cfg.check) { return; }

    var xhr = new XMLHttpRequest();
    xhr.open('POST', cfg.check, true);
    xhr.onload = function () {
        var d = null;
        try { d = JSON.parse(xhr.responseText); } catch (e) {}
        if (d && d.result && d.api === 1) { render(d); }
    };
    xhr.onloadend = function () {
        var b = q('dme-busy');
        if (b) { b.parentNode.removeChild(b); }
    };
    xhr.send();
})();
