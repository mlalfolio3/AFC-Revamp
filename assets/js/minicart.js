/* ==========================================================================
   American Frame – Mini cart
   Renders cart items into the #minicart drawer and keeps the header count in sync.

   Public API (window.AFMiniCart):
     setItems(items)        Replace the cart contents. Item shape:
                            { id, name, url, image, price, qty, options: [{ label, value }],
                              components?: [{ name, price, rows: [[label, value]] }], editUrl? }
     getItems()             Current items (copy).
     open() / close()       Show or hide the drawer.
     fromMagento(section)   Adapter for Magento customer-data 'cart' sections.

   Events (dispatched on #minicart, so the backend can sync changes):
     'minicart:change'  detail: { id, qty, action: 'update' | 'remove', items }
   ========================================================================== */
(function () {
  'use strict';

  var root = document.querySelector('[data-minicart]');
  if (!root) return;

  var $ = function (sel, ctx) { return (ctx || root).querySelector(sel); };
  var money = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' });
  var threshold = parseFloat(root.getAttribute('data-free-shipping')) || 0;
  var MAX_QTY = 99;
  // Sample items for previews. PHP prints #minicart-demo only on ?minicart=demo; the static
  // export always prints it with data-when-query, so check the URL here instead.
  var demoEl = document.getElementById('minicart-demo');
  if (demoEl && demoEl.dataset.whenQuery && location.search.indexOf(demoEl.dataset.whenQuery) < 0) demoEl = null;

  var els = {
    items: $('[data-minicart-items]'),
    empty: $('[data-minicart-empty]'),
    foot: $('[data-minicart-foot]'),
    count: $('[data-minicart-count]'),
    subtotal: $('[data-minicart-subtotal]'),
    shipping: $('[data-minicart-shipping]'),
    shippingText: $('[data-minicart-shipping-text]'),
    progress: $('[data-minicart-progress]'),
    progressBar: $('[data-minicart-progress-bar]'),
    status: $('[data-minicart-status]'),
    template: document.getElementById('minicart-item-template')
  };

  var items = [];

  /* ------------------------------------------------------------ helpers */
  function clampQty(n) { n = parseInt(n, 10); return Math.min(MAX_QTY, Math.max(1, isNaN(n) ? 1 : n)); }
  function totals() {
    return items.reduce(function (t, i) { t.qty += i.qty; t.subtotal += i.price * i.qty; return t; }, { qty: 0, subtotal: 0 });
  }
  function announce(msg) {
    els.status.textContent = '';
    setTimeout(function () { els.status.textContent = msg; }, 30);
  }
  function emit(id, qty, action) {
    root.dispatchEvent(new CustomEvent('minicart:change', { detail: { id: id, qty: qty, action: action, items: api.getItems() } }));
  }

  /* ------------------------------------------------------------ render */
  function renderItem(item) {
    var node = els.template.content.firstElementChild.cloneNode(true);
    var f = function (name) { return node.querySelector('[data-field="' + name + '"]'); };
    node.dataset.id = item.id;

    f('link').href = item.url;
    f('image').src = item.image;
    f('name').href = item.url;
    f('name').textContent = item.name;
    f('price').textContent = money.format(item.price * item.qty);

    f('edit').href = item.editUrl || item.url;
    f('edit').setAttribute('aria-label', 'Edit ' + item.name);

    // Same markup as the cart page / Magento (dl.child-items > dt + dd[.price + dl.item-options]).
    var pair = function (dl, label, value) {
      var dt = document.createElement('dt'), dd = document.createElement('dd');
      dt.textContent = label;
      if (typeof value === 'string') dd.textContent = value; else dd.appendChild(value);
      dl.appendChild(dt); dl.appendChild(dd);
    };
    var opts = item.options || [], comps = item.components || [];
    // Designs with parts (Service / Art Dimensions) skip the option lines; "See details" lists the parts.
    if (!comps.length) opts.forEach(function (o) { pair(f('options'), o.label, o.value); });
    if (comps.length || !opts.length) f('options').remove();
    if (comps.length) {
      comps.forEach(function (c) {
        var frag = document.createDocumentFragment();
        var pr = document.createElement('div'); pr.className = 'price'; pr.textContent = money.format(c.price); frag.appendChild(pr);
        if (c.rows && c.rows.length) {
          var io = document.createElement('dl'); io.className = 'item-options';
          c.rows.forEach(function (r) { pair(io, r[0], r[1]); });
          frag.appendChild(io);
        }
        pair(f('parts'), c.name, frag);
      });
    } else {
      f('partsbox').remove();
    }

    var qty = f('qty');
    qty.value = item.qty;
    qty.setAttribute('aria-label', 'Quantity for ' + item.name);
    f('qty-group').setAttribute('aria-label', 'Quantity for ' + item.name);
    node.querySelector('[data-action="dec"]').disabled = item.qty <= 1;
    node.querySelector('[data-action="inc"]').disabled = item.qty >= MAX_QTY;
    node.querySelector('[data-action="remove"]').setAttribute('aria-label', 'Remove ' + item.name);
    return node;
  }

  function render() {
    var t = totals();
    var hasItems = items.length > 0;

    els.items.replaceChildren.apply(els.items, items.map(renderItem));
    els.items.hidden = !hasItems;
    els.empty.hidden = hasItems;
    els.foot.hidden = !hasItems;
    els.count.textContent = '(' + t.qty + ')';
    els.subtotal.textContent = money.format(t.subtotal);

    // Free-shipping progress
    var showBar = threshold > 0 && hasItems;
    els.shipping.hidden = !showBar;
    if (showBar) {
      var remaining = threshold - t.subtotal;
      var pct = Math.min(100, Math.round((t.subtotal / threshold) * 100));
      els.progressBar.style.width = pct + '%';
      els.progress.setAttribute('aria-valuenow', String(pct));
      els.shipping.classList.toggle('is-complete', remaining <= 0);
      els.shippingText.innerHTML = remaining > 0
        ? 'You’re <strong>' + money.format(remaining) + '</strong> away from <strong>FREE shipping</strong>.'
        : 'You’ve unlocked <strong>FREE shipping</strong>!';
    }

    if (window.AFHeader) window.AFHeader.setCartCount(t.qty);
    // Prototype persistence so the cart survives page loads (Magento keeps the real quote server-side).
    try { if (!demoEl) localStorage.setItem('af-cart', JSON.stringify(items)); } catch (err) { /* storage unavailable */ }
    document.dispatchEvent(new CustomEvent('af-cart:render', { detail: { items: api.getItems(), totals: t } }));
  }

  /* ------------------------------------------------------------ interactions */
  function update(id, qty) {
    var item = items.filter(function (i) { return i.id === id; })[0];
    if (!item) return;
    qty = clampQty(qty);
    if (qty === item.qty) return render();
    item.qty = qty;
    render();
    var input = els.items.querySelector('[data-id="' + id + '"] [data-field="qty"]');
    if (input) input.focus();
    announce(item.name + ' quantity updated to ' + qty + '.');
    emit(id, qty, 'update');
  }

  function remove(id) {
    var idx = -1;
    items.forEach(function (i, n) { if (i.id === id) idx = n; });
    if (idx < 0) return;
    var removed = items.splice(idx, 1)[0];
    render();
    // Keep focus inside the drawer: next item, previous item, or the empty-state CTA.
    var rows = els.items.querySelectorAll('.minicart-item');
    var target = rows[Math.min(idx, rows.length - 1)];
    var focusEl = target ? target.querySelector('.minicart-item__name') : els.empty.querySelector('a');
    if (focusEl) focusEl.focus();
    announce(removed.name + ' removed from your cart.');
    emit(id, 0, 'remove');
  }

  els.items.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-action]');
    if (!btn) return;
    var row = btn.closest('.minicart-item');
    var id = row.dataset.id;
    var current = items.filter(function (i) { return i.id === id; })[0];
    if (!current) return;
    if (btn.dataset.action === 'inc') update(id, current.qty + 1);
    if (btn.dataset.action === 'dec') update(id, current.qty - 1);
    if (btn.dataset.action === 'remove') remove(id);
  });

  els.items.addEventListener('change', function (e) {
    if (!e.target.matches('[data-field="qty"]')) return;
    update(e.target.closest('.minicart-item').dataset.id, e.target.value);
  });
  els.items.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && e.target.matches('[data-field="qty"]')) { e.preventDefault(); e.target.blur(); e.target.focus(); }
  });

  /* ------------------------------------------------------------ public API */
  var api = {
    setItems: function (list) {
      items = (list || []).map(function (i) {
        return {
          id: String(i.id), name: String(i.name || ''), url: i.url || '#', image: i.image || '',
          price: Number(i.price) || 0, qty: clampQty(i.qty), options: Array.isArray(i.options) ? i.options : [],
          components: Array.isArray(i.components) ? i.components : [], editUrl: i.editUrl || ''
        };
      });
      render();
    },
    getItems: function () { return items.map(function (i) { return Object.assign({}, i); }); },
    update: function (id, qty) { update(String(id), qty); },
    remove: function (id) { remove(String(id)); },
    totals: function () { return totals(); },
    open: function () { window.AFDrawer && window.AFDrawer.open(root.id); },
    close: function () { window.AFDrawer && window.AFDrawer.close(root.id); },
    /** Map a Magento customer-data 'cart' section to mini cart items. */
    fromMagento: function (section) {
      api.setItems(((section && section.items) || []).map(function (i) {
        return {
          id: i.item_id, name: i.product_name, url: i.product_url,
          image: i.product_image && i.product_image.src,
          price: i.product_price_value, qty: i.qty, options: i.options
        };
      }));
    }
  };
  window.AFMiniCart = api;

  /* ------------------------------------------------------------ initial state */
  var initial = [];
  if (demoEl) { try { initial = JSON.parse(demoEl.textContent); } catch (err) { initial = []; } }
  else { try { initial = JSON.parse(localStorage.getItem('af-cart') || '[]') || []; } catch (err) { initial = []; } }
  api.setItems(initial);
})();
