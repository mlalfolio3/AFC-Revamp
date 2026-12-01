/* ==========================================================================
   American Frame – Frame customizer (prototype of the live step-by-step designer).
   Steps: Service → Art Size → Mat Board Style → (Top) / Bottom Mat Color → Cut & Offset
          → Glazing and Mounting → Review. Live preview, running price, Add to Cart.
   Prices are a prototype estimate (see includes/customize-data.php).
   ========================================================================== */
(function () {
  'use strict';
  var doc = document, root = doc.querySelector('[data-cz]');
  if (!root) return;
  var $ = function (s, c) { return (c || root).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || root).querySelectorAll(s)); };
  var cfg = JSON.parse(doc.getElementById('cz-config').textContent);
  var form = $('[data-cz-form]');
  var money = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' });
  var R = cfg.rates, REVEAL = 0.25;
  var matById = {}; cfg.mats.forEach(function (m) { matById[m.id] = m; });
  var artURL = null;

  // Heading used in "Next: …" (matches the live wording)
  var NEXT_TITLE = {
    service: 'Select Your Service', size: 'Art Size', style: 'Choose Mat Board Style',
    'color-top': 'Choose Top Mat Board Color', 'color-bottom': 'Choose Bottom Mat Board Color',
    cut: 'Choose Bottom Mat Board Cut & Offset', glazing: 'Glazing and Mounting', review: 'Review'
  };

  /* Helpers ------------------------------------------------------------------- */
  var val = function (name) {
    var el = form.elements[name]; if (!el) return '';
    if (el instanceof RadioNodeList) return el.value;
    return el.value;
  };
  var size = function (name) { return (+val(name + '_in') || 0) + (+val(name + '_fr') || 0); };
  var r2 = function (n) { return Math.round(n * 100) / 100; };
  function inch(x) {
    var whole = Math.floor(x + 1e-6), eighths = Math.round((x - whole) * 8);
    if (eighths === 8) { whole += 1; eighths = 0; }
    var frac = { 1: '1/8', 2: '1/4', 3: '3/8', 4: '1/2', 5: '5/8', 6: '3/4', 7: '7/8' }[eighths];
    return (whole || !frac ? whole : '') + (frac ? (whole ? ' ' : '') + frac : '') + '"';
  }
  var dimText = function (w, h) { return inch(w) + ' x ' + inch(h); };

  /* State + geometry + price -------------------------------------------------- */
  function state() {
    var s = {
      service: val('service'), preview: val('preview'), style: val('style'), cut: val('cut'),
      overlap: +val('overlap') || 0, borders: val('borders'),
      art: { w: size('w'), h: size('h') },
      matTop: matById[val('mat_top')], matBottom: matById[val('mat_bottom')],
      acrylic: val('acrylic'), mount: val('mount'),
      name: (val('design_name') || '').trim() || 'My Custom Design', qty: Math.max(1, Math.min(99, parseInt(val('qty'), 10) || 1))
    };
    s.hasMat = s.style !== 'none';
    s.double = s.style === 'double';
    var b = s.borders === 'custom' ? { t: size('bt'), s: size('bs'), b: size('bb') } : { t: size('b'), s: size('b'), b: size('b') };
    s.b = s.hasMat ? b : { t: 0, s: 0, b: 0 };
    var ov = s.hasMat && s.cut !== 'nocut' ? s.overlap : 0;
    // Opening the art shows through (bottom mat window); top window adds the reveal on a double mat.
    s.window = { w: Math.max(0.5, s.art.w - 2 * ov), h: Math.max(0.5, s.art.h - 2 * ov) };
    var face = s.double && s.cut !== 'nocut' ? { w: s.window.w + 2 * REVEAL, h: s.window.h + 2 * REVEAL } : s.window;
    if (s.cut === 'nocut' || !s.hasMat) face = { w: s.art.w, h: s.art.h };
    s.face = face;
    s.inside = { w: face.w + 2 * s.b.s, h: face.h + s.b.t + s.b.b };
    var rail = Math.max(0.25, cfg.product.width - R.rabbet);
    s.outside = { w: s.inside.w + 2 * rail, h: s.inside.h + 2 * rail };
    s.lines = lines(s);
    s.unit = r2(s.lines.reduce(function (t, l) { return t + l.price; }, 0));
    return s;
  }

  function lines(s) {
    var A = s.inside.w * s.inside.h, U = 2 * (s.inside.w + s.inside.h), dims = dimText(s.inside.w, s.inside.h), out = [];
    if (s.service === 'print') {
      out.push({ name: 'Frame and Mount My Print', price: r2(U * R.mount_print_per_ui), rows: [] });
      out.push({ name: 'DPPM230 - Moab Lasal Photo Matte (230 gsm) Digital Paper', price: r2(s.art.w * s.art.h * R.paper_per_sqin), rows: [['Dimensions', dimText(s.art.w, s.art.h)]] });
    }
    out.push({ name: (cfg.product.sku ? cfg.product.sku + ' - ' : '') + cfg.product.line, price: r2(U * R.frame_per_ui), rows: [['Dimensions', dims]] });
    if (s.hasMat) {
      var cutLabel = { nocut: 'No Cut', rect: 'Rectangle Cut', round: 'Round Cut' }[s.cut];
      var borders = 'Top: ' + inch(s.b.t) + ', Sides: ' + inch(s.b.s) + ', Bottom: ' + inch(s.b.b);
      var matLine = function (m, which) {
        var rows = [['Dimensions', dims], ['Details', which + ' Mat, ' + cutLabel]];
        if (s.cut !== 'nocut' && which === 'Bottom') rows.push(['Mat Overlap', inch(s.overlap)]);
        if (which === 'Top' || !s.double) rows.push(['Borders', borders]);
        if (which === 'Bottom' && s.double) rows.push(['Reveal', inch(REVEAL)]);
        var premium = m.sku === '909-4' ? 1.12 : 1;
        return { name: (m.sku ? m.sku + ' - ' : '') + m.name, price: r2(Math.max(4, A * R.mat_per_sqin * premium)), rows: rows };
      };
      if (s.double) out.push(matLine(s.matTop, 'Top'));
      out.push(matLine(s.matBottom, 'Bottom'));
    }
    var acr = cfg.acrylics.filter(function (a) { return a.sku === s.acrylic; })[0];
    if (acr && acr.sku !== 'none') out.push({ name: acr.sku + ' - ' + acr.line, price: r2((R.acrylic_base + A * R.acrylic_per_sqin) * acr.f), rows: [['Dimensions', dims]] });
    var mt = cfg.mounts.filter(function (m) { return m.sku === s.mount; })[0];
    if (mt && mt.sku !== 'none') out.push({ name: mt.sku + ' - ' + mt.name, price: r2(A * R.mount_per_sqin * mt.f), rows: [['Dimensions', dims]] });
    return out;
  }

  /* Rendering ----------------------------------------------------------------- */
  var preview = $('[data-cz-preview]'), frame = $('[data-cz-frame]'), mat = $('[data-cz-mat]'), mat2 = $('[data-cz-mat2]'), win = $('[data-cz-window]'), art = $('[data-cz-art]');

  function renderPreview(s) {
    var box = preview.getBoundingClientRect(), maxW = box.width || 420, maxH = Math.min(box.width || 420, 460);
    var k = Math.min(maxW / s.outside.w, maxH / s.outside.h);
    var rail = (s.outside.w - s.inside.w) / 2 * k;
    frame.style.width = s.outside.w * k + 'px'; frame.style.height = s.outside.h * k + 'px';
    frame.style.padding = rail + 'px';
    frame.style.setProperty('--lip', Math.max(1.5, rail * 0.16) + 'px');
    mat.style.padding = s.b.t * k + 'px ' + s.b.s * k + 'px ' + s.b.b * k + 'px';
    mat.style.background = s.hasMat ? (s.double ? s.matTop.hex : s.matBottom.hex) : 'transparent';
    var reveal = s.double && s.cut !== 'nocut' ? REVEAL * k : 0;
    mat2.style.padding = reveal + 'px';
    mat2.style.background = s.double ? s.matBottom.hex : 'transparent';
    var w = (s.cut === 'nocut' && s.hasMat ? s.art.w : s.window.w) * k, h = (s.cut === 'nocut' && s.hasMat ? s.art.h : s.window.h) * k;
    win.style.width = w + 'px'; win.style.height = h + 'px';
    win.classList.toggle('is-round', s.hasMat && s.cut === 'round');
    win.classList.toggle('is-bevel', s.hasMat && s.cut !== 'nocut');
    win.classList.toggle('is-float', s.hasMat && s.cut === 'nocut');
    mat2.classList.toggle('is-round', s.double && s.cut === 'round');
    if (artURL) { art.src = artURL; art.hidden = false; } else { art.hidden = true; }
  }

  function renderSummary(s) {
    var svc = cfg.services.filter(function (x) { return x.id === s.service; })[0];
    $('[data-cz-kit]').textContent = svc ? svc.kit : '';
    $$('[data-cz-total]').forEach(function (el) {
      var t = money.format(s.unit * (el.closest('.cz-buy') ? s.qty : 1));
      if (el.textContent !== t) { el.textContent = t; el.classList.remove('is-bump'); void el.offsetWidth; el.classList.add('is-bump'); }
    });
    var rows = [['Art Size', 'W:' + inch(s.art.w) + ' x H:' + inch(s.art.h)]];
    if (s.hasMat && s.cut !== 'nocut') rows.push(['Mat Window Opening', 'W:' + inch(s.face.w) + ' x H:' + inch(s.face.h)]);
    if (s.hasMat) rows.push(['Mat Borders', 'Top: ' + inch(s.b.t) + ', Sides: ' + inch(s.b.s) + ', Bottom: ' + inch(s.b.b)]);
    rows.push(['Frame Inside', 'W:' + inch(s.inside.w) + ' x H:' + inch(s.inside.h)]);
    rows.push(['Frame Outside', 'W:' + inch(s.outside.w) + ' x H:' + inch(s.outside.h)]);
    var dl = $('[data-cz-dims]'); dl.replaceChildren();
    rows.forEach(function (r) { var dt = doc.createElement('dt'), dd = doc.createElement('dd'); dt.textContent = r[0]; dd.textContent = r[1]; dl.append(dt, dd); });

    // Option prices in the glazing step, for the current size
    var A = s.inside.w * s.inside.h;
    cfg.acrylics.forEach(function (a) { var el = $('[data-cz-price="acrylic:' + a.sku + '"]'); if (el) el.textContent = a.sku === 'none' ? '' : money.format((R.acrylic_base + A * R.acrylic_per_sqin) * a.f); });
    cfg.mounts.forEach(function (m) { var el = $('[data-cz-price="mount:' + m.sku + '"]'); if (el) el.textContent = m.sku === 'none' ? '' : money.format(A * R.mount_per_sqin * m.f); });

    ['top', 'bottom'].forEach(function (l) {
      var m = l === 'top' ? s.matTop : s.matBottom, el = $('[data-cz-mat-name="' + l + '"]');
      if (el && m) el.textContent = '· ' + (m.sku ? m.sku + ' – ' + m.name : m.name);
    });
  }

  function renderReview(s) {
    var dl = $('[data-cz-review]'); dl.replaceChildren();
    var add = function (title, rows, price) {
      var dt = doc.createElement('dt'), dd = doc.createElement('dd'); dt.textContent = title;
      rows.forEach(function (r) { var p = doc.createElement('span'); p.textContent = r[0] + ': ' + r[1]; dd.appendChild(p); });
      if (price != null) { var pr = doc.createElement('strong'); pr.textContent = money.format(price); dd.appendChild(pr); }
      dl.append(dt, dd);
    };
    add('Art Dimensions', [['Size', dimText(s.art.w, s.art.h)]]);
    s.lines.forEach(function (l) { add(l.name, l.rows, l.price); });
  }

  function showHide(s) {
    $$('[data-cz-show]').forEach(function (el) {
      var rule = el.getAttribute('data-cz-show'), on;
      if (rule === 'upload') on = s.service === 'print' || s.preview === 'yes';
      else {
        var neg = rule.indexOf('!=') > -1, parts = rule.split(neg ? '!=' : '=');
        var v = parts[0] === 'service' ? s.service : parts[0] === 'cut' ? s.cut : parts[0] === 'borders' ? s.borders : val(parts[0]);
        on = neg ? v !== parts[1] : v === parts[1];
      }
      el.hidden = !on;
    });
    $('[data-cz-upload-label]').textContent = s.service === 'print' ? 'Upload your print file' : 'Upload a preview image';
  }

  /* Steps ------------------------------------------------------------------- */
  var stepEls = $$('.cz-step'), current = 'service', visited = { service: true };
  function activeSteps(s) {
    return stepEls.filter(function (el) {
      var id = el.dataset.step;
      if (id === 'color-top') return s.double;
      if (id === 'color-bottom' || id === 'cut') return s.hasMat;
      return true;
    }).map(function (el) { return el.dataset.step; });
  }
  function renderSteps(s) {
    var steps = activeSteps(s);
    if (steps.indexOf(current) < 0) current = steps[Math.min(steps.length - 1, 2)];
    var list = $('[data-cz-chips]'), seg = $('[data-cz-seg]'); list.replaceChildren(); seg.replaceChildren();
    var cutName = { nocut: 'No Cut', rect: 'Rectangle', round: 'Round' }[s.cut];
    var styleName = { single: 'Single Mat', double: 'Double Mat', none: 'No Mat' }[s.style];
    var acr = s.acrylic === 'none' ? 'No acrylic' : s.acrylic, mnt = s.mount === 'none' ? 'no mounting' : s.mount;
    var svc = cfg.services.filter(function (x) { return x.id === s.service; })[0];
    var matLabel = function (m) { return m ? (m.sku ? m.sku + ' – ' + m.name : m.name) : ''; };
    var VALUE = {
      service: svc ? svc.title : '', size: dimText(s.art.w, s.art.h), style: styleName,
      'color-top': matLabel(s.matTop), 'color-bottom': matLabel(s.matBottom),
      cut: cutName + (s.cut !== 'nocut' ? ' · ' + (s.borders === 'equal' ? inch(s.b.t) + ' borders' : 'custom borders') : ''),
      glazing: acr + ' · ' + mnt, review: money.format(s.unit)
    };
    var curIdx = steps.indexOf(current);
    steps.forEach(function (id, i) {
      var el = stepEls.filter(function (x) { return x.dataset.step === id; })[0];
      var state = id === current ? 'is-current' : (i < curIdx || visited[id]) ? 'is-done' : '';
      var li = doc.createElement('li'), b = doc.createElement('button');
      b.type = 'button'; b.className = 'cz-chip ' + state; b.dataset.go = id;
      b.innerHTML = '<span class="cz-chip__n"></span><span class="cz-chip__text"><span class="cz-chip__label"></span><span class="cz-chip__value"></span></span>';
      b.querySelector('.cz-chip__n').textContent = String(i + 1).padStart(2, '0');
      b.querySelector('.cz-chip__label').textContent = el.dataset.label;
      b.querySelector('.cz-chip__value').textContent = VALUE[id] || '';
      if (id === current) b.setAttribute('aria-current', 'step');
      li.appendChild(b); list.appendChild(li);
      var sg = doc.createElement('li'), sb = doc.createElement('button');
      sb.type = 'button'; sb.className = id === current ? 'is-current' : i < curIdx ? 'is-done' : visited[id] ? 'is-visited' : ''; sb.dataset.go = id; sb.tabIndex = -1; sb.title = el.dataset.label;
      sg.appendChild(sb); seg.appendChild(sg);
    });
    $('[data-cz-step-n]').textContent = String(curIdx + 1).padStart(2, '0');
    $('[data-cz-step-t]').textContent = String(steps.length).padStart(2, '0');
    $('[data-cz-step-name]').textContent = (stepEls.filter(function (x) { return x.dataset.step === current; })[0] || {}).dataset.label;
    stepEls.forEach(function (el) { el.hidden = el.dataset.step !== current; });
    var idx = steps.indexOf(current), next = steps[idx + 1];
    $('[data-cz-back]').disabled = idx === 0;
    var nb = $('[data-cz-next]');
    nb.hidden = !next;
    if (next) $('[data-cz-next-label]').textContent = 'Next: ' + NEXT_TITLE[next];
  }
  function go(id) {
    current = id; visited[id] = true;
    update();
    $('.cz-body').scrollTop = 0;
    var h = $('.cz-step:not([hidden]) .cz-h'); if (h) { h.setAttribute('tabindex', '-1'); h.focus({ preventScroll: true }); }
    // Mobile: bring the new step's heading into view only if it is above the screen
    if (window.innerWidth < 1024) {
      var top = $('.cz-steps').getBoundingClientRect().top;
      if (top < 0) window.scrollTo({ top: window.scrollY + top - 8 });
    }
  }
  function move(dir) {
    var s = state(), steps = activeSteps(s), i = steps.indexOf(current) + dir;
    if (dir > 0 && current === 'service' && s.service === 'print' && !artURL) {
      var msg = $('[data-cz-file-name]'); msg.hidden = false; msg.classList.add('is-error'); msg.textContent = 'Please upload the file you want printed.'; return;
    }
    if (i >= 0 && i < steps.length) go(steps[i]);
  }

  /* Change frame ---------------------------------------------------------------- */
  var frameNow = null;
  function setFrame(pid, quiet) {
    var f = cfg.frames.filter(function (x) { return x.pid === pid; })[0];
    if (!f) return;
    frameNow = f;
    cfg.product.name = f.name; cfg.product.sku = f.sku;
    cfg.product.line = /(Frame|Float)$/.test(f.name) ? f.name : f.name + ' Wood Picture Frame';
    $$('[data-cz-name]').forEach(function (el) { el.textContent = f.name; });
    var skuLine = $('[data-cz-sku-line]'); skuLine.hidden = !f.sku; skuLine.textContent = 'SKU: ' + f.sku;
    $('[data-cz-frame-name]').textContent = f.name;
    doc.title = 'Customize ' + f.name + ' | American Frame';
    frame.style.setProperty('--w1', f.w1); frame.style.setProperty('--w2', f.w2); frame.style.setProperty('--lipc', f.lip);
    $$('[data-cz-pick]').forEach(function (b) { var on = b.dataset.czPick === pid; b.classList.toggle('is-active', on); b.setAttribute('aria-checked', String(on)); });
    var active = $('.cz-frames__item.is-active'), list = $('[data-cz-frames]');
    if (active) list.scrollTo({ left: active.parentNode.offsetLeft - list.clientWidth / 2 + active.offsetWidth / 2, behavior: quiet ? 'auto' : 'smooth' });
    try { var u = new URL(location.href); u.searchParams.set('frame', pid); history.replaceState(null, '', u); } catch (e) {}
    if (!quiet) update();
  }
  $('[data-cz-frames]').addEventListener('click', function (e) { var b = e.target.closest('[data-cz-pick]'); if (b) setFrame(b.dataset.czPick); });
  var frameList = $('[data-cz-frames]');
  $$('[data-cz-frames-scroll]').forEach(function (b) { b.addEventListener('click', function () { frameList.scrollBy({ left: +b.dataset.czFramesScroll * frameList.clientWidth * 0.8, behavior: 'smooth' }); }); });
  // Hide an arrow when there is nothing more to scroll that way
  function syncFrameArrows() {
    var max = frameList.scrollWidth - frameList.clientWidth - 2;
    $$('[data-cz-frames-scroll]').forEach(function (b) { b.classList.toggle('is-hidden', +b.dataset.czFramesScroll < 0 ? frameList.scrollLeft <= 2 : frameList.scrollLeft >= max); });
  }
  frameList.addEventListener('scroll', syncFrameArrows, { passive: true });
  window.addEventListener('resize', syncFrameArrows);
  setTimeout(syncFrameArrows, 400);

  /* Update all -------------------------------------------------------------- */
  function update() {
    var s = state();
    showHide(s); renderSteps(s); renderPreview(s); renderSummary(s);
    if (current === 'review') renderReview(s);
    return s;
  }

  /* Events -------------------------------------------------------------------- */
  form.addEventListener('change', update);
  form.addEventListener('input', function (e) { if (e.target.name === 'design_name' || e.target.name === 'qty') update(); });
  $('[data-cz-next]').addEventListener('click', function () { move(1); });
  $('[data-cz-back]').addEventListener('click', function () { move(-1); });
  var menu = $('[data-cz-menu]'), menuBtn = $('[data-cz-menu-btn]');
  function setMenu(open) { menu.hidden = !open; menuBtn.setAttribute('aria-expanded', String(open)); }
  menuBtn.addEventListener('click', function () { setMenu(menu.hidden); });
  doc.addEventListener('click', function (e) { if (!menu.hidden && !e.target.closest('.cz-steps')) setMenu(false); });
  doc.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !menu.hidden) { setMenu(false); menuBtn.focus(); } });
  $('[data-cz-chips]').addEventListener('click', function (e) { var b = e.target.closest('[data-go]'); if (b) { setMenu(false); go(b.dataset.go); } });
  $('[data-cz-seg]').addEventListener('click', function (e) { var b = e.target.closest('[data-go]'); if (b) go(b.dataset.go); });
  $$('[data-cz-scroll]').forEach(function (b) { b.addEventListener('click', function () { $('[data-cz-chips]').scrollBy({ left: +b.dataset.czScroll * 220, behavior: 'smooth' }); }); });
  $$('[data-cz-qty]').forEach(function (b) { b.addEventListener('click', function () { var q = form.elements.qty; q.value = Math.max(1, Math.min(99, (+q.value || 1) + +b.dataset.czQty)); update(); }); });

  // Upload (preview image or print file)
  $('[data-cz-file]').addEventListener('change', function (e) {
    var f = e.target.files && e.target.files[0], msg = $('[data-cz-file-name]');
    if (!f) return;
    if (!/^image\//.test(f.type)) { msg.hidden = false; msg.classList.add('is-error'); msg.textContent = 'Please choose an image file (JPG or PNG).'; return; }
    if (artURL) URL.revokeObjectURL(artURL);
    artURL = URL.createObjectURL(f);
    msg.hidden = false; msg.classList.remove('is-error'); msg.textContent = f.name;
    // Use the image's proportions as a starting art size (keeps width, sets height)
    var img = new Image();
    img.onload = function () {
      var w = size('w'), h = Math.max(1, Math.round(w * img.naturalHeight / img.naturalWidth * 8) / 8);
      form.elements.h_in.value = Math.floor(h); form.elements.h_fr.value = String(h - Math.floor(h));
      update();
    };
    img.src = artURL;
    update();
  });

  // Mat filters (per step)
  $$('.cz-step').forEach(function (step) {
    var fam = $('[data-cz-family]', step), ply = $('[data-cz-ply]', step);
    if (!fam) return;
    var apply = function () {
      var n = 0;
      $$('.cz-swatch', step).forEach(function (sw) {
        var ok = (!fam.value || sw.dataset.family === fam.value) && (!ply.value || sw.dataset.ply === ply.value);
        sw.hidden = !ok; if (ok) n++;
      });
      $('[data-cz-none]', step).hidden = n > 0;
    };
    fam.addEventListener('change', function (e) { e.stopPropagation(); apply(); });
    ply.addEventListener('change', function (e) { e.stopPropagation(); apply(); });
  });

  // Find mat by SKU
  $$('[data-cz-find]').forEach(function (btn) {
    var layer = btn.dataset.czFind, input = $('[data-cz-sku="' + layer + '"]'), msg = $('[data-cz-sku-msg="' + layer + '"]');
    var find = function () {
      var q = input.value.trim().toLowerCase();
      if (!q) { msg.textContent = 'Enter a mat SKU, for example 900-4.'; return; }
      var m = cfg.mats.filter(function (x) { return x.sku && x.sku.toLowerCase() === q; })[0];
      if (!m) { msg.textContent = 'We couldn’t find a mat board with SKU “' + input.value.trim() + '”.'; return; }
      var r = form.querySelector('input[name="mat_' + layer + '"][value="' + m.id + '"]');
      r.checked = true; r.closest('.cz-swatch').hidden = false; r.closest('.cz-swatch').scrollIntoView({ block: 'nearest' });
      msg.textContent = 'Selected ' + m.sku + ' – ' + m.name + '.'; update();
    };
    btn.addEventListener('click', find);
    input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); find(); } });
  });

  /* Thumbnail for the cart ----------------------------------------------------- */
  function thumbnail(s, done) {
    var c = doc.createElement('canvas'), N = 320; c.width = c.height = N;
    var g = c.getContext('2d'); g.fillStyle = '#ffffff'; g.fillRect(0, 0, N, N);
    var k = (N - 24) / Math.max(s.outside.w, s.outside.h), ox = (N - s.outside.w * k) / 2, oy = (N - s.outside.h * k) / 2;
    var rail = (s.outside.w - s.inside.w) / 2 * k;
    g.fillStyle = frameNow ? frameNow.w2 : '#5a3c27'; g.fillRect(ox, oy, s.outside.w * k, s.outside.h * k);
    var ix = ox + rail, iy = oy + rail, iw = s.inside.w * k, ih = s.inside.h * k;
    g.fillStyle = frameNow && !/rgba/.test(frameNow.lip) ? frameNow.lip : '#141414'; var lip = Math.max(1.5, rail * 0.16); g.fillRect(ix - lip, iy - lip, iw + 2 * lip, ih + 2 * lip);
    g.fillStyle = s.hasMat ? (s.double ? s.matTop.hex : s.matBottom.hex) : '#d9d9d9'; g.fillRect(ix, iy, iw, ih);
    var fw = (s.cut === 'nocut' || !s.hasMat ? s.art.w : s.face.w) * k, fh = (s.cut === 'nocut' || !s.hasMat ? s.art.h : s.face.h) * k;
    var fx = ix + s.b.s * k, fy = iy + s.b.t * k;
    var shape = function (x, y, w, h) { g.beginPath(); if (s.hasMat && s.cut === 'round') g.ellipse(x + w / 2, y + h / 2, w / 2, h / 2, 0, 0, Math.PI * 2); else g.rect(x, y, w, h); };
    if (s.double && s.cut !== 'nocut') { g.fillStyle = s.matBottom.hex; shape(fx, fy, fw, fh); g.fill(); var rv = REVEAL * k; fx += rv; fy += rv; fw -= 2 * rv; fh -= 2 * rv; }
    var finish = function (img) {
      g.save(); shape(fx, fy, fw, fh); g.clip();
      if (img) { var r = Math.max(fw / img.naturalWidth, fh / img.naturalHeight); g.drawImage(img, fx + (fw - img.naturalWidth * r) / 2, fy + (fh - img.naturalHeight * r) / 2, img.naturalWidth * r, img.naturalHeight * r); }
      else { g.fillStyle = '#d6d6d6'; g.fillRect(fx, fy, fw, fh); }
      g.restore(); done(c.toDataURL('image/jpeg', .82));
    };
    if (artURL) { var im = new Image(); im.onload = function () { finish(im); }; im.onerror = function () { finish(null); }; im.src = artURL; } else finish(null);
  }

  // Add to Cart → same item shape the cart page renders (options + component lines)
  $('[data-cz-add]').addEventListener('click', function () {
    var s = state(), btn = this; btn.disabled = true;
    thumbnail(s, function (img) {
      var svc = cfg.services.filter(function (x) { return x.id === s.service; })[0];
      var item = {
        id: 'cz-' + Date.now(), name: s.name, url: cfg.product.url, editUrl: location.pathname, image: img,
        price: s.unit, qty: s.qty,
        options: [{ label: 'Service', value: svc.title }, { label: 'Art Dimensions', value: dimText(s.art.w, s.art.h) }],
        components: s.lines.map(function (l) { return { name: l.name, price: l.price, rows: l.rows }; })
      };
      var cart = window.AFMiniCart;
      if (cart) { var items = cart.getItems(); items.unshift(item); cart.setItems(items); }
      window.location.href = cfg.cartUrl;
    });
  });

  // Save design, change frame → keep the design in this browser and go back to the frames
  $('[data-cz-save]').addEventListener('click', function () {
    var s = state(), data = {};
    Array.prototype.forEach.call(form.elements, function (el) { if (!el.name) return; if ((el.type === 'radio' || el.type === 'checkbox') && !el.checked) return; data[el.name] = el.value; });
    try { var saved = JSON.parse(localStorage.getItem('af-designs') || '[]'); saved.unshift({ name: s.name, product: cfg.product.sku, savedAt: new Date().toISOString(), data: data }); localStorage.setItem('af-designs', JSON.stringify(saved.slice(0, 20))); } catch (e) {}
    var msg = $('[data-cz-saved]'); msg.hidden = false; msg.textContent = '“' + s.name + '” saved. Taking you to choose another frame…';
    setTimeout(function () { window.location.href = cfg.listUrl; }, 1200);
  });

  window.addEventListener('resize', function () { renderPreview(state()); });
  var startPid = (new URLSearchParams(location.search)).get('frame') || cfg.framePid;
  setFrame(cfg.frames.some(function (f) { return f.pid === startPid; }) ? startPid : cfg.framePid, true);
  update();
})();
