/* ==========================================================================
   American Frame – Product page: gallery (thumbs, arrows, swipe, click-to-zoom)
   and info tabs. Add to Cart / corner sample is handled by category.js.
   ========================================================================== */
(function () {
  'use strict';
  var doc = document;
  var $ = function (s, c) { return (c || doc).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };

  /* Gallery ---------------------------------------------------------------------- */
  var root = $('[data-gallery]');
  if (root) {
    var slides = $$('[data-gallery-slide]', root), thumbs = $$('[data-gallery-thumb]', root);
    var stage = $('.pdp-gallery__stage', root), count = $('[data-gallery-count]', root), current = 0;
    function go(i) {
      i = (i + slides.length) % slides.length;
      stage.classList.remove('is-zoomed');
      slides.forEach(function (s, k) { s.hidden = k !== i; s.classList.toggle('is-active', k === i); });
      thumbs.forEach(function (t, k) { t.classList.toggle('is-active', k === i); t.setAttribute('aria-selected', String(k === i)); });
      if (count) count.textContent = i + 1;
      current = i;
    }
    thumbs.forEach(function (t, k) {
      t.addEventListener('click', function () { go(k); });
      t.addEventListener('keydown', function (e) {
        var d = e.key === 'ArrowDown' || e.key === 'ArrowRight' ? 1 : e.key === 'ArrowUp' || e.key === 'ArrowLeft' ? -1 : 0;
        if (!d) return; e.preventDefault(); go(current + d); thumbs[current].focus();
      });
    });
    $('[data-gallery-prev]', root).addEventListener('click', function () { go(current - 1); });
    $('[data-gallery-next]', root).addEventListener('click', function () { go(current + 1); });

    // Click to zoom; the zoomed image follows the pointer
    stage.addEventListener('click', function (e) {
      if (e.target.closest('button')) return;
      stage.classList.toggle('is-zoomed');
      move(e);
    });
    function move(e) {
      if (!stage.classList.contains('is-zoomed')) return;
      var r = stage.getBoundingClientRect(), img = $('.pdp-gallery__slide.is-active img', stage);
      img.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%';
    }
    stage.addEventListener('pointermove', move);
    stage.addEventListener('pointerleave', function () { stage.classList.remove('is-zoomed'); });

    // Swipe on touch
    var x0 = null;
    stage.addEventListener('pointerdown', function (e) { if (e.pointerType !== 'mouse') x0 = e.clientX; });
    stage.addEventListener('pointerup', function (e) {
      if (x0 === null) return; var dx = e.clientX - x0; x0 = null;
      if (Math.abs(dx) > 40) go(current + (dx < 0 ? 1 : -1));
    });
  }

  /* Reviews: rating filter + sort (Yotpo does this server-side on the live widget) */
  var yl = $('[data-yl-list]');
  if (yl) {
    var items = $$('.yl-review', yl), filter = $('[data-yl-filter]'), sortSel = $('[data-yl-sort]');
    var empty = doc.createElement('li'); empty.className = 'yl-empty'; empty.textContent = 'No reviews match this rating yet.';
    function apply() {
      var f = filter.value, shown = 0;
      items.forEach(function (li) { var ok = !f || li.dataset.score === f; li.hidden = !ok; if (ok) shown++; });
      var key = sortSel.value;
      items.slice().sort(function (a, b) {
        if (key === 'rating') return b.dataset.score - a.dataset.score;
        if (key === 'helpful') return b.dataset.up - a.dataset.up;
        return b.dataset.date.localeCompare(a.dataset.date);
      }).forEach(function (li) { yl.appendChild(li); });
      if (!shown) yl.appendChild(empty); else if (empty.parentNode) empty.remove();
    }
    filter.addEventListener('change', apply); sortSel.addEventListener('change', apply);
  }

  /* Tabs -------------------------------------------------------------------------- */
  $$('[data-pdp-tabs]').forEach(function (wrap) {
    var tabs = $$('[role="tab"]', wrap);
    function select(tab, focus) {
      tabs.forEach(function (t) {
        var on = t === tab;
        t.setAttribute('aria-selected', String(on)); t.tabIndex = on ? 0 : -1;
        doc.getElementById(t.getAttribute('aria-controls')).hidden = !on;
      });
      if (focus) tab.focus();
    }
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { select(t); });
      t.addEventListener('keydown', function (e) {
        var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
        if (!d) return; e.preventDefault(); select(tabs[(i + d + tabs.length) % tabs.length], true);
      });
    });
  });

  /* Mobile sticky actions: visible only while the main buttons are out of view */
  var sticky = doc.querySelector('[data-pdp-sticky]'), actions = doc.querySelector('.pdp-buy__actions');
  if (sticky && actions && 'IntersectionObserver' in window) {
    var mq = window.matchMedia('(max-width: 1023px)');
    new IntersectionObserver(function (entries) {
      var e = entries[0], show = mq.matches && !e.isIntersecting;
      sticky.classList.toggle('is-visible', show); sticky.setAttribute('aria-hidden', String(!show));
      sticky.querySelectorAll('a, button').forEach(function (el) { el.tabIndex = show ? 0 : -1; });
    }).observe(actions);
    sticky.querySelector('[data-pdp-sticky-sample]').addEventListener('click', function () {
      var real = actions.querySelector('[data-add-to-cart]'); if (real) real.click();
    });
  }
})();
