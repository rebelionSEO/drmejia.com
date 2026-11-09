// Pediatría hero (prototype; the page doesn't exist yet): a growth chart beside the title, in the
// homepage's particle style. WHO length-for-age curves (P3, P15, P50, P85, P97) and one healthy
// child's measurements at the usual well-child visits, plotted one by one; hovering an age lights
// that visit and names it. Behind it, out of focus: a teddy bear, a stethoscope, a vaccination card
// and a baby bottle.
(function () {
    'use strict';

    var hero = document.querySelector('.page-hero');
    var h1 = hero && hero.querySelector('h1');
    if (!hero || !h1) {
        return;
    }
    var VISITS = ['Al nacer', '1 mes', '2 meses', '4 meses', '6 meses', '9 meses', '12 meses', '15 meses', '18 meses', '24 meses'];

    hero.classList.add('mx-has-scene');
    var canvas = document.createElement('canvas');
    canvas.className = 'mx-scene mx-scene-canvas';
    canvas.setAttribute('data-scene', 'growth');
    canvas.setAttribute('aria-hidden', 'true');
    var stage = document.createElement('div');
    stage.className = 'mx-stage';
    var keep = document.createElement('div');
    keep.className = 'mx-keep';
    var tag = document.createElement('div');
    tag.className = 'mx-tag';
    tag.setAttribute('aria-hidden', 'true');
    var cap = document.createElement('p');
    cap.className = 'mx-caption';
    // Phones and tablets have no hover: the hint says "toque" there, and a tap lights the visit (tapFocus).
    var touch = window.matchMedia('(hover: none)').matches;
    cap.innerHTML = '<b>Su crecimiento, consulta a consulta.</b> ' + (touch ? 'Toque una consulta.' : 'Pase el cursor por una consulta.');
    [canvas, stage, keep, tag, cap].forEach(function (el) { hero.appendChild(el); });

    // Where the text actually ends (block elements span the whole container, their text does not).
    function inkBox(el) {
        var rg = document.createRange(), box = null;
        rg.selectNodeContents(el);
        Array.prototype.forEach.call(rg.getClientRects(), function (r) {
            if (!r.width) { return; }
            box = box ? { l: Math.min(box.l, r.left), t: Math.min(box.t, r.top), r: Math.max(box.r, r.right), b: Math.max(box.b, r.bottom) }
                : { l: r.left, t: r.top, r: r.right, b: r.bottom };
        });
        return box;
    }

    // Desktop: the scene fills the space right of the title. Narrow screens: a band under the text.
    function layout() {
        var hr = hero.getBoundingClientRect(), wide = hr.width >= 900;
        var ink = null;
        Array.prototype.forEach.call(hero.querySelectorAll('.container > *'), function (el) {
            var r = inkBox(el);
            if (r) { ink = ink ? { l: Math.min(ink.l, r.l), t: Math.min(ink.t, r.t), r: Math.max(ink.r, r.r), b: Math.max(ink.b, r.b) } : r; }
        });
        if (!ink) { return; }
        var left = ink.l - hr.left, right = ink.r - hr.left, topY = ink.t - hr.top, bottom = ink.b - hr.top;
        keep.style.cssText = 'left:' + left + 'px;top:' + topY + 'px;width:' + (right - left) + 'px;height:' + (bottom - topY) + 'px';
        if (wide) {
            hero.style.paddingBottom = '';
            var x0 = right + 32;
            // room on the left for the cm labels and below for the months, then the caption
            stage.style.cssText = 'left:' + (x0 + 40) + 'px;right:' + Math.round(hr.width * 0.03) + 'px;top:22px;bottom:74px';
            cap.style.cssText = 'left:' + x0 + 'px;right:24px;bottom:16px;text-align:center';
        } else {
            hero.style.paddingBottom = '350px';
            stage.style.cssText = 'left:46px;right:14px;bottom:72px;height:260px';
            cap.style.cssText = 'left:16px;right:16px;bottom:14px;text-align:center';
        }
    }

    // Axis labels in the page's own type, placed on the chart's axes (the scene shares its geometry).
    var axes = document.createElement('div');
    axes.setAttribute('aria-hidden', 'true');
    axes.style.cssText = 'position:absolute;inset:0;pointer-events:none;z-index:1;opacity:0;transition:opacity .8s ease 1.2s';
    hero.appendChild(axes);
    function placeAxes() {
        var g = canvas.mxGrowth;
        if (!g) { return; }
        var hr = hero.getBoundingClientRect(), sr = stage.getBoundingClientRect();
        var u = g.unit(sr), cx = sr.left - hr.left + sr.width / 2, cy = sr.top - hr.top + sr.height / 2;
        var html = '';
        g.months.forEach(function (m, k) {
            var p = g.xy(m, 44);
            html += '<span class="mx-axis" style="left:' + (cx + p[0] * u) + 'px;top:' + (cy - p[1] * u + 12) + 'px;transform:translateX(-50%)">' + m + (k === g.months.length - 1 ? ' meses' : '') + '</span>';
        });
        g.cm.forEach(function (c) {
            var p = g.xy(0, c);
            html += '<span class="mx-axis" style="left:' + (cx + p[0] * u - 10) + 'px;top:' + (cy - p[1] * u) + 'px;transform:translate(-100%,-50%)">' + c + (c === g.cm[g.cm.length - 1] ? ' cm' : '') + '</span>';
        });
        axes.innerHTML = html;
        axes.style.opacity = '1';
    }
    var waitAxes = setInterval(function () {
        if (canvas.mxGrowth) { clearInterval(waitAxes); placeAxes(); }
    }, 250);
    setTimeout(function () { clearInterval(waitAxes); }, 15000);

    layout();
    window.addEventListener('resize', function () { layout(); placeAxes(); });
    window.addEventListener('load', layout);

    // The tag follows the pointer and names what is under it.
    var last = null, px = 0, py = 0;
    function show() {
        var h = canvas.mxHover;
        var text = h === null || h === undefined ? '' : VISITS[h] + ' · ' + (canvas.mxValue ? canvas.mxValue(h) : '');
        if (text !== last) {
            last = text;
            if (text) { tag.textContent = text; }
            tag.classList.toggle('is-on', !!text);
        }
        tag.style.left = px + 14 + 'px';
        tag.style.top = py - 34 + 'px';
    }
    var ticking = false;
    document.addEventListener('pointermove', function (e) {
        var hr = hero.getBoundingClientRect();
        px = e.clientX - hr.left;
        py = e.clientY - hr.top;
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(function () { ticking = false; show(); setTimeout(show, 120); });
        }
    });
    document.addEventListener('pointerleave', function () { setTimeout(show, 60); });
    // A tap focuses the scene for 3.5 s (scenes.js); place the tag at the tap, then hide it with the focus.
    document.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse') { return; }
        var hr = hero.getBoundingClientRect();
        px = e.clientX - hr.left;
        py = e.clientY - hr.top;
        [60, 160, 3600].forEach(function (t) { setTimeout(show, t); });
    }, { passive: true });
    canvas.addEventListener('mxhover', show);   // the scene says when what's under the pointer changes
})();
