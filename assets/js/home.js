/* ==========================================================================
   American Frame – Homepage interactions & motion
   1. Hero slideshow       4. Scroll reveals (words, cards, image unveil)
   2. "Try it on" preview  5. Count-up numbers
   3. Category tilt        6. Parallax
   Everything degrades to a static, fully usable page without JS or with
   prefers-reduced-motion.
   ========================================================================== */
(function () {
  'use strict';

  var doc = document;
  var $ = function (sel, ctx) { return (ctx || doc).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); };
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ================================================================ 1. Hero slideshow
     The active dot's progress bar is a CSS animation; when it ends we advance.
     Autoplay pauses while the hero is hovered or focused, and when the tab is hidden.
     No autoplay at all with prefers-reduced-motion. */
  (function hero() {
    var root = $('[data-hero]');
    if (!root) return;
    var slides = $$('[data-hero-slide]', root);
    var dots = $$('[data-hero-goto]', root);
    var count = $('[data-hero-count]', root);
    var current = 0;
    var holds = 0;

    function setPaused() {
      root.classList.toggle('is-paused', reduceMotion || holds > 0 || doc.hidden);
    }

    function restart(el) { el.classList.remove('is-active'); void el.offsetWidth; el.classList.add('is-active'); }

    function go(index) {
      index = (index + slides.length) % slides.length;
      if (index === current) return;
      slides[current].classList.remove('is-active');
      slides[current].setAttribute('inert', '');
      dots[current].classList.remove('is-active');
      dots[current].removeAttribute('aria-current');

      current = index;
      var slide = slides[current];
      var img = $('img', slide);
      if (img && img.loading === 'lazy') img.loading = 'eager';
      slide.removeAttribute('inert');
      restart(slide);
      restart(dots[current]);
      dots[current].setAttribute('aria-current', 'true');
      root.setAttribute('data-layout', slide.getAttribute('data-layout') || 'light');
      if (count) count.textContent = (current < 9 ? '0' : '') + (current + 1);
    }

    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { go(i); });
      $('span', dot).addEventListener('animationend', function () { if (i === current) go(current + 1); });
    });
    var prev = $('[data-hero-prev]', root), next = $('[data-hero-next]', root);
    if (prev) prev.addEventListener('click', function () { go(current - 1); });
    if (next) next.addEventListener('click', function () { go(current + 1); });
    root.addEventListener('keydown', function (e) {
      if (!e.target.closest('.hero__controls')) return;
      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') { e.preventDefault(); go(current + (e.key === 'ArrowRight' ? 1 : -1)); }
    });

    // Subtle parallax: the photo drifts against the pointer.
    if (finePointer && !reduceMotion) {
      root.addEventListener('pointermove', function (e) {
        var r = root.getBoundingClientRect();
        var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        root.style.setProperty('--px', (-x * 18).toFixed(1) + 'px');
        root.style.setProperty('--py', (-y * 12).toFixed(1) + 'px');
      });
      root.addEventListener('pointerleave', function () { root.style.setProperty('--px', '0px'); root.style.setProperty('--py', '0px'); });
    }
    root.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { holds++; setPaused(); } });
    root.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') { holds = Math.max(0, holds - 1); setPaused(); } });
    root.addEventListener('focusin', function () { holds++; setPaused(); });
    root.addEventListener('focusout', function (e) { if (!root.contains(e.relatedTarget)) { holds = Math.max(0, holds - 1); setPaused(); } });
    doc.addEventListener('visibilitychange', setPaused);

    // Swipe
    var startX = null;
    root.addEventListener('pointerdown', function (e) { if (e.pointerType !== 'mouse') startX = e.clientX; });
    root.addEventListener('pointerup', function (e) {
      if (startX === null) return;
      var dx = e.clientX - startX; startX = null;
      if (Math.abs(dx) > 50) go(current + (dx < 0 ? 1 : -1));
    });

    setPaused();
  })();

  /* ================================================================ 2. "Try it on" frame preview */
  (function framelab() {
    var root = $('[data-framelab]');
    if (!root) return;
    var frame = $('[data-framelab-frame]', root);
    var art = $('[data-framelab-art]', root);
    var caption = $('[data-framelab-caption]', root);
    var frameName = $('[data-framelab-frame-name]', root);
    var shop = $('[data-framelab-shop]', root);

    function checked(name) { return $('input[name="' + name + '"]:checked', root); }

    function pulse() {
      frame.classList.remove('is-changing'); void frame.offsetWidth; frame.classList.add('is-changing');
    }

    function apply(changed) {
      var f = checked('fl-frame'), m = checked('fl-mat'), a = checked('fl-art');
      frame.style.setProperty('--frame-color', f.dataset.color);
      frame.style.setProperty('--tex', f.dataset.tex ? 'url("' + f.dataset.tex + '")' : 'none');
      frame.style.setProperty('--fw', f.dataset.width + 'px');
      frame.style.setProperty('--lip', f.dataset.lip || 'transparent');
      frame.style.setProperty('--mat', m.dataset.color);
      frame.classList.toggle('has-mat', m.value !== 'none');
      frame.classList.toggle('has-lip', !!f.dataset.lip);

      if (changed === 'fl-art' && art.getAttribute('src') !== a.dataset.image) {
        art.classList.add('is-swapping');
        var next = new Image();
        next.onload = function () {
          art.src = a.dataset.image; art.width = +a.dataset.w; art.height = +a.dataset.h;
          art.alt = a.dataset.label + ' in a preview frame';
          requestAnimationFrame(function () { art.classList.remove('is-swapping'); });
        };
        next.src = a.dataset.image;
      }

      frameName.textContent = f.dataset.short;
      shop.href = f.dataset.url;
      caption.textContent = f.dataset.name + ' · ' + (m.value === 'none' ? 'No mat' : m.dataset.label + ' mat');
      if (changed) pulse();
    }

    root.addEventListener('change', function (e) { if (e.target.name) apply(e.target.name); });
    apply();

    // Gentle 3D response to the pointer over the stage
    var stage = $('.framelab__stage', root);
    if (finePointer && !reduceMotion) {
      stage.addEventListener('pointermove', function (e) {
        var r = stage.getBoundingClientRect();
        var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        frame.style.setProperty('--rx', (-y * 6).toFixed(2) + 'deg');
        frame.style.setProperty('--ry', (x * 8).toFixed(2) + 'deg');
        frame.style.setProperty('--gx', (50 + x * 60).toFixed(1) + '%');
      });
      stage.addEventListener('pointerleave', function () {
        frame.style.setProperty('--rx', '0deg'); frame.style.setProperty('--ry', '0deg'); frame.style.setProperty('--gx', '50%');
      });
    }
  })();

  /* ================================================================ 2b. Services showcase
     Desktop: hovering or focusing a service selects it and wipes its image in.
     Touch / small screens: tapping toggles the item open (it carries its own image). */
  (function services() {
    var root = $('[data-services]');
    if (!root) return;
    var items = $$('[data-svc]', root);
    var slides = $$('[data-svc-slide]', root);
    var count = $('[data-svc-count]', root);
    var current = 0;

    function select(i, toggle) {
      if (i === current && toggle && !finePointer) {          // tap again to collapse on touch
        items[i].classList.toggle('is-active');
        $('.svc__head', items[i]).setAttribute('aria-expanded', String(items[i].classList.contains('is-active')));
        return;
      }
      if (i === current) return;
      items[current].classList.remove('is-active');
      $('.svc__head', items[current]).setAttribute('aria-expanded', 'false');
      slides.forEach(function (s) { s.classList.remove('is-leaving'); });
      slides[current].classList.remove('is-active');
      slides[current].classList.add('is-leaving');
      current = i;
      items[i].classList.add('is-active');
      $('.svc__head', items[i]).setAttribute('aria-expanded', 'true');
      slides[i].classList.add('is-active');
      count.textContent = (i < 9 ? '0' : '') + (i + 1);
    }

    /* Desktop: hold the list at its tallest open state so switching services never changes the section height */
    var list = $('.services__list', root);
    var wide = window.matchMedia('(min-width: 1024px)');
    function lockHeight() {
      list.style.minHeight = '';
      if (!wide.matches) return;
      var tallest = 0;
      items.forEach(function (item) {
        var inner = $('.svc__body-inner', item);
        tallest = Math.max(tallest, inner.scrollHeight - parseFloat(getComputedStyle(inner).paddingBottom));
      });
      var open = $('.svc__body-inner', items[current]);
      list.style.minHeight = (list.offsetHeight - open.offsetHeight + tallest + 24) + 'px';   /* 24 = open padding-bottom */
    }
    lockHeight();
    window.addEventListener('resize', lockHeight);
    window.addEventListener('load', lockHeight);

    items.forEach(function (item, i) {
      var head = $('.svc__head', item);
      head.addEventListener('click', function () { select(i, true); });
      head.addEventListener('focus', function () { if (finePointer) select(i); });
      item.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') select(i); });
    });
  })();

  /* ================================================================ 2d. Add to Cart (QuickShip kits)
     Prototype: adds the real kit to the mini cart and opens it. In Magento this posts to
     checkout/cart/add (product id is in data-product) and refreshes the 'cart' section. */
  $$('[data-add-to-cart]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var product; try { product = JSON.parse(btn.getAttribute('data-product')); } catch (e) { return; }
      var cart = window.AFMiniCart;
      if (!cart) { window.location.href = product.url; return; }
      var items = cart.getItems(), found = false;
      items.forEach(function (i) { if (i.id === String(product.id)) { i.qty += 1; found = true; } });
      if (!found) { product.qty = 1; items.push(product); }
      cart.setItems(items);
      var label = btn.querySelector('span') || btn;
      btn.classList.add('is-added'); label.textContent = 'Added';
      setTimeout(function () { btn.classList.remove('is-added'); label.textContent = 'Add to Cart'; }, 1800);
      cart.open();
    });
  });

  /* ================================================================ 2e. Video: play only while on screen; stay paused for reduced motion */
  $$('[data-inview-video]').forEach(function (v) {
    if (reduceMotion) { v.removeAttribute('autoplay'); v.pause(); return; }
    if (!('IntersectionObserver' in window)) return;
    new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { var p = v.play(); if (p && p.catch) p.catch(function () {}); } else { v.pause(); } });
    }, { threshold: 0.25 }).observe(v);
  });

  /* ================================================================ 3. Category card tilt */
  if (finePointer && !reduceMotion) {
    $$('[data-tilt]').forEach(function (card) {
      var media = $('.style-item__media', card);
      card.addEventListener('pointermove', function (e) {
        var r = media.getBoundingClientRect();
        var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        media.style.setProperty('--rx', (-y * 7).toFixed(2) + 'deg');
        media.style.setProperty('--ry', (x * 9).toFixed(2) + 'deg');
      });
      card.addEventListener('pointerleave', function () {
        media.style.setProperty('--rx', '0deg'); media.style.setProperty('--ry', '0deg');
      });
    });
  }

  if (reduceMotion || !('IntersectionObserver' in window)) return;

  /* ================================================================ 4. Scroll reveals */
  // Split headings into words so they can rise in one after another.
  $$('[data-split]').forEach(function (el) {
    var words = el.textContent.trim().split(/\s+/);
    el.setAttribute('aria-label', el.textContent.trim());
    el.innerHTML = words.map(function (w, i) {
      return '<span class="split-word" aria-hidden="true"><span style="--i:' + i + '">' + w.replace(/&/g, '&amp;').replace(/</g, '&lt;') + '</span></span>';
    }).join(' ');
    el.classList.add('is-split');
  });

  var revealTargets = $$('[data-split], .svc, .framelab__stage, .framelab__panel > *, .designstudio__copy > *, .promo__panel > *, .makeit__copy > *, .steps li, .values__item, .mini-product, .pcard, .story__copy > *, .jcard, .review-card, .rail__track > li');
  revealTargets.forEach(function (el) {
    if (el.hasAttribute('data-split')) return;
    var idx = el.parentElement ? Array.prototype.indexOf.call(el.parentElement.children, el) : 0;
    el.style.setProperty('--d', Math.min(idx, 7) * 80 + 'ms');
    el.setAttribute('data-reveal', '');
  });
  // Image "unveil" – the picture slides out from behind a curtain.
  var unveilTargets = $$('.campaign__media, .story__media, .promo--custom .promo__media');
  unveilTargets.forEach(function (el) { el.setAttribute('data-unveil', ''); });

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      var el = entry.target;
      (el._unveil || [el]).forEach(function (t) { t.classList.add('is-visible'); });
      io.unobserve(el);
    });
  }, { rootMargin: '0px 0px -10% 0px', threshold: 0.12 });
  revealTargets.forEach(function (el) { io.observe(el); });
  // A fully clipped element never reports as intersecting, so watch its (unclipped) parent instead.
  unveilTargets.forEach(function (el) {
    var parent = el.parentElement;
    if (!parent._unveil) { parent._unveil = []; io.observe(parent); }
    parent._unveil.push(el);
  });

  /* ================================================================ 5. Count-up numbers */
  var fmt = new Intl.NumberFormat('en-US');
  var countIO = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      countIO.unobserve(entry.target);
      var el = entry.target;
      var to = +el.dataset.count, from = +(el.dataset.countFrom || 0);
      var suffix = el.textContent.replace(/[\d,.\s]/g, '');   // keeps "+" in "50+"
      var start = null, dur = 1600;
      (function tick(ts) {
        if (start === null) start = ts;
        var p = Math.min(1, (ts - start) / dur);
        var eased = 1 - Math.pow(1 - p, 4);
        var val = Math.round(from + (to - from) * eased);
        el.textContent = (to >= 10000 ? fmt.format(val) : String(val)) + suffix;
        if (p < 1) requestAnimationFrame(tick);
      })(performance.now());
    });
  }, { threshold: 0.6 });
  $$('[data-count]').forEach(function (el) { countIO.observe(el); });

  /* ================================================================ 6. Parallax */
  var parallax = $$('[data-parallax]');
  if (parallax.length) {
    var pending = false;
    var update = function () {
      pending = false;
      var vh = window.innerHeight;
      parallax.forEach(function (el) {
        var r = el.parentElement.getBoundingClientRect();
        if (r.bottom < 0 || r.top > vh) return;
        var offset = (r.top + r.height / 2 - vh / 2) * -(+el.dataset.parallax || 0.1);
        el.style.transform = 'translate3d(0,' + offset.toFixed(1) + 'px,0) scale(1.18)';
      });
    };
    window.addEventListener('scroll', function () { if (!pending) { pending = true; requestAnimationFrame(update); } }, { passive: true });
    update();
  }
})();
