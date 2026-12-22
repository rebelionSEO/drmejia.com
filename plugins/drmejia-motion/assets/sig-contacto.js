// /contacto/ signature: "Cómo llegar al consultorio". The map placeholder becomes a schematic side
// view of the Hospital Vivian Pellas, walked as you scroll: into the first tower, up to the second
// floor, along to office 202. Each step's phrase shows in sync. Schematic, not to scale; a link opens
// the hospital in Google Maps. (Until 2026-12 it walked the directions to the former office.)
(function () {
    'use strict';

    var box = null;
    document.querySelectorAll('main .placeholder-block').forEach(function (b) {
        if (/mapa/i.test(b.textContent)) {
            box = b;
        }
    });
    if (!box) {
        return;
    }
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var NS = 'http://www.w3.org/2000/svg';
    var MAPS = 'https://www.google.com/maps/search/?api=1&query=Hospital+Vivian+Pellas+Managua+Nicaragua';

    var STEPS = [
        'Hospital Vivian Pellas · Managua',
        'Entre a la primera torre',
        'Suba al segundo piso',
        'Siga hasta el consultorio 202',
        'Consultorio 202'
    ];
    // Schematic geometry (content centred on x = 175, 260 units tall). The tower's floors are 34 units;
    // the ground floor is "primer piso", so "segundo piso" is the first floor up. The viewBox widens to
    // the box's proportions; the ground runs far to each side.
    var GROUND = 220, FLOOR = 34;
    var S = { x: 30, y: GROUND - 8 }, T = { x: 140, y: GROUND - 8 }, U = { x: 140, y: GROUND - FLOOR - 8 }, END = { x: 236, y: GROUND - FLOOR - 8 };

    function el(name, attrs, parent) {
        var n = document.createElementNS(NS, name);
        Object.keys(attrs).forEach(function (k) { n.setAttribute(k, attrs[k]); });
        (parent || svg).appendChild(n);
        return n;
    }

    var css = getComputedStyle(document.documentElement);
    var C = {
        brand: css.getPropertyValue('--brand').trim() || '#0E3A43',
        accent: css.getPropertyValue('--accent').trim() || '#7E9A8F',
        rule: css.getPropertyValue('--rule').trim() || '#DCE5E0',
        soft: css.getPropertyValue('--brand-soft').trim() || '#DCE6E1',
        ink3: css.getPropertyValue('--ink-3').trim() || '#596E6B'
    };

    var svg = document.createElementNS(NS, 'svg');
    svg.setAttribute('preserveAspectRatio', 'xMidYMin meet');
    // The drawing keeps clear of the caption: the viewBox grows downward by the caption's height (measured
    // with the longest step, so the framing doesn't jump as the steps change) and pins to the top. On a
    // phone the caption wraps to two rows, so this matters most there.
    var LONGEST = STEPS.reduce(function (a, b) { return b.length > a.length ? b : a; });
    function fitViewBox() {
        var r = box.getBoundingClientRect(), bh = Math.max(1, r.height), now = chip.textContent;
        chip.textContent = LONGEST;
        var capH = cap.offsetHeight;
        chip.textContent = now;
        var room = Math.max(bh * 0.55, bh - capH - 20);   // px above the caption (12 inset + 8 clear)
        var h = Math.max(260, (GROUND + 4) * bh / room), w = Math.max(300, h * r.width / bh);
        svg.setAttribute('viewBox', (175 - w / 2) + ' 0 ' + w + ' ' + h);
    }
    svg.setAttribute('role', 'img');
    svg.setAttribute('aria-label', 'Esquema de cómo llegar: en el Hospital Vivian Pellas, entre a la primera torre, suba al segundo piso y siga hasta el consultorio 202.');
    svg.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;display:block';

    el('text', { x: '175', y: '22', 'text-anchor': 'middle', 'font-size': '11', 'font-weight': '700', fill: C.brand, 'letter-spacing': '0.05em' }).textContent = 'HOSPITAL VIVIAN PELLAS · MANAGUA';
    // The ground, far to each side.
    el('rect', { x: '-600', y: GROUND, width: '1550', height: '400', fill: C.soft, opacity: '0.95' });
    el('line', { x1: '-600', y1: GROUND, x2: '950', y2: GROUND, stroke: C.rule, 'stroke-width': '4', 'stroke-linecap': 'round' });
    // Another building of the hospital behind, faint (not named: only the first tower matters here).
    el('rect', { x: '292', y: '120', width: '96', height: String(GROUND - 120), rx: '3', fill: C.soft, opacity: '0.7' });
    // The first tower: five floors, windows, the lift shaft, and floor numbers.
    var TX = 104, TW = 172, TOP = GROUND - FLOOR * 5;
    el('rect', { x: TX, y: TOP, width: TW, height: String(GROUND - TOP), rx: '3', fill: '#fff', stroke: C.rule, 'stroke-width': '3' });
    for (var f = 1; f < 5; f++) { el('line', { x1: TX, y1: GROUND - FLOOR * f, x2: TX + TW, y2: GROUND - FLOOR * f, stroke: C.rule, 'stroke-width': '2' }); }
    for (var fl = 0; fl < 5; fl++) {
        for (var wx = TX + 54; wx < TX + TW - 12; wx += 22) {
            if (!(fl === 1 && wx > 224 && wx < 250)) { el('rect', { x: wx, y: GROUND - FLOOR * (fl + 1) + 11, width: '10', height: '12', rx: '1.5', fill: C.soft }); }
        }
        el('text', { x: TX + 10, y: GROUND - FLOOR * fl - 12, 'font-size': '10', 'font-weight': '700', fill: C.ink3 }).textContent = String(fl + 1);
    }
    el('rect', { x: T.x - 9, y: TOP + 6, width: '18', height: String(GROUND - TOP - 6), rx: '2', fill: 'none', stroke: C.accent, 'stroke-width': '1.5', 'stroke-dasharray': '3 3' });
    el('text', { x: TX + TW / 2, y: TOP - 8, 'text-anchor': 'middle', 'font-size': '11', 'font-weight': '700', fill: C.brand, 'letter-spacing': '0.05em' }).textContent = 'PRIMERA TORRE';
    // Office 202: its door on the second floor.
    el('rect', { x: END.x - 7, y: GROUND - FLOOR * 2 + 7, width: '14', height: String(FLOOR - 7), rx: '1.5', fill: C.brand, opacity: '0.18' });
    el('text', { x: END.x, y: GROUND - FLOOR * 2 + 4, 'text-anchor': 'middle', 'font-size': '10', 'font-weight': '700', fill: C.brand }).textContent = '202';

    // The route.
    var route = el('path', {
        d: 'M ' + S.x + ' ' + S.y + ' L ' + T.x + ' ' + T.y + ' L ' + U.x + ' ' + U.y + ' L ' + END.x + ' ' + END.y,
        fill: 'none', stroke: C.brand, 'stroke-width': '4', 'stroke-linecap': 'round', 'stroke-linejoin': 'round'
    });
    var walker = el('circle', { r: '6', fill: C.brand, stroke: '#fff', 'stroke-width': '2.5' });

    // Start: the way in, with an arrow.
    var entry = el('g', { transform: 'translate(' + (S.x - 18) + ' ' + (S.y - 26) + ')' });
    el('path', { d: 'M0 8 H18 M12 2 L18 8 L12 14', fill: 'none', stroke: C.brand, 'stroke-width': '2.5', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }, entry);
    // End: the office pin.
    var pin = el('g', { transform: 'translate(' + END.x + ' ' + END.y + ')', opacity: '0' });
    el('path', { d: 'M0 0 C-9 -12 -13 -18 -13 -25 A13 13 0 1 1 13 -25 C13 -18 9 -12 0 0 Z', fill: C.brand }, pin);
    el('circle', { cx: '0', cy: '-25', r: '5', fill: '#fff' }, pin);

    // Caption chip: the current step, plus the Google Maps link.
    var cap = document.createElement('div');
    cap.style.cssText = 'position:absolute;left:12px;right:12px;bottom:12px;display:flex;gap:8px;align-items:center;justify-content:space-between;flex-wrap:wrap;pointer-events:none';
    var chip = document.createElement('span');
    chip.className = 'placeholder-tag';
    chip.style.cssText = 'margin:0;font-family:var(--sans);font-size:12px;font-weight:600;color:var(--brand);transition:opacity .25s ease';
    var link = document.createElement('a');
    link.href = MAPS;
    link.target = '_blank';
    link.rel = 'noopener';
    link.textContent = 'Abrir en Google Maps ↗';
    link.style.cssText = 'pointer-events:auto;font-size:12px;font-weight:600;color:var(--brand);background:rgba(255,255,255,.94);padding:6px 10px;border-radius:999px;text-decoration:none';
    cap.appendChild(chip);
    cap.appendChild(link);

    Array.prototype.forEach.call(box.querySelectorAll('.placeholder-tag'), function (t) { t.remove(); });
    box.style.background = 'var(--bg-mint)';
    box.appendChild(svg);
    box.appendChild(cap);
    fitViewBox();
    window.addEventListener('resize', fitViewBox);

    var total = route.getTotalLength();
    var segs = [T.x - S.x, T.y - U.y, END.x - U.x];   // lengths of the three legs
    route.style.strokeDasharray = total + ' ' + total;
    var shown = -1;

    function setStep(i) {
        if (i !== shown) {
            shown = i;
            chip.textContent = STEPS[i];
        }
    }

    function update() {
        var r = box.getBoundingClientRect(), vh = window.innerHeight;
        // Walks while the box travels from 90% to 35% of the viewport height.
        var p = reduce ? 1 : Math.max(0, Math.min(1, (vh * 0.9 - r.top) / (vh * 0.55)));
        var drawn = total * p;
        route.style.strokeDashoffset = String(total - drawn);
        var at = route.getPointAtLength(drawn);
        walker.setAttribute('cx', at.x);
        walker.setAttribute('cy', at.y);
        pin.setAttribute('opacity', p > 0.97 ? '1' : '0');
        walker.setAttribute('opacity', p > 0.97 ? '0' : '1');
        var step = p <= 0.01 ? 0 : drawn < segs[0] ? 1 : drawn < segs[0] + segs[1] ? 2 : p < 0.97 ? 3 : 4;
        setStep(step);
    }

    var ticking = false;
    window.addEventListener('scroll', function () {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(function () {
                ticking = false;
                update();
            });
        }
    }, { passive: true });
    update();
})();
