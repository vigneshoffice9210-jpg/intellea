/* Intellea v2 — site behaviour (no dependencies). */
(function () {
  'use strict';
  var CFG = window.INTELLEA || {};
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var store = {
    get: function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  };

  /* ---------- scroll: progress bars, sticky nav, back-to-top ---------- */
  var nav = $('#nav'), bar = $('.scroll-bar'), readBar = $('.read-bar'), toTop = $('[data-to-top]');
  var onScroll = function () {
    var y = window.scrollY, h = document.documentElement.scrollHeight - innerHeight;
    var p = h > 0 ? Math.min(1, y / h) : 0;
    if (bar) bar.style.setProperty('--p', p);
    if (readBar) readBar.style.setProperty('--p', p);
    if (nav) nav.classList.toggle('is-scrolled', y > 40);
    if (toTop) toTop.classList.toggle('is-on', y > 900);
  };
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (toTop) toTop.addEventListener('click', function () { scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });

  /* ---------- mobile drawer ---------- */
  var drawer = $('#drawer');
  var openDrawer = function (open) {
    if (!drawer) return;
    drawer.hidden = !open;
    document.body.style.overflow = open ? 'hidden' : '';
    $$('[data-drawer-open]').forEach(function (b) { b.setAttribute('aria-expanded', open ? 'true' : 'false'); });
  };
  $$('[data-drawer-open]').forEach(function (b) { b.addEventListener('click', function () { openDrawer(true); }); });
  $$('[data-drawer-close]').forEach(function (b) { b.addEventListener('click', function () { openDrawer(false); }); });
  if (drawer) drawer.addEventListener('click', function (e) { if (e.target === drawer) openDrawer(false); });

  /* ---------- reveal on scroll ---------- */
  var reveals = $$('.reveal');
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* ---------- counters ---------- */
  var counters = $$('[data-count]');
  var runCount = function (el) {
    var target = parseFloat(el.getAttribute('data-count'));
    if (isNaN(target)) return;
    var dec = (el.getAttribute('data-count').split('.')[1] || '').length, t0 = null, dur = 1600;
    var step = function (t) {
      if (!t0) t0 = t;
      var k = Math.min(1, (t - t0) / dur), v = target * (1 - Math.pow(1 - k, 3));
      el.textContent = v.toFixed(dec);
      if (k < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  if ('IntersectionObserver' in window && !reduce) {
    var cio = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { runCount(e.target); cio.unobserve(e.target); } });
    }, { threshold: 0.6 });
    counters.forEach(function (c) { cio.observe(c); });
  }

  /* ---------- 3D tilt + glare ---------- */
  if (finePointer && !reduce) {
    $$('.tilt').forEach(function (el) {
      var max = el.classList.contains('tilt--strong') ? 12 : el.classList.contains('tilt--soft') ? 4 : 8;
      var raf = 0;
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
        cancelAnimationFrame(raf);
        raf = requestAnimationFrame(function () {
          el.classList.add('is-tilting');
          el.style.setProperty('--ry', ((x - 0.5) * max * 2).toFixed(2) + 'deg');
          el.style.setProperty('--rx', ((0.5 - y) * max * 2).toFixed(2) + 'deg');
          el.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
          el.style.setProperty('--my', (y * 100).toFixed(1) + '%');
        });
      });
      el.addEventListener('pointerleave', function () {
        el.classList.remove('is-tilting');
        el.style.setProperty('--rx', '0deg');
        el.style.setProperty('--ry', '0deg');
      });
    });

    /* hero parallax for floating cards and badges */
    $$('.hero, .sec').forEach(function (sec) {
      var layers = $$('[data-depth]', sec);
      if (!layers.length) return;
      sec.addEventListener('pointermove', function (e) {
        var r = sec.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        layers.forEach(function (l) {
          var d = parseFloat(l.getAttribute('data-depth')) || 1;
          l.style.setProperty('--tx', (-x * 30 * d).toFixed(1) + 'px');
          l.style.setProperty('--ty', (-y * 24 * d).toFixed(1) + 'px');
        });
      });
    });
  }

  /* ---------- 3D flip cards (tap on touch screens) ---------- */
  $$('.flip').forEach(function (f) {
    var b = $('.flip__inner', f);
    if (b) b.addEventListener('click', function () { f.classList.toggle('is-flipped'); });
  });

  /* ---------- accordions: one open at a time ---------- */
  $$('[data-accordion]').forEach(function (group) {
    group.addEventListener('toggle', function (e) {
      if (e.target.tagName !== 'DETAILS' || !e.target.open) return;
      $$(':scope > details', group).forEach(function (d) { if (d !== e.target) d.open = false; });
    }, true);
  });

  /* ---------- counselling modal ---------- */
  var modal = $('#enquire'), lastFocus = null, brochureUrl = '';
  var openModal = function (opts) {
    if (!modal) return;
    opts = opts || {};
    lastFocus = document.activeElement;
    var form = $('[data-lead-form]', modal);
    if (form) {
      var sel = form.elements.course;
      if (sel && opts.course) {
        var has = Array.prototype.some.call(sel.options, function (o) { return o.value === opts.course || o.text === opts.course; });
        if (!has) { var o = document.createElement('option'); o.text = opts.course; sel.add(o); }
        sel.value = opts.course;
      }
      if (form.elements.source) form.elements.source.value = opts.source || 'website-enquiry';
    }
    brochureUrl = opts.brochure || '';
    var note = $('[data-form-note]', modal);
    if (note) { note.textContent = brochureUrl ? 'Fill this in and your brochure downloads straight away.' : 'No spam. A counsellor calls you within 24 hours.'; note.classList.remove('is-error'); }
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    store.set('iv2_popup_seen', '1');
    setTimeout(function () { var f = $('input[name=name]', modal); if (f) f.focus(); }, 60);
  };
  var closeModal = function () {
    if (!modal || modal.hidden) return;
    modal.hidden = true;
    document.body.style.overflow = '';
    if (lastFocus) lastFocus.focus();
  };
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-enquire]');
    if (t) {
      e.preventDefault();
      openModal({ course: t.getAttribute('data-course') || '', source: t.getAttribute('data-source') || '', brochure: t.getAttribute('data-brochure') || '' });
      return;
    }
    if (e.target.closest('[data-modal-close]')) closeModal();
  });
  addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeModal(); closeLightbox(); openDrawer(false); }
  });
  if (modal && CFG.popup && !store.get('iv2_popup_seen') && !store.get('iv2_lead_done')) {
    setTimeout(function () { if (modal.hidden && !document.querySelector('.lightbox:not([hidden])')) openModal({ source: 'auto-popup' }); }, 15000);
  }

  /* ---------- lead forms ---------- */
  var validMobile = function (v) { v = String(v).replace(/\D/g, '').replace(/^91(?=\d{10}$)/, '').replace(/^0(?=\d{10}$)/, ''); return /^[6-9]\d{9}$/.test(v) ? v : ''; };
  $$('[data-lead-form]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var note = $('[data-form-note]', form), btn = $('button[type=submit]', form);
      var name = form.elements.name, mobile = form.elements.mobile, email = form.elements.email;
      var bad = [];
      $$('.field', form).forEach(function (f) { f.classList.remove('is-bad'); });
      if (!name.value.trim()) bad.push(name);
      var m = validMobile(mobile.value);
      if (!m) bad.push(mobile);
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) bad.push(email);
      if (bad.length) {
        bad.forEach(function (i) { i.closest('.field').classList.add('is-bad'); });
        bad[0].focus();
        if (note) { note.textContent = 'Please check your name, a 10-digit mobile number and your email.'; note.classList.add('is-error'); }
        return;
      }
      var data = new URLSearchParams();
      Array.prototype.forEach.call(form.elements, function (el) { if (el.name) data.append(el.name, el.value); });
      data.set('mobile', m);
      data.append('page', location.href);
      data.append('action', 'intellea_lead');
      data.append('nonce', CFG.nonce || '');
      btn.disabled = true;
      var label = btn.querySelector('span'), old = label ? label.textContent : '';
      if (label) label.textContent = 'Sending…';
      fetch(CFG.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res || !res.success) throw new Error(res && res.data && res.data.message ? res.data.message : 'Something went wrong. Please try again or call us.');
          store.set('iv2_lead_done', '1');
          var done = form.nextElementSibling;
          if (done && done.classList.contains('lead-done')) {
            if (res.data && res.data.repeat) {
              var p = $('[data-done-text]', done);
              if (p) p.textContent = 'We already have your enquiry, so there’s no need to send it again. Our counsellor will reach out soon.';
            }
            form.hidden = true; done.hidden = false;
          }
          if (form.closest('#enquire') && brochureUrl) {
            var a = document.createElement('a'); a.href = brochureUrl; a.download = ''; a.target = '_blank'; a.rel = 'noopener';
            document.body.appendChild(a); a.click(); a.remove();
          }
          if (CFG.ads && typeof window.gtag === 'function' && !(res.data && res.data.repeat)) {
            window.gtag('event', 'conversion', { send_to: CFG.ads.id + '/' + CFG.ads.label, value: 1, currency: 'INR' });
          }
        })
        .catch(function (err) {
          if (note) { note.textContent = err.message || 'Something went wrong. Please try again.'; note.classList.add('is-error'); }
        })
        .then(function () { btn.disabled = false; if (label) label.textContent = old; });
    });
  });

  /* ---------- track filters (home + catalogue) ---------- */
  var catalog = $('[data-catalog]');
  var applyFilters = function (groupName) {
    var bar = $('[data-filter-group="' + groupName + '"]'), grid = $('[data-filter-target="' + groupName + '"]');
    if (!bar || !grid) return;
    var track = ($('.chip.is-on', bar) || {}).getAttribute ? $('.chip.is-on', bar).getAttribute('data-filter') : 'all';
    var branch = groupName === 'catalog' && catalog ? catalog.getAttribute('data-branch') : '';
    var q = groupName === 'catalog' && $('[data-catalog-search]') ? $('[data-catalog-search]').value.trim().toLowerCase() : '';
    var shown = 0;
    $$('.course-card', grid).forEach(function (c) {
      var ok = (track === 'all' || c.getAttribute('data-track') === track) &&
        (!branch || (' ' + c.getAttribute('data-branch') + ' ').indexOf(' ' + branch + ' ') > -1) &&
        (!q || c.getAttribute('data-title').indexOf(q) > -1);
      c.classList.toggle('is-hidden', !ok);
      if (ok) { shown++; c.classList.add('is-in'); }
    });
    var empty = $('[data-catalog-empty]');
    if (empty && groupName === 'catalog') empty.hidden = shown > 0;
  };
  $$('[data-filter-group]').forEach(function (bar) {
    var g = bar.getAttribute('data-filter-group');
    bar.addEventListener('click', function (e) {
      var chip = e.target.closest('[data-filter]');
      if (!chip) return;
      $$('.chip', bar).forEach(function (c) { c.classList.toggle('is-on', c === chip); });
      applyFilters(g);
    });
  });
  if (catalog) {
    $$('[data-branch-btn]', catalog).forEach(function (a) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        catalog.setAttribute('data-branch', a.getAttribute('data-branch-btn'));
        $$('[data-branch-btn]', catalog).forEach(function (b) { var on = b === a; b.classList.toggle('is-on', on); b.setAttribute('aria-selected', on ? 'true' : 'false'); });
        if (history.replaceState) history.replaceState(null, '', a.href);
        applyFilters('catalog');
      });
    });
    var s = $('[data-catalog-search]');
    if (s) s.addEventListener('input', function () { applyFilters('catalog'); });
    applyFilters('catalog');
  }

  /* ---------- horizontal rails ---------- */
  $$('[data-rail]').forEach(function (rail) {
    var track = $('.rail__track', rail);
    var go = function (dir) { track.scrollBy({ left: dir * track.clientWidth * 0.85, behavior: reduce ? 'auto' : 'smooth' }); };
    var p = $('[data-rail-prev]', rail), n = $('[data-rail-next]', rail);
    if (p) p.addEventListener('click', function () { go(-1); });
    if (n) n.addEventListener('click', function () { go(1); });
  });

  /* ---------- 3D coverflow ---------- */
  $$('[data-coverflow]').forEach(function (cf) {
    var items = $$('.coverflow__item', cf), cur = 0, timer;
    var layout = function () {
      items.forEach(function (it, i) {
        var o = i - cur;
        if (o > items.length / 2) o -= items.length;
        if (o < -items.length / 2) o += items.length;
        var a = Math.abs(o);
        it.style.transform = 'translateX(' + (o * 26) + '%) translateZ(' + (-a * 180) + 'px) rotateY(' + (-o * 34) + 'deg)';
        it.style.zIndex = 20 - a;
        it.style.opacity = a > 2 ? 0 : 1 - a * 0.25;
        it.style.filter = a ? 'brightness(' + (1 - a * 0.25) + ')' : 'none';
      });
    };
    var to = function (i) { cur = (i + items.length) % items.length; layout(); };
    var auto = function () { clearInterval(timer); if (!reduce) timer = setInterval(function () { to(cur + 1); }, 4500); };
    items.forEach(function (it, i) { it.addEventListener('click', function () { to(i); auto(); }); });
    var p = $('[data-cf-prev]', cf), n = $('[data-cf-next]', cf);
    if (p) p.addEventListener('click', function () { to(cur - 1); auto(); });
    if (n) n.addEventListener('click', function () { to(cur + 1); auto(); });
    layout(); auto();
  });

  /* ---------- video lightbox (YouTube) ---------- */
  var lb = $('#lightbox');
  var closeLightbox = function () {
    if (!lb || lb.hidden) return;
    lb.hidden = true;
    $('.lightbox__player', lb).innerHTML = '';
    document.body.style.overflow = '';
  };
  document.addEventListener('click', function (e) {
    var v = e.target.closest('[data-yt]');
    if (v && lb) {
      var id = v.getAttribute('data-yt');
      $('.lightbox__frame', lb).classList.toggle('is-short', !!v.closest('.rail__track--videos'));
      $('.lightbox__player', lb).innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0&modestbranding=1&playsinline=1" title="Learner story" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';
      lb.hidden = false;
      document.body.style.overflow = 'hidden';
      return;
    }
    if (e.target.closest('[data-lightbox-close]')) closeLightbox();
  });

  /* ---------- LMS product tour ---------- */
  $$('[data-lms]').forEach(function (box) {
    var video = $('video', box), play = $('[data-lms-play]', box), chs = $$('[data-seek]', box);
    if (!video) return;
    var start = function () { video.muted = true; var p = video.play(); if (p && p.catch) p.catch(function () {}); box.classList.add('is-playing'); };
    if (play) play.addEventListener('click', start);
    chs.forEach(function (c) {
      c.addEventListener('click', function () { video.currentTime = parseFloat(c.getAttribute('data-seek')) || 0; start(); });
    });
    video.addEventListener('timeupdate', function () {
      var t = video.currentTime, on = null;
      chs.forEach(function (c) { if (t >= parseFloat(c.getAttribute('data-seek'))) on = c; });
      chs.forEach(function (c) { c.classList.toggle('is-on', c === on); });
    });
    video.addEventListener('click', function () { if (video.paused) start(); else { video.pause(); box.classList.remove('is-playing'); } });
  });

  /* ---------- curriculum tabs ---------- */
  $$('[data-tabs]').forEach(function (box) {
    var tabs = $$('[data-tab]', box), panels = $$('[data-panel]', box);
    tabs.forEach(function (t) {
      t.addEventListener('click', function () {
        var k = t.getAttribute('data-tab');
        tabs.forEach(function (x) { var on = x === t; x.classList.toggle('is-on', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); });
        panels.forEach(function (p) { p.hidden = p.getAttribute('data-panel') !== k; });
      });
    });
  });

  /* ---------- read more ---------- */
  $$('[data-clamp-toggle]').forEach(function (b) {
    var box = b.previousElementSibling;
    if (!box || box.scrollHeight <= box.clientHeight + 20) { b.hidden = true; return; }
    b.addEventListener('click', function () { var open = box.classList.toggle('is-open'); b.textContent = open ? 'Show less' : 'Read more'; });
  });

  /* ---------- course page jump links ---------- */
  var jump = $('.jump');
  if (jump && 'IntersectionObserver' in window) {
    var links = $$('a', jump);
    var jio = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        links.forEach(function (l) { l.classList.toggle('is-on', l.getAttribute('href') === '#' + e.target.id); });
      });
    }, { rootMargin: '-40% 0px -55% 0px' });
    links.forEach(function (l) { var s = document.getElementById(l.getAttribute('href').slice(1)); if (s) jio.observe(s); });
  }

  /* ---------- copy link ---------- */
  $$('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var url = b.getAttribute('data-copy');
      if (navigator.clipboard) navigator.clipboard.writeText(url).then(function () { b.setAttribute('aria-label', 'Link copied'); b.style.background = 'var(--grad)'; });
    });
  });
})();
