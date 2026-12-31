/* ==========================================================================
   Chaitanya Coachways Inc. — Interactions
   Vanilla JS, no dependencies. Safe to drop into a WordPress child theme
   (wp_enqueue_script) or Elementor > Custom Code. Every module is guarded,
   so pages that do not contain a given component simply skip it.
   ========================================================================== */
(function () {
  'use strict';

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var on = function (el, ev, fn, opt) { if (el) el.addEventListener(ev, fn, opt || false); };
  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

  /* ---------------------------------------------------------------
     1. Scroll reveal  — data-anim="fade-up|fade-left|reveal|zoom-in"
        optional: data-delay="150" (ms)  ·  data-stagger on a parent
  --------------------------------------------------------------- */
  function initReveal() {
    var items = $$('[data-anim]');
    if (!items.length) return;

    if (reduced || !('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('is-in'); });
      return;
    }

    // auto-stagger children of [data-stagger]
    $$('[data-stagger]').forEach(function (group) {
      var step = parseInt(group.getAttribute('data-stagger'), 10) || 110;
      $$('[data-anim]', group).forEach(function (child, i) {
        if (!child.hasAttribute('data-delay')) child.style.setProperty('--d', (i * step) + 'ms');
      });
    });

    items.forEach(function (el) {
      var d = el.getAttribute('data-delay');
      if (d) el.style.setProperty('--d', d + 'ms');
    });

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-in');
        io.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

    items.forEach(function (el) { io.observe(el); });
  }

  /* ---------------------------------------------------------------
     2. Header — sticky state + hide on scroll down / show on scroll up
  --------------------------------------------------------------- */
  function initHeader() {
    var header = $('.cc-header');
    if (!header) return;
    var last = window.pageYOffset;
    var ticking = false;

    function update() {
      var y = window.pageYOffset;
      header.classList.toggle('is-stuck', y > 24);
      if (!document.body.classList.contains('nav-open')) {
        var goingDown = y > last && y > 260;
        header.classList.toggle('is-hidden', goingDown);
      }
      last = y;
      ticking = false;
    }
    on(window, 'scroll', function () {
      if (!ticking) { window.requestAnimationFrame(update); ticking = true; }
    }, { passive: true });
    update();
  }

  /* ---------------------------------------------------------------
     3. Mobile drawer
  --------------------------------------------------------------- */
  function initDrawer() {
    var burger = $('.cc-burger');
    var drawer = $('.cc-drawer');
    if (!burger || !drawer) return;

    $$('.cc-drawer__nav a').forEach(function (a, i) { a.style.setProperty('--i', i); });

    function setOpen(open) {
      document.body.classList.toggle('nav-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
      if (open) $('.cc-header').classList.remove('is-hidden');
    }
    on(burger, 'click', function () {
      setOpen(!document.body.classList.contains('nav-open'));
    });
    $$('.cc-drawer a').forEach(function (a) { on(a, 'click', function () { setOpen(false); }); });
    on(document, 'keydown', function (e) {
      if (e.key === 'Escape' && document.body.classList.contains('nav-open')) setOpen(false);
    });
    on(window, 'resize', function () {
      if (window.innerWidth > 1024 && document.body.classList.contains('nav-open')) setOpen(false);
    });
  }

  /* ---------------------------------------------------------------
     4. Count-up stats — <span data-count="10800" data-suffix="+">
  --------------------------------------------------------------- */
  function initCounters() {
    var nums = $$('[data-count]');
    if (!nums.length) return;

    function run(el) {
      var target = parseFloat(el.getAttribute('data-count'));
      var dec = parseInt(el.getAttribute('data-decimals'), 10) || 0;
      var prefix = el.getAttribute('data-prefix') || '';
      var suffix = el.getAttribute('data-suffix') || '';
      var dur = parseInt(el.getAttribute('data-duration'), 10) || 1700;
      var start = null;

      function fmt(v) {
        var s = dec ? v.toFixed(dec) : Math.round(v).toLocaleString('en-CA');
        return prefix + s + suffix;
      }
      function frame(ts) {
        if (start === null) start = ts;
        var p = Math.min((ts - start) / dur, 1);
        var eased = 1 - Math.pow(1 - p, 3);          // easeOutCubic
        el.textContent = fmt(target * eased);
        if (p < 1) window.requestAnimationFrame(frame);
        else el.textContent = fmt(target);
      }
      window.requestAnimationFrame(frame);
    }

    if (reduced || !('IntersectionObserver' in window)) {
      nums.forEach(function (el) {
        var dec = parseInt(el.getAttribute('data-decimals'), 10) || 0;
        var v = parseFloat(el.getAttribute('data-count'));
        el.textContent = (el.getAttribute('data-prefix') || '') +
          (dec ? v.toFixed(dec) : v.toLocaleString('en-CA')) +
          (el.getAttribute('data-suffix') || '');
      });
      return;
    }

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        run(entry.target);
        io.unobserve(entry.target);
      });
    }, { threshold: 0.5 });
    nums.forEach(function (el) { io.observe(el); });
  }

  /* ---------------------------------------------------------------
     5. Hero parallax (transform only, rAF-throttled)
  --------------------------------------------------------------- */
  function initParallax() {
    var layers = $$('[data-parallax]');
    if (!layers.length || reduced) return;
    var ticking = false;

    function update() {
      var y = window.pageYOffset;
      layers.forEach(function (el) {
        var speed = parseFloat(el.getAttribute('data-parallax')) || 0.15;
        var zoom = parseFloat(el.getAttribute('data-parallax-zoom')) || 1.08;
        var rect = el.getBoundingClientRect();
        if (rect.bottom < -200 || rect.top > window.innerHeight + 200) return;
        el.style.transform = 'scale(' + zoom + ') translate3d(0,' + (y * speed) + 'px,0)';
      });
      ticking = false;
    }
    on(window, 'scroll', function () {
      if (!ticking) { window.requestAnimationFrame(update); ticking = true; }
    }, { passive: true });
    update();
  }

  /* ---------------------------------------------------------------
     6. Marquee — duplicate track so the loop is seamless
  --------------------------------------------------------------- */
  function initMarquee() {
    $$('.cc-marquee__track').forEach(function (track) {
      if (track.getAttribute('data-cloned') === '1') return;
      track.innerHTML += track.innerHTML;
      track.setAttribute('data-cloned', '1');
    });
  }

  /* ---------------------------------------------------------------
     7. Accordion (FAQ)
  --------------------------------------------------------------- */
  function initAccordion() {
    $$('.cc-acc').forEach(function (acc) {
      var single = acc.getAttribute('data-single') !== 'false';
      $$('.cc-acc__btn', acc).forEach(function (btn) {
        on(btn, 'click', function () {
          var item = btn.closest('.cc-acc__item');
          var isOpen = item.classList.contains('is-open');
          if (single) {
            $$('.cc-acc__item', acc).forEach(function (i) {
              i.classList.remove('is-open');
              var b = $('.cc-acc__btn', i);
              if (b) b.setAttribute('aria-expanded', 'false');
            });
          }
          item.classList.toggle('is-open', !isOpen);
          btn.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
        });
      });
    });
  }

  /* ---------------------------------------------------------------
     8. Gallery filter + lightbox
  --------------------------------------------------------------- */
  function initGallery() {
    // filters
    $$('.cc-filters').forEach(function (bar) {
      var targetSel = bar.getAttribute('data-target') || '.cc-gallery-grid';
      var grid = $(targetSel);
      if (!grid) return;
      $$('.cc-filter', bar).forEach(function (btn) {
        on(btn, 'click', function () {
          var cat = btn.getAttribute('data-filter');
          $$('.cc-filter', bar).forEach(function (b) { b.classList.remove('is-active'); });
          btn.classList.add('is-active');
          $$('.cc-gallery__item', grid).forEach(function (item) {
            var show = cat === 'all' || item.getAttribute('data-cat') === cat;
            item.classList.toggle('is-hidden', !show);
            if (show) {
              item.classList.remove('is-in');
              // re-trigger the entrance transition
              void item.offsetWidth;
              item.classList.add('is-in');
            }
          });
        });
      });
    });

    // lightbox
    var triggers = $$('[data-lightbox]');
    if (!triggers.length) return;

    var box = document.createElement('div');
    box.className = 'cc-lightbox';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.setAttribute('aria-label', 'Image viewer');
    box.innerHTML =
      '<button class="cc-lightbox__close" type="button" aria-label="Close">' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg></button>' +
      '<button class="cc-lightbox__nav cc-lightbox__nav--prev" type="button" aria-label="Previous image">' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg></button>' +
      '<button class="cc-lightbox__nav cc-lightbox__nav--next" type="button" aria-label="Next image">' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg></button>' +
      '<img alt=""><p class="cc-lightbox__cap"></p>';
    document.body.appendChild(box);

    var img = $('img', box);
    var cap = $('.cc-lightbox__cap', box);
    var index = 0;
    var lastFocus = null;

    function visible() {
      return triggers.filter(function (t) { return !t.classList.contains('is-hidden'); });
    }
    function show(i) {
      var list = visible();
      if (!list.length) return;
      index = (i + list.length) % list.length;
      var el = list[index];
      // Relative data-lightbox paths (left over from the static build) would
      // resolve against the page URL under WordPress; use the thumbnail's
      // absolute src instead unless the attribute is already absolute.
      var attr = el.getAttribute('data-lightbox') || '';
      var thumb = ($('img', el) || {}).src;
      var src = /^(https?:)?\/\//.test(attr) || attr.charAt(0) === '/' ? attr : (thumb || attr);
      img.src = src;
      img.alt = el.getAttribute('data-caption') || '';
      cap.textContent = el.getAttribute('data-caption') || '';
      cap.style.display = cap.textContent ? '' : 'none';
    }
    function open(i) {
      lastFocus = document.activeElement;
      show(i);
      box.classList.add('is-open');
      document.body.style.overflow = 'hidden';
      $('.cc-lightbox__close', box).focus();
    }
    function close() {
      box.classList.remove('is-open');
      document.body.style.overflow = '';
      if (lastFocus) lastFocus.focus();
    }

    triggers.forEach(function (t) {
      t.setAttribute('tabindex', '0');
      t.setAttribute('role', 'button');
      on(t, 'click', function () { open(visible().indexOf(t)); });
      on(t, 'keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(visible().indexOf(t)); }
      });
    });
    on($('.cc-lightbox__close', box), 'click', close);
    on($('.cc-lightbox__nav--prev', box), 'click', function () { show(index - 1); });
    on($('.cc-lightbox__nav--next', box), 'click', function () { show(index + 1); });
    on(box, 'click', function (e) { if (e.target === box) close(); });
    on(document, 'keydown', function (e) {
      if (!box.classList.contains('is-open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(index - 1);
      if (e.key === 'ArrowRight') show(index + 1);
    });
  }

  /* ---------------------------------------------------------------
     9. Forms — front-end validation + friendly confirmation.
        Replace with Elementor Form / CF7 on the WordPress build.
  --------------------------------------------------------------- */
  function initForms() {
    $$('form[data-demo-form]').forEach(function (form) {
      on(form, 'submit', function (e) {
        e.preventDefault();
        var ok = true;
        $$('[required]', form).forEach(function (field) {
          var valid = field.value.trim() !== '' && field.checkValidity();
          field.style.borderColor = valid ? '' : '#C0462F';
          if (!valid && ok) { field.focus(); ok = false; }
        });
        if (!ok) return;

        var status = $('.cc-form__status', form);
        var btn = $('button[type="submit"], .cc-btn', form);
        if (btn) { btn.disabled = true; btn.style.opacity = '.6'; }
        if (status) {
          status.textContent = 'Thank you — your request is on its way. We reply within one business day.';
          status.classList.add('is-visible');
        }
        form.reset();
        window.setTimeout(function () {
          if (btn) { btn.disabled = false; btn.style.opacity = ''; }
        }, 2500);
      });
    });
  }

  /* ---------------------------------------------------------------
     10. Back to top
  --------------------------------------------------------------- */
  function initToTop() {
    var btn = $('.cc-totop');
    if (!btn) return;
    var ticking = false;
    function update() {
      btn.classList.toggle('is-visible', window.pageYOffset > 700);
      ticking = false;
    }
    on(window, 'scroll', function () {
      if (!ticking) { window.requestAnimationFrame(update); ticking = true; }
    }, { passive: true });
    on(btn, 'click', function () {
      window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
    });
    update();
  }

  /* ---------------------------------------------------------------
     11. Reading progress (blog article)
  --------------------------------------------------------------- */
  function initProgress() {
    var bar = $('.cc-progress');
    var article = $('[data-progress-target]');
    if (!bar || !article) return;
    var ticking = false;
    function update() {
      var rect = article.getBoundingClientRect();
      var total = rect.height - window.innerHeight;
      var done = Math.min(Math.max(-rect.top, 0), Math.max(total, 1));
      bar.style.width = (total > 0 ? (done / total) * 100 : 0) + '%';
      ticking = false;
    }
    on(window, 'scroll', function () {
      if (!ticking) { window.requestAnimationFrame(update); ticking = true; }
    }, { passive: true });
    update();
  }

  /* ---------------------------------------------------------------
     12. Date inputs — show the native picker without losing the label
  --------------------------------------------------------------- */
  function initDateFields() {
    $$('input[data-date]').forEach(function (input) {
      on(input, 'focus', function () { input.type = 'date'; });
      on(input, 'blur', function () { if (!input.value) input.type = 'text'; });
    });
  }

  /* ---------------------------------------------------------------
     13. Smooth in-page anchors with sticky-header offset
  --------------------------------------------------------------- */
  function initAnchors() {
    $$('a[href^="#"]').forEach(function (a) {
      var id = a.getAttribute('href');
      if (!id || id === '#' || id.length < 2) return;
      on(a, 'click', function (e) {
        var target = document.getElementById(id.slice(1));
        if (!target) return;
        e.preventDefault();
        var offset = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h'), 10) || 90;
        var top = target.getBoundingClientRect().top + window.pageYOffset - offset - 16;
        window.scrollTo({ top: top, behavior: reduced ? 'auto' : 'smooth' });
      });
    });
  }

  /* ---------------------------------------------------------------
     14. Current year in footer
  --------------------------------------------------------------- */
  function initYear() {
    $$('[data-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });
  }

  /* ---------------------------------------------------------------
     15. Rotating placeholder — hero pickup field
         <span class="cc-rotator"><select id="x"> (or an <input>)
           <span class="cc-rotator__list" data-rotate-for="x"
                 data-rotate-items="Calgary, AB|Banff, AB"></span></span>
         The current location scrolls up and out, the next one rises in.
         Hidden while the field is focused or has a value.
  --------------------------------------------------------------- */
  function initRotators() {
    $$('[data-rotate-items]').forEach(function (list) {
      var items = (list.getAttribute('data-rotate-items') || '').split('|')
        .map(function (s) { return s.trim(); }).filter(Boolean);
      var input = document.getElementById(list.getAttribute('data-rotate-for'));
      var wrap = list.parentNode;
      if (!input || items.length < 2) return;

      input.setAttribute('data-placeholder', input.getAttribute('placeholder') || '');
      input.setAttribute('placeholder', '');
      wrap.classList.add('is-rotating');

      var idx = 0;
      var current = document.createElement('span');
      current.className = 'cc-rotator__item is-current';
      current.textContent = items[0];
      list.appendChild(current);

      function sync() {
        var idle = document.activeElement !== input && input.value.trim() === '';
        wrap.classList.toggle('is-idle', idle);
        // Keep a visible hint while typing into an empty field.
        input.setAttribute('placeholder', idle ? '' : (input.getAttribute('data-placeholder') || ''));
      }
      on(input, 'focus', sync);
      on(input, 'blur', sync);
      on(input, 'input', sync);
      sync();

      window.setInterval(function () {
        if (!wrap.classList.contains('is-idle') || document.hidden) return;
        idx = (idx + 1) % items.length;

        if (reduced) { current.textContent = items[idx]; return; }

        var next = document.createElement('span');
        next.className = 'cc-rotator__item is-entering';
        next.textContent = items[idx];
        list.appendChild(next);

        var old = current;
        current = next;
        // Force layout so the entering state paints before it transitions.
        void next.offsetWidth;
        old.classList.remove('is-current');
        old.classList.add('is-leaving');
        next.classList.remove('is-entering');
        next.classList.add('is-current');
        window.setTimeout(function () { if (old.parentNode) old.parentNode.removeChild(old); }, 700);
      }, 2400);
    });
  }

  /* ---------------------------------------------------------------
     16. Footer quotes — cross-fade through [data-quotes] > .cc-fquote
  --------------------------------------------------------------- */
  function initQuotes() {
    $$('[data-quotes]').forEach(function (box) {
      var quotes = $$('.cc-fquote', box);
      if (quotes.length < 2) return;
      var i = 0;
      var paused = false;
      on(box, 'mouseenter', function () { paused = true; });
      on(box, 'mouseleave', function () { paused = false; });

      window.setInterval(function () {
        if (paused || document.hidden) return;
        quotes[i].classList.remove('is-active');
        quotes[i].setAttribute('aria-hidden', 'true');
        i = (i + 1) % quotes.length;
        quotes[i].classList.add('is-active');
        quotes[i].removeAttribute('aria-hidden');
      }, 7000);
    });
  }

  /* ---------------------------------------------------------------
     17. Festival booking — "Reserve a Seat" / "Book the Whole Coach"
         buttons pre-fill the form below them.
  --------------------------------------------------------------- */
  function initFestivalBooking() {
    var form = $('[data-festival-form]');
    if (!form) return;
    var select = $('select[name="festival"]', form);
    var seats = $('input[name="seats"]', form);

    function setType(type) {
      $$('input[name="booking_type"]', form).forEach(function (r) { r.checked = r.value === type; });
      var whole = type === 'coach';
      if (seats) {
        seats.required = !whole;
        seats.closest('.cc-field').style.display = whole ? 'none' : '';
      }
    }

    $$('input[name="booking_type"]', form).forEach(function (r) {
      on(r, 'change', function () { if (r.checked) setType(r.value); });
    });

    on(form, 'reset', function () { window.setTimeout(function () { setType('seat'); }, 0); });

    $$('[data-book-fest]').forEach(function (btn) {
      on(btn, 'click', function () {
        if (select) select.value = btn.getAttribute('data-book-fest');
        setType(btn.getAttribute('data-book-type') || 'seat');
      });
    });
  }

  /* ---------------------------------------------------------------
     18. Contact form — choosing an event fills in the travel date
  --------------------------------------------------------------- */
  function initEventDate() {
    $$('select[data-event-date]').forEach(function (select) {
      var date = document.getElementById(select.getAttribute('data-event-date'));
      var hint = document.getElementById(select.getAttribute('aria-describedby'));
      if (!date) return;
      var filled = '';
      function sync() {
        var opt = select.options[select.selectedIndex];
        var start = (opt && opt.getAttribute('data-start')) || '';
        if (hint) hint.textContent = (opt && opt.getAttribute('data-when')) || '';
        if (start) {
          date.type = 'date';
          date.value = start;
          date.style.borderColor = '';
        } else if (filled && date.value === filled) {
          // Only clear a date this dropdown put there, never one the visitor chose.
          date.value = '';
          date.type = 'text';
        }
        filled = start;
      }
      on(select, 'change', sync);
      on(select.form, 'reset', function () {
        window.setTimeout(function () { filled = ''; date.type = 'text'; sync(); }, 0);
      });
      // The browser can restore a choice after Back or a reload.
      on(window, 'pageshow', function () { if (select.value && !date.value) sync(); });
    });
  }

  /* ---------------------------------------------------------------
     Boot
  --------------------------------------------------------------- */
  function boot() {
    initRotators();
    initFestivalBooking();
    initEventDate();
    initQuotes();
    initMarquee();
    initReveal();
    initHeader();
    initDrawer();
    initCounters();
    initParallax();
    initAccordion();
    initGallery();
    initForms();
    initToTop();
    initProgress();
    initDateFields();
    initAnchors();
    initYear();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
