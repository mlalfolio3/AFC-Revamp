/* ==========================================================================
   American Frame – Phase 1 interactions (no dependencies)
   Header: sticky state, mega menu, search panel, mobile drawer
   Footer: responsive accordions, newsletter (HubSpot), cookie settings
   Home:   tabs, product rails, reveal-on-scroll
   ========================================================================== */
(function () {
  'use strict';

  var doc = document;
  var root = doc.documentElement;
  var desktopNav = window.matchMedia('(min-width: 1024px)');
  var footerDesktop = window.matchMedia('(min-width: 768px)');
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  root.classList.add('js');

  var $ = function (sel, ctx) { return (ctx || doc).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); };

  /* ---------------------------------------------------------------- Sticky header */
  var header = $('[data-header]');
  var announcement = $('.announcement');

  var progress = $('[data-scroll-progress]');
  var lastY = window.scrollY;
  var ticking = false;

  // Something in the header is open, so it must stay visible.
  function headerBusy() {
    return !!(doc.querySelector('.primary-nav__item.is-open') || (searchPanel && !searchPanel.hidden) || doc.body.classList.contains('no-scroll'));
  }

  function updateStuck() {
    ticking = false;
    if (!header) return;
    var y = window.scrollY;
    var offset = announcement ? announcement.offsetHeight : 0;
    header.classList.toggle('is-stuck', y > offset + 4);

    // Hide while scrolling down, reveal on the way back up.
    var delta = y - lastY;
    if (Math.abs(delta) > 6) {
      header.classList.toggle('is-hidden', delta > 0 && y > 520 && !headerBusy());
      lastY = y;
    }

    if (progress) {
      var max = doc.documentElement.scrollHeight - window.innerHeight;
      progress.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, y / max) : 0) + ')';
    }
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(updateStuck); }
  }, { passive: true });

  /* ---------------------------------------------------------------- Mega menu */
  var megaItems = $$('[data-mega]');
  var openTimer, closeTimer;

  function setMega(item, open) {
    var toggle = $('.primary-nav__toggle', item);
    item.classList.toggle('is-open', open);
    if (toggle) toggle.setAttribute('aria-expanded', String(open));
  }
  function closeAllMegas(except) {
    megaItems.forEach(function (item) { if (item !== except) setMega(item, false); });
  }

  megaItems.forEach(function (item) {
    var toggle = $('.primary-nav__toggle', item);

    // Hover intent for mouse users
    item.addEventListener('pointerenter', function (e) {
      if (e.pointerType !== 'mouse') return;
      clearTimeout(closeTimer);
      openTimer = setTimeout(function () { closeSearch(); closeAllMegas(item); setMega(item, true); }, 90);
    });
    item.addEventListener('pointerleave', function (e) {
      if (e.pointerType !== 'mouse') return;
      clearTimeout(openTimer);
      closeTimer = setTimeout(function () { setMega(item, false); }, 160);
    });

    // Click / keyboard toggle
    toggle.addEventListener('click', function (e) {
      var willOpen = !item.classList.contains('is-open');
      closeSearch();
      closeAllMegas(item);
      setMega(item, willOpen);
      if (willOpen) {
        var first = $('.mega a', item);
        if (first && e.detail === 0) first.focus({ preventScroll: true }); // keyboard activation
      }
    });

    // Close when focus leaves the item
    item.addEventListener('focusout', function (e) {
      if (!item.contains(e.relatedTarget)) setMega(item, false);
    });

    item.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && item.classList.contains('is-open')) {
        setMega(item, false);
        toggle.focus();
      }
    });
  });

  doc.addEventListener('click', function (e) {
    if (!e.target.closest('[data-mega]')) closeAllMegas();
  });

  /* ---------------------------------------------------------------- Account dropdown
     Hover opens on desktop; click/tap toggles (first tap opens, link still works from the dropdown). */
  (function () {
    var menu = $('[data-account-menu]');
    if (!menu) return;
    var toggle = $('[data-account-toggle]', menu);
    var timer;
    function set(open) { menu.classList.toggle('is-open', open); toggle.setAttribute('aria-expanded', String(open)); }
    menu.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { clearTimeout(timer); set(true); } });
    menu.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') { timer = setTimeout(function () { set(false); }, 180); } });
    toggle.addEventListener('click', function (e) {
      if (window.innerWidth < 480) return;           // small phones: go straight to the account page
      if (!menu.classList.contains('is-open')) { e.preventDefault(); set(true); }
    });
    menu.addEventListener('focusin', function () { set(true); });
    menu.addEventListener('focusout', function (e) { if (!menu.contains(e.relatedTarget)) set(false); });
    menu.addEventListener('keydown', function (e) { if (e.key === 'Escape') { set(false); toggle.focus(); } });
    doc.addEventListener('click', function (e) { if (!menu.contains(e.target)) set(false); });
  })();

  /* ---------------------------------------------------------------- Search panel */
  var searchPanel = $('#header-search');
  var searchToggle = $('[data-search-toggle]');
  var searchInput = $('#header-search-input');

  function openSearch() {
    if (!searchPanel) return;
    closeAllMegas();
    searchPanel.hidden = false;
    searchToggle.setAttribute('aria-expanded', 'true');
    setTimeout(function () { searchInput && searchInput.focus(); }, 30);
  }
  function closeSearch(returnFocus) {
    if (!searchPanel || searchPanel.hidden) return;
    searchPanel.hidden = true;
    searchToggle.setAttribute('aria-expanded', 'false');
    if (returnFocus) searchToggle.focus();
  }

  if (searchToggle) {
    searchToggle.addEventListener('click', function () {
      searchPanel.hidden ? openSearch() : closeSearch();
    });
    var searchClose = $('[data-search-close]');
    if (searchClose) searchClose.addEventListener('click', function () { closeSearch(true); });
    searchPanel.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeSearch(true); });
    doc.addEventListener('click', function (e) {
      if (!searchPanel.hidden && !searchPanel.contains(e.target) && !searchToggle.contains(e.target)) closeSearch();
    });
  }

  /* ------------------------------------------------- Search-as-you-type (Live Search) */
  (function () {
    var form = $('[data-live-search]');
    var box = $('[data-search-suggest]');
    if (!form || !box || !searchInput) return;
    var cfg = {};
    try { cfg = JSON.parse(form.getAttribute('data-live-search')) || {}; } catch (err) { /* keep defaults */ }
    var minLen = +cfg.min_length || 3;
    var list = $('[data-search-results]', box);
    var empty = $('[data-search-empty]', box);
    var allLink = $('[data-search-all]', box);
    var popular = $('[data-search-popular]');
    var fallback = null;
    var fbNode = $('[data-search-fallback]');
    try { fallback = fbNode ? JSON.parse(fbNode.textContent) : null; } catch (err) { fallback = null; }
    var liveOk = !!cfg.endpoint;
    var timer, seq = 0, active = -1;

    var QUERY = 'query($phrase:String!,$size:Int){productSearch(phrase:$phrase,page_size:$size){total_count items{' +
      'product{name canonical_url small_image{url}} productView{name url urlKey images(roles:["small_image","thumbnail","image"]){url}}}}}';

    function absUrl(u) { return !u ? '' : (u.indexOf('//') === 0 ? 'https:' + u : u); }
    function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

    function fetchLive(q) {
      return fetch(cfg.endpoint, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-Api-Key': 'search_gql',
          'Magento-Environment-Id': cfg.environment_id,
          'Magento-Website-Code': cfg.website_code,
          'Magento-Store-Code': cfg.store_code,
          'Magento-Store-View-Code': cfg.store_view,
          'Magento-Customer-Group': cfg.customer_group
        },
        body: JSON.stringify({ query: QUERY, variables: { phrase: q, size: +cfg.page_size || 8 } })
      }).then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
        .then(function (json) {
          var items = (json && json.data && json.data.productSearch && json.data.productSearch.items) || [];
          if (!json.data) throw new Error('no data');
          return items.map(function (it) {
            var p = it.product || {}, v = it.productView || {};
            var img = (p.small_image && p.small_image.url) || (v.images && v.images[0] && v.images[0].url) || '';
            var url = p.canonical_url || v.url || (v.urlKey ? (window.location.origin + '/' + v.urlKey) : '');
            return { name: p.name || v.name || '', url: absUrl(url), image: absUrl(img) };
          }).filter(function (x) { return x.name && x.url; });
        });
    }
    function searchFallback(q) {
      var words = q.toLowerCase().split(/\s+/).filter(Boolean);
      return Promise.resolve((fallback || []).filter(function (p) {
        var n = p.name.toLowerCase();
        return words.every(function (w) { return n.indexOf(w) > -1; });
      }).slice(0, +cfg.page_size || 8));
    }

    function render(q, items) {
      active = -1;
      var re = new RegExp('(' + q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&').split(/\s+/).filter(Boolean).join('|') + ')', 'ig');
      list.innerHTML = items.map(function (p, i) {
        return '<li class="search-suggest__item" role="option" id="ss-' + i + '"><a href="' + esc(p.url) + '">' +
          (p.image ? '<img src="' + esc(p.image) + '" alt="" width="64" height="64" loading="lazy">' : '<span></span>') +
          '<span>' + esc(p.name).replace(re, '<mark>$1</mark>') + '</span></a></li>';
      }).join('');
      empty.hidden = items.length > 0;
      empty.textContent = items.length ? '' : 'No products match “' + q + '”. Press Enter to search the whole store.';
      allLink.href = form.action + '?q=' + encodeURIComponent(q);
      setOpen(true);
    }
    function setOpen(open) {
      box.hidden = !open;
      if (popular) popular.hidden = open;
      searchInput.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (!open) searchInput.removeAttribute('aria-activedescendant');
    }

    function run() {
      var q = searchInput.value.trim();
      if (q.length < minLen) { setOpen(false); return; }
      var my = ++seq;
      box.classList.add('is-loading');
      var p = liveOk ? fetchLive(q).catch(function () { liveOk = false; return searchFallback(q); }) : searchFallback(q);
      p.then(function (items) { if (my === seq) render(q, items); })
        .finally(function () { if (my === seq) box.classList.remove('is-loading'); });
    }
    searchInput.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(run, 200); });

    // Arrow keys move through the suggestions; Enter opens the highlighted one.
    searchInput.addEventListener('keydown', function (e) {
      var links = $$('a', list);
      if (box.hidden || !links.length || (e.key !== 'ArrowDown' && e.key !== 'ArrowUp' && e.key !== 'Enter')) return;
      if (e.key === 'Enter') { if (active > -1) { e.preventDefault(); links[active].click(); } return; }
      e.preventDefault();
      active = (active + (e.key === 'ArrowDown' ? 1 : -1) + links.length) % links.length;
      links.forEach(function (a, i) { a.classList.toggle('is-active', i === active); });
      searchInput.setAttribute('aria-activedescendant', 'ss-' + active);
    });
  })();

  updateStuck();

  /* ---------------------------------------------------------------- Drawers (mobile menu, mini cart)
     Any [data-drawer-open][aria-controls="<id>"] opens the matching [data-drawer]. */
  var activeDrawer = null;
  var lastFocus = null;

  function focusables(ctx) {
    return $$('a[href], button:not([disabled]), input:not([disabled]), summary, [tabindex]:not([tabindex="-1"])', ctx)
      .filter(function (el) { return el.offsetParent !== null; });
  }
  function openersFor(drawer) {
    return $$('[data-drawer-open][aria-controls="' + drawer.id + '"]');
  }

  function openDrawer(drawer) {
    if (!drawer || drawer === activeDrawer) return;
    if (activeDrawer) closeDrawer(activeDrawer, true);
    lastFocus = doc.activeElement;
    activeDrawer = drawer;
    closeSearch();
    closeAllMegas();
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    openersFor(drawer).forEach(function (b) { b.setAttribute('aria-expanded', 'true'); });
    doc.body.classList.add('no-scroll');
    drawer.dispatchEvent(new CustomEvent('drawer:open'));
    setTimeout(function () { var f = focusables($('.drawer__panel', drawer))[0]; f && f.focus(); }, 60);
  }
  function closeDrawer(drawer, keepFocus) {
    drawer = drawer || activeDrawer;
    if (!drawer || !drawer.classList.contains('is-open')) return;
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    openersFor(drawer).forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
    doc.body.classList.remove('no-scroll');
    activeDrawer = null;
    if (!keepFocus && lastFocus) lastFocus.focus();
  }

  $$('[data-drawer]').forEach(function (drawer) {
    $$('[data-drawer-close]', drawer).forEach(function (el) { el.addEventListener('click', function () { closeDrawer(drawer); }); });
    drawer.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') return closeDrawer(drawer);
      if (e.key !== 'Tab') return;
      var items = focusables($('.drawer__panel', drawer));
      var first = items[0], last = items[items.length - 1];
      if (e.shiftKey && doc.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && doc.activeElement === last) { e.preventDefault(); first.focus(); }
    });
  });

  // Openers. Links (e.g. the cart icon) keep their href as a no-JS fallback.
  $$('[data-drawer-open]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      var drawer = doc.getElementById(btn.getAttribute('aria-controls'));
      if (!drawer) return;
      e.preventDefault();
      openDrawer(drawer);
    });
  });

  // The mobile menu has no purpose on desktop.
  desktopNav.addEventListener('change', function (mq) {
    var nav = doc.getElementById('mobile-nav');
    if (mq.matches && nav) closeDrawer(nav);
  });

  window.AFDrawer = {
    open: function (id) { openDrawer(doc.getElementById(id)); },
    close: function (id) { closeDrawer(id ? doc.getElementById(id) : null); }
  };

  /* ---------------------------------------------------------------- Cart count hook
     On Magento this is fed by customer-data ('cart'.summary_count). */
  window.AFHeader = {
    setCartCount: function (count) {
      count = Math.max(0, parseInt(count, 10) || 0);
      $$('[data-cart-count]').forEach(function (el) {
        el.textContent = count > 99 ? '99+' : String(count);
        el.toggleAttribute('data-empty', count === 0);
      });
      $$('[data-cart-count-label]').forEach(function (el) { el.textContent = String(count); });
    }
  };
  window.AFHeader.setCartCount(($('[data-cart-count]') || {}).textContent || 0);

  /* ---------------------------------------------------------------- Footer accordions */
  var footerCols = $$('[data-footer-col]');
  function syncFooter() {
    footerCols.forEach(function (col) { col.open = footerDesktop.matches; });
  }
  footerCols.forEach(function (col) {
    $('summary', col).addEventListener('click', function (e) {
      if (footerDesktop.matches) e.preventDefault(); // always expanded on desktop
    });
  });
  footerDesktop.addEventListener('change', syncFooter);
  syncFooter();

  /* ---------------------------------------------------------------- Newsletter (HubSpot Forms API) */
  $$('[data-newsletter]').forEach(function (form) {
    var status = $('[data-newsletter-status]', form);
    var input = $('input[type="email"]', form);
    var button = $('button[type="submit"]', form);

    function say(msg, type) {
      status.textContent = msg;
      status.classList.toggle('is-success', type === 'success');
      status.classList.toggle('is-error', type === 'error');
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var email = input.value.trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
        input.setAttribute('aria-invalid', 'true');
        input.focus();
        return say('Please enter a valid email address.', 'error');
      }
      input.removeAttribute('aria-invalid');
      button.disabled = true;
      say('Subscribing…');

      var url = 'https://api.hsforms.com/submissions/v3/integration/submit/' +
        encodeURIComponent(form.dataset.portal) + '/' + encodeURIComponent(form.dataset.form);

      fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          fields: [{ name: 'email', value: email }],
          context: { pageUri: window.location.href, pageName: doc.title }
        })
      }).then(function (res) {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        form.reset();
        say('Thank you for subscribing! Watch your inbox for news and offers.', 'success');
      }).catch(function () {
        say('Sorry, we couldn’t subscribe you right now. Please try again shortly.', 'error');
      }).then(function () { button.disabled = false; });
    });
  });

  /* ---------------------------------------------------------------- Cookie settings */
  $$('[data-cookie-settings]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (window.OneTrust && typeof window.OneTrust.ToggleInfoDisplay === 'function') {
        window.OneTrust.ToggleInfoDisplay();
      } else {
        window.location.href = 'https://www.americanframe.com/privacy-policy';
      }
    });
  });

  /* ---------------------------------------------------------------- Tabs */
  $$('[data-tabs]').forEach(function (wrap) {
    var tabs = $$('[role="tab"]', wrap);
    function select(tab, focus) {
      tabs.forEach(function (t) {
        var on = t === tab;
        t.setAttribute('aria-selected', String(on));
        t.tabIndex = on ? 0 : -1;
        doc.getElementById(t.getAttribute('aria-controls')).hidden = !on;
      });
      if (focus) tab.focus();
      updateAllRails();
    }
    tabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () { select(tab); });
      tab.addEventListener('keydown', function (e) {
        var dir = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
        if (!dir) return;
        e.preventDefault();
        select(tabs[(i + dir + tabs.length) % tabs.length], true);
      });
    });
  });

  /* ---------------------------------------------------------------- Product rails */
  var rails = $$('[data-rail]');
  function updateRail(rail) {
    var track = $('[data-rail-track]', rail);
    var prev = $('[data-rail-prev]', rail), next = $('[data-rail-next]', rail);
    if (!track || !prev) return;
    var max = track.scrollWidth - track.clientWidth - 2;
    prev.disabled = track.scrollLeft <= 2;
    next.disabled = track.scrollLeft >= max;
  }
  function updateAllRails() { rails.forEach(updateRail); }

  rails.forEach(function (rail) {
    var track = $('[data-rail-track]', rail);
    function step(dir) {
      track.scrollBy({ left: dir * track.clientWidth * 0.9, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
    }
    $('[data-rail-prev]', rail).addEventListener('click', function () { step(-1); });
    $('[data-rail-next]', rail).addEventListener('click', function () { step(1); });
    track.addEventListener('scroll', function () { updateRail(rail); }, { passive: true });
  });
  window.addEventListener('resize', updateAllRails);
  updateAllRails();


  /* Back to top ---------------------------------------------------------------- */
  (function () {
    var btn = document.querySelector('[data-to-top]');
    if (!btn) return;
    var ticking = false;
    var sync = function () {
      var max = document.documentElement.scrollHeight - window.innerHeight;
      var pct = max > 0 ? Math.min(100, window.scrollY / max * 100) : 0;
      btn.classList.toggle('is-visible', window.scrollY > window.innerHeight * 0.8);
      btn.style.setProperty('--p', (pct / 100).toFixed(3));
      ticking = false;
    };
    window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(sync); } }, { passive: true });
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
      setTimeout(function () { var logo = document.querySelector('.site-header__logo'); if (logo) logo.focus({ preventScroll: true }); }, reduce ? 0 : 500);
    });
    sync();
  })();
})();
