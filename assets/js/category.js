/* ==========================================================================
   American Frame – Category page: read more, sort, grid density, mobile filters,
   lazy YouTube, Add to Cart (QuickShip kits → mini cart)
   ========================================================================== */
(function () {
  'use strict';
  var doc = document;
  var $ = function (s, c) { return (c || doc).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };

  /* Read more ------------------------------------------------------------------ */
  var intro = $('[data-readmore]'), more = $('[data-readmore-toggle]');
  if (intro && more) {
    intro.classList.add('is-clamped');
    more.addEventListener('click', function () {
      var open = intro.classList.toggle('is-clamped') === false;
      more.textContent = open ? 'Read Less' : 'Read More';
      more.setAttribute('aria-expanded', String(open));
    });
  }

  /* Sort (client-side over the rendered page; Magento re-queries with ?product_list_order=) */
  var grid = $('[data-plp-grid]'), sort = $('[data-plp-sort]');
  if (grid && sort) {
    sort.addEventListener('change', function () {
      var key = sort.value;
      var cards = $$('.pcard', grid);
      cards.sort(function (a, b) {
        if (key === 'name') return a.dataset.name.localeCompare(b.dataset.name);
        if (key === 'price') {
          var pa = a.dataset.price === '' ? Infinity : +a.dataset.price, pb = b.dataset.price === '' ? Infinity : +b.dataset.price;
          return pa - pb || (+a.dataset.pos - +b.dataset.pos);
        }
        return +a.dataset.pos - +b.dataset.pos;
      });
      cards.forEach(function (c) { grid.appendChild(c); });
    });
  }

  /* Products per row (desktop) ---------------------------------------------------- */
  $$('[data-plp-cols]').forEach(function (btn, _, all) {
    btn.addEventListener('click', function () {
      grid.setAttribute('data-cols', btn.dataset.plpCols);
      all.forEach(function (b) { var on = b === btn; b.classList.toggle('is-active', on); b.setAttribute('aria-pressed', String(on)); });
    });
  });

  /* Mobile filters panel ----------------------------------------------------------- */
  var panel = $('[data-plp-filters]'), opener = $('[data-plp-filters-open]');
  function setFilters(open) {
    if (!panel) return;
    panel.classList.toggle('is-open', open);
    if (opener) opener.setAttribute('aria-expanded', String(open));
    doc.body.classList.toggle('no-scroll', open);
    if (open) { var f = $('summary, a, button', panel); if (f) f.focus(); } else if (opener) opener.focus();
  }
  if (opener) opener.addEventListener('click', function () { setFilters(true); });
  $$('[data-plp-filters-close]').forEach(function (b) { b.addEventListener('click', function () { setFilters(false); }); });
  doc.addEventListener('keydown', function (e) { if (e.key === 'Escape' && panel && panel.classList.contains('is-open')) setFilters(false); });

  /* Filter layout (desktop): left sidebar (default) or flyout drawer; remembered per browser */
  var body = $('[data-plp]'), layoutBtns = $$('[data-plp-layout]');
  function setLayout(mode) {
    if (!body) return;
    if (mode !== 'flyout') mode = 'sidebar';
    body.setAttribute('data-filter-layout', mode);
    layoutBtns.forEach(function (b) { var on = b.dataset.plpLayout === mode; b.classList.toggle('is-active', on); b.setAttribute('aria-pressed', String(on)); });
    if (mode === 'sidebar' && panel && panel.classList.contains('is-open')) setFilters(false);
  }
  layoutBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      setLayout(b.dataset.plpLayout);
      try { localStorage.setItem('af-plp-filter-layout', b.dataset.plpLayout); } catch (e) {}
    });
  });
  var saved = null; try { saved = localStorage.getItem('af-plp-filter-layout'); } catch (e) {}
  setLayout(saved || (body && body.getAttribute('data-filter-layout')));   /* default comes from the markup */

  /* YouTube: load the player only when clicked ------------------------------------ */
  $$('[data-yt]').forEach(function (box) {
    var btn = $('button', box);
    btn.addEventListener('click', function () {
      var f = doc.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(box.dataset.yt) + '?autoplay=1&rel=0';
      f.title = box.dataset.ytTitle || 'Video';
      f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      f.allowFullscreen = true;
      box.innerHTML = '';
      box.appendChild(f);
    });
  });

  /* Add to Cart (same behaviour as the homepage cards) ----------------------------- */
  $$('[data-add-to-cart]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var product; try { product = JSON.parse(btn.getAttribute('data-product')); } catch (e) { return; }
      var cart = window.AFMiniCart;
      if (!cart) { window.location.href = product.url; return; }
      var items = cart.getItems(), found = false;
      items.forEach(function (i) { if (i.id === String(product.id)) { i.qty += 1; found = true; } });
      if (!found) { product.qty = 1; items.push(product); }
      cart.setItems(items);
      if (btn.dataset.goCart) { window.location.href = btn.dataset.goCart; return; }
      var label = btn.querySelector('span') || btn;
      if (!btn.dataset.label) btn.dataset.label = label.textContent;   // restore the button's own text
      btn.classList.add('is-added'); label.textContent = 'Added';
      setTimeout(function () { btn.classList.remove('is-added'); label.textContent = btn.dataset.label; }, 1800);
      if (!btn.hasAttribute('data-stay')) cart.open();
    });
  });

  /* Filter lists: View more / View less for checkbox lists over 5 options --------- */
  $$('[data-filter-more]').forEach(function (btn) {
    var list = doc.getElementById(btn.getAttribute('aria-controls'));
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') !== 'true';
      $$('.is-extra', list).forEach(function (li) { li.hidden = !open; });
      btn.setAttribute('aria-expanded', String(open));
      btn.querySelector('span').textContent = open ? btn.dataset.less : btn.dataset.more;
      if (open) { var first = list.querySelector('.is-extra a'); if (first) first.focus({ preventScroll: true }); }
    });
  });
})();
