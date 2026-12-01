/* ==========================================================================
   American Frame – Shopping cart page. Renders the same cart the mini cart uses
   (window.AFMiniCart); in Magento these lines come from the quote.
   ========================================================================== */
(function () {
  'use strict';
  var doc = document;
  var root = doc.querySelector('[data-cart-page]');
  if (!root) return;
  var $ = function (s, c) { return (c || root).querySelector(s); };
  var money = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' });
  var threshold = +root.dataset.threshold || 0;
  var tpl = doc.getElementById('cart-line-tpl');
  var list = $('[data-cart-list]');

  if (/[?&]added=1/.test(location.search)) {
    var n = $('[data-cart-notice]'); n.hidden = false;
    history.replaceState(null, '', location.pathname);
  }

  function setItems(fn) { var cart = window.AFMiniCart; if (!cart) return; var items = cart.getItems(); items = fn(items) || items; cart.setItems(items); }

  function render(items) {
    var qty = 0, sub = 0;
    list.replaceChildren();
    items.forEach(function (it) {
      qty += it.qty; sub += it.price * it.qty;
      var li = tpl.content.firstElementChild.cloneNode(true);
      var f = function (k) { return li.querySelector('[data-f="' + k + '"]'); };
      li.dataset.id = it.id;
      f('link').href = it.url; f('image').src = it.image;
      f('name').href = it.url; f('name').textContent = it.name;
      f('wish').href = it.url;
      f('edit').href = it.editUrl || it.url; f('edit').setAttribute('aria-label', 'Edit ' + it.name);
      // Same markup as Magento's cart (dl.child-items > dt / dd[.price + dl.item-options]) so it maps 1:1.
      var pair = function (dl, label, value) {
        var dt = doc.createElement('dt'), dd = doc.createElement('dd');
        dt.textContent = label;
        if (typeof value === 'string') dd.textContent = value; else dd.appendChild(value);
        dl.append(dt, dd); return dd;
      };
      var comps = it.components || [], opts = it.options || [];
      if (comps.length) {
        var child = f('parts');
        opts.forEach(function (o) { pair(child, o.label, o.value); });
        comps.forEach(function (c) {
          var frag = doc.createDocumentFragment();
          var pr = doc.createElement('div'); pr.className = 'price'; pr.textContent = money.format(c.price); frag.appendChild(pr);
          if (c.rows && c.rows.length) {
            var io = doc.createElement('dl'); io.className = 'item-options';
            c.rows.forEach(function (r) { pair(io, r[0], r[1]); });
            frag.appendChild(io);
          }
          pair(child, c.name, frag);
        });
        f('opts').remove();
      } else {
        f('partsbox').remove();
        if (opts.length) opts.forEach(function (o) { pair(f('opts'), o.label, o.value); }); else f('opts').remove();
      }
      f('price').textContent = money.format(it.price);
      f('qty').value = it.qty; f('qty').setAttribute('aria-label', 'Quantity for ' + it.name);
      f('amount').textContent = money.format(it.price * it.qty);
      list.appendChild(li);
    });
    var has = items.length > 0;
    $('[data-cart-empty]').hidden = has;
    $('.cart-table__head').hidden = !has;
    $('[data-cart-extras]').hidden = !has;
    $('[data-cart-count]').textContent = has ? '(' + qty + ')' : '';
    $('[data-cart-subtotal]').textContent = money.format(sub);
    $('[data-cart-total]').textContent = money.format(sub);
    var checkout = $('[data-cart-checkout]');
    checkout.classList.toggle('is-disabled', !has); checkout.setAttribute('aria-disabled', String(!has));
    var ship = $('[data-cart-ship]');
    ship.hidden = !(threshold && has);
    if (threshold && has) {
      var left = threshold - sub;
      $('[data-cart-ship-bar]').style.width = Math.min(100, sub / threshold * 100) + '%';
      $('[data-cart-ship-text]').innerHTML = left > 0
        ? 'You’re <strong>' + money.format(left) + '</strong> away from <strong>FREE shipping</strong>.'
        : 'You’ve unlocked <strong>FREE shipping</strong>!';
      ship.classList.toggle('is-complete', left <= 0);
    }
  }

  list.addEventListener('click', function (e) {
    var b = e.target.closest('[data-act]'); if (!b) return;
    var id = b.closest('.cart-line').dataset.id, act = b.dataset.act;
    setItems(function (items) {
      if (act === 'remove') return items.filter(function (i) { return i.id !== id; });
      items.forEach(function (i) { if (i.id === id) i.qty = Math.max(1, Math.min(99, i.qty + (act === 'inc' ? 1 : -1))); });
    });
  });
  list.addEventListener('change', function (e) {
    if (!e.target.matches('[data-f="qty"]')) return;
    var id = e.target.closest('.cart-line').dataset.id, v = Math.max(1, Math.min(99, parseInt(e.target.value, 10) || 1));
    setItems(function (items) { items.forEach(function (i) { if (i.id === id) i.qty = v; }); });
  });

  // One-time demo seed: the saved designs from the live cart (prototype only).
  (function seed() {
    var node = doc.getElementById('cart-seed'), cart = window.AFMiniCart;
    if (!node || !cart) return;
    var KEY = 'af-cart-seeded-v2';   // bump to refresh the sample designs
    try { if (localStorage.getItem(KEY)) return; localStorage.setItem(KEY, '1'); } catch (e) { return; }
    var designs = []; try { designs = JSON.parse(node.textContent); } catch (e) { return; }
    var ids = designs.map(function (d) { return d.id; });
    cart.setItems(designs.concat(cart.getItems().filter(function (i) { return ids.indexOf(i.id) < 0; })));
  })();

  doc.addEventListener('af-cart:render', function (e) { render(e.detail.items); });
  if (window.AFMiniCart) render(window.AFMiniCart.getItems());
  else doc.addEventListener('DOMContentLoaded', function () { if (window.AFMiniCart) render(window.AFMiniCart.getItems()); });
})();
