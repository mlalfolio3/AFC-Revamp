/* ==========================================================================
   American Frame – Checkout (prototype of Magento's 2-step checkout).
   Reads the shared cart (window.AFMiniCart); Place Order hands off to the live store.
   ========================================================================== */
(function () {
  'use strict';
  var doc = document, root = doc.querySelector('[data-checkout]');
  if (!root) return;
  var $ = function (s, c) { return (c || root).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || root).querySelectorAll(s)); };
  var money = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' });
  var threshold = +root.dataset.threshold || 0;
  var subtotal = 0;

  /* Summary ------------------------------------------------------------------ */
  function renderItems(items) {
    var list = $('[data-co-items]'), qty = 0; subtotal = 0;
    list.replaceChildren();
    items.forEach(function (it) {
      qty += it.qty; subtotal += it.price * it.qty;
      var li = doc.createElement('li'); li.className = 'co-item';
      li.innerHTML = '<span class="co-item__media"><img alt="" width="72" height="72"></span><div class="co-item__body"><p class="co-item__name"></p><p class="co-item__meta"></p></div><span class="co-item__price"></span>';
      li.querySelector('img').src = it.image;
      li.querySelector('.co-item__name').textContent = it.name;
      li.querySelector('.co-item__meta').textContent = 'Qty: ' + it.qty;
      li.querySelector('.co-item__price').textContent = money.format(it.price * it.qty);
      var parts = (it.options || []).map(function (o) { return [o.label, o.value]; })
        .concat((it.components || []).map(function (c) { return [c.name, money.format(c.price)]; }));
      if (parts.length) {
        var d = doc.createElement('details'), s = doc.createElement('summary'), dl = doc.createElement('dl');
        d.className = 'co-item__details'; s.textContent = 'View Details';
        parts.forEach(function (p) { var dt = doc.createElement('dt'), dd = doc.createElement('dd'); dt.textContent = p[0]; dd.textContent = p[1]; dl.append(dt, dd); });
        d.append(s, dl); li.querySelector('.co-item__body').appendChild(d);
      }
      list.appendChild(li);
    });
    $('[data-co-count]').textContent = qty + (qty === 1 ? ' Item' : ' Items') + ' in Cart';
    $('[data-co-subtotal]').textContent = money.format(subtotal);
    var free = threshold && subtotal >= threshold;
    $('[data-co-free]').hidden = !free;
    $$('[data-co-needs-free]').forEach(function (l) { l.hidden = !free; var r = $('input', l); if (!free && r.checked) r.checked = false; });
    if (free && !$('input[name="method"]:checked')) $('input[name="method"][value="free"]').checked = true;
    totals();
  }
  function totals() {
    var m = $('input[name="method"]:checked');
    var ship = m ? +m.dataset.price : 0;
    $('[data-co-ship]').textContent = m ? (ship ? money.format(ship) : 'Free') : 'Not yet calculated';
    $('[data-co-sum-method]').textContent = m ? m.dataset.summary : '';
    $('[data-co-total]').textContent = money.format(subtotal + ship);
  }
  root.addEventListener('change', function (e) { if (e.target.name === 'method') { totals(); $('[data-co-error]').hidden = true; } });

  /* Addresses ------------------------------------------------------------------- */
  function syncAddresses() {
    $$('input[name="address"]').forEach(function (r) {
      var cta = r.parentNode.querySelector('.co-address__cta');
      cta.textContent = r.checked ? 'Shipping here' : 'Ship here';
    });
  }
  root.addEventListener('change', function (e) { if (e.target.name === 'address') syncAddresses(); });
  var newBtn = $('[data-co-new]'), modal = $('[data-co-modal]'), newForm = $('[data-co-new-form]');
  newBtn.addEventListener('click', function () {
    modal.showModal(); doc.documentElement.classList.add('has-modal');
    var first = $$('input, select', newForm).filter(function (i) { return !i.value; })[0]; if (first) first.focus();
  });
  function closeModal() { if (modal.open) modal.close(); }
  modal.addEventListener('close', function () { doc.documentElement.classList.remove('has-modal'); newBtn.focus(); });
  $$('[data-co-new-cancel]', modal).forEach(function (b) { b.addEventListener('click', closeModal); });
  modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });   // backdrop
  newForm.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!newForm.checkValidity()) { newForm.classList.add('was-validated'); newForm.reportValidity(); return; }
    var v = function (n) { return newForm.elements[n].value.trim(); };
    var street = [v('street1'), v('street2'), v('street3')].filter(Boolean).join(', ');
    var a = { id: 'new' + Date.now(), name: v('firstname') + ' ' + v('lastname'), company: v('company'),
      lines: [street, v('city') + ', ' + v('region') + ' ' + v('postcode'), v('country')], phone: v('telephone') };
    var card = $('.co-address').cloneNode(true), input = $('input', card);
    input.value = a.id; input.checked = true; input.setAttribute('data-co-address', JSON.stringify(a));
    $$('strong, span:not(.co-address__check):not(.co-address__cta)', card).forEach(function (n) { n.remove(); });
    var cta = $('.co-address__cta', card), add = function (tag, t, cls) { var n = doc.createElement(tag); n.textContent = t; if (cls) n.className = cls; card.insertBefore(n, cta); };
    add('strong', a.name);
    if (a.company) add('span', a.company);
    a.lines.forEach(function (t) { add('span', t); });
    add('span', a.phone, 'co-address__phone');
    newBtn.parentNode.insertBefore(card, newBtn);
    ['company', 'street1', 'street2', 'street3', 'city', 'region', 'postcode', 'telephone'].forEach(function (n) { newForm.elements[n].value = ''; });
    newForm.classList.remove('was-validated');
    syncAddresses(); closeModal();
  });

  /* Steps ------------------------------------------------------------------------- */
  function addrText(a, withPhone) {
    return [a.name].concat(a.company ? [a.company] : [], a.lines, withPhone ? [a.phone] : []).join('\n');
  }
  // Step 1 fills the line up to where step 2 begins; step 2 fills it completely.
  var current = 1;
  function fillBar() {
    var bar = $('[data-co-progress]'), nav = $('.co-steps'), next = $('[data-co-step-ind="2"]');
    bar.style.width = current === 1 ? (next.getBoundingClientRect().left - nav.getBoundingClientRect().left - 16) + 'px' : '100%';
  }
  window.addEventListener('resize', fillBar);
  function go(step) {
    $$('[data-co-step]').forEach(function (p) { p.hidden = p.dataset.coStep !== String(step); });
    $$('[data-co-only]').forEach(function (el) { el.hidden = el.dataset.coOnly !== String(step); });
    $$('[data-co-step-ind]').forEach(function (s) {
      var n = +s.dataset.coStepInd, btn = $('button', s);
      s.classList.toggle('is-current', n === step); s.classList.toggle('is-done', n < step);
      btn.disabled = n >= step; if (n === step) btn.setAttribute('aria-current', 'step'); else btn.removeAttribute('aria-current');
    });
    current = step; fillBar();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
  $('[data-co-next]').addEventListener('click', function () {
    var m = $('input[name="method"]:checked');
    if (!m) { var err = $('[data-co-error]'); err.hidden = false; err.scrollIntoView({ block: 'center', behavior: 'smooth' }); return; }
    var a = JSON.parse($('input[name="address"]:checked').getAttribute('data-co-address'));
    $('[data-co-verify-addr]').textContent = [a.name].concat(a.lines.slice(0, 2)).join('\n');
    $('[data-co-billing]').textContent = addrText(a, true);
    $('[data-co-shipto]').textContent = addrText(a, true);
    $('[data-co-shipmethod]').textContent = m.dataset.summary;
    go(2);
  });
  $$('[data-co-back]').forEach(function (b) { b.addEventListener('click', function () { go(1); }); });
  $$('[data-co-goto]').forEach(function (b) { b.addEventListener('click', function () { if (b.dataset.coGoto === '1') go(1); }); });
  var same = $('[data-co-same]');
  if (same) same.addEventListener('change', function () { $('[data-co-billing]').hidden = !same.checked; });

  /* Payment: card fields only for the card option */
  root.addEventListener('change', function (e) {
    if (e.target.name !== 'payment') return;
    var card = e.target.value === 'card';
    $('[data-co-card]').hidden = !card; $('[data-co-place-bottom]').hidden = card;
  });

  function start() { if (window.AFMiniCart) renderItems(window.AFMiniCart.getItems()); }
  doc.addEventListener('af-cart:render', function (e) { renderItems(e.detail.items); });
  if (doc.readyState === 'loading') doc.addEventListener('DOMContentLoaded', start); else start();
  syncAddresses();
  go(1);
  if (window.matchMedia('(max-width: 1023px)').matches) { var d = $('.co-items'); if (d) d.open = false; }
})();
