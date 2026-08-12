/* ==========================================================================
   ARNEX SOLUTIONS — Main controller

   Boot order: Lenis → preloader/transition-in → animation system → hero.
   Every module is defensive: a missing element is a no-op, never an error.
   ========================================================================== */

(function () {
  'use strict';

  window.ATS = window.ATS || {};

  const root      = document.documentElement;
  const body      = document.body;
  const reduced   = root.classList.contains('reduced-motion');
  const hasGSAP   = typeof window.gsap !== 'undefined';
  const isTouch   = window.matchMedia('(hover: none)').matches;
  const isMobile  = () => window.matchMedia('(max-width: 767px)').matches;
  const TRANSITION_KEY = 'ats:transition';

  const $  = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

  /* =====================================================================
   * 1 — Smooth scrolling (Lenis)
   * ================================================================== */

  let lenis = null;

  function initLenis() {
    if (reduced || typeof window.Lenis === 'undefined') {
      root.style.scrollBehavior = 'smooth';
      return;
    }

    lenis = new Lenis({
      duration: 1.15,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      orientation: 'vertical',
      smoothWheel: true,
      wheelMultiplier: 1,
      touchMultiplier: 1.8,
      lerp: 0.09,
    });

    if (hasGSAP && window.ScrollTrigger) {
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add((time) => lenis.raf(time * 1000));
      gsap.ticker.lagSmoothing(0);
    } else {
      const raf = (time) => { lenis.raf(time); requestAnimationFrame(raf); };
      requestAnimationFrame(raf);
    }

    window.ATS.lenis = lenis;
  }

  const stopScroll  = () => { lenis ? lenis.stop()  : body.classList.add('is-locked'); body.classList.add('is-locked'); };
  const startScroll = () => { lenis ? lenis.start() : body.classList.remove('is-locked'); body.classList.remove('is-locked'); };

  function scrollTo(target, offset = -90) {
    if (lenis) { lenis.scrollTo(target, { offset, duration: 1.3 }); return; }
    const el = typeof target === 'string' ? $(target) : target;
    if (el) window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY + offset, behavior: 'smooth' });
    else window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  /* =====================================================================
   * 2 — Preloader & page-transition curtain
   * ================================================================== */

  function boot() {
    if (window.ATS.anim) window.ATS.anim.init();
    const heroTl = window.ATS.anim && window.ATS.anim.heroIntro ? window.ATS.anim.heroIntro() : null;
    startScroll();
    setTimeout(() => { if (window.ATS.anim) window.ATS.anim.refresh(); }, 420);
    return heroTl;
  }

  function initPreloader() {
    const pre     = $('#preloader');
    const curtain = $('#transition');
    const cameFromTransition = sessionStorage.getItem(TRANSITION_KEY) === '1';
    sessionStorage.removeItem(TRANSITION_KEY);

    body.classList.add('is-loading');
    stopScroll();

    /* Returning from an internal navigation: lift the curtain instead. */
    if (cameFromTransition && curtain && hasGSAP && !reduced) {
      if (pre) pre.remove();
      const panel = $('.transition__panel', curtain);
      const logo  = $('.transition__logo', curtain);

      curtain.classList.add('is-active');
      gsap.set(panel, { scaleY: 1, transformOrigin: 'top' });
      gsap.set(logo, { opacity: 1, y: 0 });

      gsap.timeline({
        onComplete: () => {
          curtain.classList.remove('is-active');
          body.classList.remove('is-loading');
          boot();
        },
      })
        .to(logo,  { opacity: 0, y: -16, duration: .35, ease: 'power2.in' }, 0.05)
        .to(panel, { scaleY: 0, duration: .85, ease: 'expo.inOut' }, 0.15);
      return;
    }

    if (!pre || reduced || !hasGSAP) {
      if (pre) pre.remove();
      body.classList.remove('is-loading');
      boot();
      return;
    }

    const fill  = $('.preloader__fill', pre);
    const count = $('[data-preload-count]', pre);
    const words = $$('.preloader__word', pre);

    const state = { p: 0 };
    let pageLoaded = false;

    window.addEventListener('load', () => { pageLoaded = true; }, { once: true });
    setTimeout(() => { pageLoaded = true; }, 4500); /* never hang on a slow CDN */

    gsap.fromTo(words, { y: 0, yPercent: 110 }, { yPercent: 0, duration: 1, ease: 'expo.out', stagger: 0.09 });

    const tick = gsap.to(state, {
      p: 100,
      duration: 2.4,
      ease: 'power1.inOut',
      onUpdate: () => {
        /* Hold just short of 100 until the real load event fires. */
        const capped = pageLoaded ? state.p : Math.min(state.p, 92);
        if (fill) fill.style.width = capped + '%';
        if (count) count.textContent = Math.round(capped);
        if (!pageLoaded && state.p > 92) tick.pause();
      },
      onComplete: finish,
    });

    const resume = setInterval(() => {
      if (pageLoaded && tick.paused()) { tick.resume(); clearInterval(resume); }
      if (!tick.paused() && tick.progress() === 1) clearInterval(resume);
    }, 120);

    function finish() {
      clearInterval(resume);
      pre.classList.add('is-done');

      const tl = gsap.timeline({
        onComplete: () => {
          pre.remove();
          body.classList.remove('is-loading');
        },
      });

      tl.to($('.preloader__inner', pre), { opacity: 0, y: -18, duration: .5, ease: 'power2.in' })
        .to(pre, { yPercent: -100, duration: 1, ease: 'expo.inOut' }, '-=0.1');

      /* Start the hero one beat before the curtain clears. */
      gsap.delayedCall(0.35, boot);
    }
  }

  /* =====================================================================
   * 3 — Page transitions
   * ================================================================== */

  function initTransitions() {
    const curtain = $('#transition');
    if (!curtain || reduced || !hasGSAP) return;

    const panel = $('.transition__panel', curtain);
    const logo  = $('.transition__logo', curtain);
    let leaving = false;

    document.addEventListener('click', (e) => {
      if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

      const link = e.target.closest('a');
      if (!link || leaving) return;

      const href = link.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
      if (link.target === '_blank' || link.hasAttribute('download') || link.hasAttribute('data-no-transition')) return;

      const dest = new URL(href, window.location.href);
      if (dest.origin !== window.location.origin) return;
      if (dest.pathname === window.location.pathname && dest.search === window.location.search) return;

      e.preventDefault();
      leaving = true;
      sessionStorage.setItem(TRANSITION_KEY, '1');
      if (window.ATS.cursor) window.ATS.cursor.hide();

      curtain.classList.add('is-active');
      gsap.set(panel, { scaleY: 0, transformOrigin: 'bottom' });
      gsap.set(logo, { opacity: 0, y: 16 });

      gsap.timeline({ onComplete: () => { window.location.href = dest.href; } })
        .to(panel, { scaleY: 1, duration: .72, ease: 'expo.inOut' })
        .to(logo,  { opacity: 1, y: 0, duration: .4, ease: 'power2.out' }, '-=0.28');
    });

    /* Restoring from bfcache must not leave the curtain down. */
    window.addEventListener('pageshow', (e) => {
      if (!e.persisted) return;
      leaving = false;
      curtain.classList.remove('is-active');
      gsap.set(panel, { scaleY: 0 });
      body.classList.remove('is-loading');
      startScroll();
    });
  }

  /* =====================================================================
   * 4 — Navigation
   * ================================================================== */

  function initNav() {
    const nav = $('#nav');
    if (!nav) return;

    let lastY = window.scrollY;

    const onScroll = () => {
      const y = window.scrollY;
      nav.classList.toggle('is-scrolled', y > 40);
      lastY = y;
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    /* Sliding active indicator */
    const links     = $$('.nav__link', nav);
    const indicator = $('[data-nav-indicator]', nav);
    if (!indicator || !links.length) return;

    const activeLink = () => links.find((l) => l.classList.contains('is-active'));

    /* The indicator is absolutely positioned inside .nav__links, so its offset
       has to be measured against that container. Measuring against the link's
       own .nav__item wrapper yields ~0 for every link — which parked the pill
       under the first item on every page. */
    const track = $('.nav__links', nav);

    function moveTo(link, animate = true) {
      if (!link) { indicator.classList.remove('is-ready'); return; }
      const wrap = track.getBoundingClientRect();
      const rect = link.getBoundingClientRect();
      const x = rect.left - wrap.left;

      indicator.classList.add('is-ready');
      if (hasGSAP && animate) {
        gsap.to(indicator, { x, width: rect.width, duration: .55, ease: 'expo.out' });
      } else {
        indicator.style.transform = `translate(${x}px, -50%)`;
        indicator.style.width = rect.width + 'px';
      }
    }

    if (hasGSAP) gsap.set(indicator, { yPercent: -50 });
    requestAnimationFrame(() => moveTo(activeLink(), false));

    /* Link widths shift when the webfont swaps in, so re-measure once it has. */
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(() => moveTo(activeLink(), false));
    }

    links.forEach((link) => {
      link.addEventListener('mouseenter', () => moveTo(link));
      link.addEventListener('focus', () => moveTo(link));
    });
    track.addEventListener('mouseleave', () => moveTo(activeLink()));
    window.addEventListener('resize', () => moveTo(activeLink(), false));
  }

  /* =====================================================================
   * 5 — Full-screen mobile menu
   * ================================================================== */

  function initMenu() {
    const toggle  = $('#navToggle');
    const overlay = $('#navOverlay');
    if (!toggle || !overlay) return;

    const texts  = $$('.navmenu__text', overlay);
    const foot   = $('.navmenu__foot', overlay);
    const eyebrow= $('.navmenu__eyebrow', overlay);
    let open = false;
    let tl = null;

    function build() {
      if (!hasGSAP) return null;
      const t = gsap.timeline({ paused: true, defaults: { ease: 'expo.out' } });
      /* Clear the CSS pre-hide translate so yPercent is the only offset. */
      t.set(texts, { y: 0, yPercent: 105 }, 0)
       .fromTo(overlay, { clipPath: 'inset(0 0 100% 0)' }, { clipPath: 'inset(0 0 0% 0)', duration: .85, ease: 'expo.inOut' }, 0)
       .fromTo(eyebrow, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: .5 }, 0.28)
       .to(texts, { yPercent: 0, duration: .9, stagger: 0.07 }, 0.32)
       .fromTo(foot, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: .6 }, 0.6);
      return t;
    }

    function openMenu() {
      open = true;
      overlay.hidden = false;
      toggle.setAttribute('aria-expanded', 'true');
      toggle.setAttribute('aria-label', 'Close menu');
      stopScroll();

      if (!hasGSAP || reduced) {
        overlay.style.clipPath = 'inset(0 0 0% 0)';
        texts.forEach((t) => (t.style.transform = 'translateY(0)'));
        return;
      }
      if (!tl) tl = build();
      tl.play(0);
    }

    function closeMenu() {
      open = false;
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Open menu');
      startScroll();

      if (!hasGSAP || reduced || !tl) {
        overlay.hidden = true;
        return;
      }
      gsap.timeline({ onComplete: () => { overlay.hidden = true; } })
        .to(texts, { yPercent: 105, duration: .45, ease: 'power3.in', stagger: 0.035 })
        .to(overlay, { clipPath: 'inset(0 0 100% 0)', duration: .6, ease: 'expo.inOut' }, '-=0.15');
    }

    toggle.addEventListener('click', () => (open ? closeMenu() : openMenu()));

    overlay.addEventListener('click', (e) => {
      if (e.target.closest('a')) setTimeout(closeMenu, 120);
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && open) closeMenu();
    });

    /* Trap focus inside the overlay while it is open. */
    overlay.addEventListener('keydown', (e) => {
      if (e.key !== 'Tab' || !open) return;
      const focusables = $$('a[href], button', overlay).filter((el) => el.offsetParent !== null);
      if (!focusables.length) return;
      const first = focusables[0];
      const last  = focusables[focusables.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });

    window.addEventListener('resize', () => {
      if (open && window.innerWidth > 1180) closeMenu();
    });
  }

  /* =====================================================================
   * 6 — Micro-interactions
   * ================================================================== */

  function initMagnetic() {
    if (isTouch || reduced || !hasGSAP) return;

    $$('.magnetic').forEach((el) => {
      const strength = parseFloat(el.getAttribute('data-magnetic')) || 0.32;
      const label = $('.btn__label', el) || el.firstElementChild;

      const move = (e) => {
        const r = el.getBoundingClientRect();
        const x = (e.clientX - r.left - r.width / 2) * strength;
        const y = (e.clientY - r.top - r.height / 2) * strength;
        gsap.to(el, { x, y, duration: .6, ease: 'power3.out' });
        if (label) gsap.to(label, { x: x * 0.25, y: y * 0.25, duration: .6, ease: 'power3.out' });
      };

      const reset = () => {
        gsap.to(el, { x: 0, y: 0, duration: .8, ease: 'elastic.out(1, 0.4)' });
        if (label) gsap.to(label, { x: 0, y: 0, duration: .8, ease: 'elastic.out(1, 0.4)' });
      };

      el.addEventListener('pointermove', move);
      el.addEventListener('pointerleave', reset);
    });
  }

  function initGlowCards() {
    if (isTouch) return;
    $$('.glow-card').forEach((card) => {
      card.addEventListener('pointermove', (e) => {
        const r = card.getBoundingClientRect();
        card.style.setProperty('--mx', ((e.clientX - r.left) / r.width) * 100 + '%');
        card.style.setProperty('--my', ((e.clientY - r.top) / r.height) * 100 + '%');
      });
    });
  }

  function initScrollProgress() {
    const bar = $('.scroll-progress span');
    if (!bar) return;

    const update = () => {
      const max = document.documentElement.scrollHeight - window.innerHeight;
      const p = max > 0 ? Math.min(1, window.scrollY / max) : 0;
      bar.style.transform = `scaleX(${p})`;
    };

    update();
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
  }

  function initAnchors() {
    document.addEventListener('click', (e) => {
      const link = e.target.closest('a[href^="#"]');
      if (!link) return;
      const id = link.getAttribute('href');
      if (!id || id === '#') return;
      const target = $(id);
      if (!target) return;
      e.preventDefault();
      scrollTo(target, -100);
      history.replaceState(null, '', id);
    });

    /* Land on the right section when arriving with a hash. */
    if (window.location.hash) {
      const target = $(window.location.hash);
      if (target) setTimeout(() => scrollTo(target, -100), 900);
    }

    const topBtn = $('[data-scroll-top]');
    if (topBtn) topBtn.addEventListener('click', () => scrollTo(0, 0));
  }

  /* =====================================================================
   * 7a — Hero background video
   * ================================================================== */

  function initHeroVideo() {
    const video = $('[data-hero-video]');
    if (!video) return;

    /* Autoplay is refused outright where it would be rude or wasteful: the
       poster still shows, so the hero never looks broken. */
    const saveData = navigator.connection && navigator.connection.saveData;
    if (reduced || isTouch || saveData || window.innerWidth < 768) return;

    let started = false;
    const play = () => {
      const p = video.play();
      if (p && p.catch) {
        /* A refused autoplay is not an error worth logging — the browser is
           entitled to say no, and the poster covers it. */
        p.catch(() => {});
      }
    };

    video.addEventListener('playing', () => {
      started = true;
      video.classList.add('is-playing');
    }, { once: true });

    /* If it cannot load or decode, leave the poster in place. */
    video.addEventListener('error', () => video.classList.remove('is-playing'));

    video.preload = 'auto';

    if ('IntersectionObserver' in window) {
      new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) play();
          else if (started) video.pause();
        });
      }, { threshold: 0 }).observe(video);
    } else {
      play();
    }

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) video.pause();
      else if (video.getBoundingClientRect().bottom > 0) play();
    });
  }

  /* =====================================================================
   * 7 — Hero circuit board
   * ================================================================== */

  function initHeroCanvas() {
    const canvas = $('[data-hero-canvas]');
    if (!canvas) return;

    /* The WebGL mesh either takes the canvas or it doesn't — there is no 2D
       stand-in, because the hero's CSS background already paints the same six
       lobes. A canvas that never got a context just stays hidden. */
    if (window.ATS && window.ATS.heroGL && window.ATS.heroGL.init(canvas)) return;
    canvas.style.display = 'none';
  }


  /* =====================================================================
   * 8 — Cooperation canvas: rising light motes
   * ================================================================== */

  function initCtaCanvas() {
    const canvas = $('[data-cta-canvas]');
    if (!canvas || reduced) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const DPR = Math.min(window.devicePixelRatio || 1, 2);
    let w = 0, h = 0, motes = [], rafId = null;

    function size() {
      const rect = canvas.getBoundingClientRect();
      w = rect.width; h = rect.height;
      canvas.width = Math.floor(w * DPR);
      canvas.height = Math.floor(h * DPR);
      ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
      motes = Array.from({ length: isMobile() ? 30 : 68 }, spawn);
    }

    function spawn() {
      return {
        x: Math.random() * w,
        y: h + Math.random() * h * 0.5,
        r: Math.random() * 1.8 + 0.5,
        v: Math.random() * 0.55 + 0.18,
        drift: (Math.random() - 0.5) * 0.25,
        a: Math.random() * 0.55 + 0.2,
        hue: Math.random() > 0.5 ? 197 : 258,
      };
    }

    function frame() {
      ctx.clearRect(0, 0, w, h);
      motes.forEach((m, i) => {
        m.y -= m.v;
        m.x += m.drift;
        if (m.y < -20) motes[i] = Object.assign(spawn(), { y: h + 20 });

        const fade = Math.min(1, m.y / (h * 0.8));
        /* Mid-tone motes: the CTA panel is white, so pale tints would vanish. */
        ctx.fillStyle = `hsla(${m.hue}, 85%, 58%, ${m.a * fade * 0.55})`;
        ctx.beginPath();
        ctx.arc(m.x, m.y, m.r, 0, Math.PI * 2);
        ctx.fill();
      });
      rafId = requestAnimationFrame(frame);
    }

    size();
    window.addEventListener('resize', debounce(size, 220));

    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting && !rafId) rafId = requestAnimationFrame(frame);
        else if (!entry.isIntersecting && rafId) { cancelAnimationFrame(rafId); rafId = null; }
      });
    }, { threshold: 0 });
    io.observe(canvas);
  }

  /* =====================================================================
   * 9 — Hero mesh follows the pointer
   * ================================================================== */

  /* The stat plates sit in a laid-out row now rather than floating, so there
     is nothing left here to drift — the shader reads the pointer itself. */


  /* =====================================================================
   * 10 — Capabilities mega-menu
   * ================================================================== */

  function initNavDropdown() {
    const items = $$('[data-nav-dropdown]');
    if (!items.length) return;

    let closeTimer = null;

    items.forEach((item) => {
      const trigger = $('.nav__link', item);
      const panel   = $('.nav__panel', item);
      if (!trigger || !panel) return;

      const open = () => {
        clearTimeout(closeTimer);
        items.forEach((other) => other !== item && setState(other, false));
        setState(item, true);
      };
      const close = () => { closeTimer = setTimeout(() => setState(item, false), 130); };

      item.addEventListener('mouseenter', open);
      item.addEventListener('mouseleave', close);
      item.addEventListener('focusin', open);
      item.addEventListener('focusout', (e) => {
        if (!item.contains(e.relatedTarget)) setState(item, false);
      });

      /* Keyboard: the trigger is a real link, so only open on Down/Space. */
      trigger.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown' || e.key === ' ') {
          e.preventDefault();
          open();
          const first = $('.nav__panel-link', panel);
          if (first) first.focus();
        }
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && item.classList.contains('is-open')) {
          setState(item, false);
          trigger.focus();
        }
      });
    });

    function setState(item, isOpen) {
      item.classList.toggle('is-open', isOpen);
      const trigger = $('.nav__link', item);
      if (trigger) trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      const nav = $('#nav');
      if (nav) nav.classList.toggle('has-open-menu', $$('[data-nav-dropdown].is-open').length > 0);
    }
  }

  /* =====================================================================
   * 11 — Inline tab groups (e.g. Salesforce services)
   * ================================================================== */

  function initTabs() {
    $$('[data-tabs]').forEach((group) => {
      const btns   = $$('.tabs__btn', group);
      const panels = $$('.tabs__panel', group);
      if (!btns.length) return;

      let current = 0;

      const activate = (index, animate = true) => {
        current = index;
        btns.forEach((b, i) => {
          const on = i === index;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-selected', on ? 'true' : 'false');
          b.setAttribute('tabindex', on ? '0' : '-1');
        });
        panels.forEach((p, i) => {
          const on = i === index;
          p.classList.toggle('is-active', on);
          p.setAttribute('aria-hidden', on ? 'false' : 'true');
          if (!hasGSAP || reduced || !animate) return;
          if (on) gsap.fromTo(p, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: .45, ease: 'power2.out' });
        });
      };

      btns.forEach((btn, i) => {
        btn.addEventListener('click', () => activate(i));
        btn.addEventListener('keydown', (e) => {
          if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
          e.preventDefault();
          const next = e.key === 'ArrowRight'
            ? (current + 1) % btns.length
            : (current - 1 + btns.length) % btns.length;
          btns[next].focus();
          activate(next);
        });
      });

      activate(0, false);
    });
  }

  /* =====================================================================
   * 11b — Capability hub (list drives the stage)
   * ================================================================== */

  function initHub() {
    const section = $('[data-hub]');
    if (!section) return;

    const items  = $$('.hub__item', section);
    const scenes = $$('.hub__scene', section);
    if (!items.length) return;

    let current = 0;
    let auto = null;
    let interacted = false;

    function activate(index) {
      if (index === current && items[index].classList.contains('is-active')) return;
      current = index;

      items.forEach((it, i) => {
        it.classList.toggle('is-active', i === index);
        it.setAttribute('aria-selected', i === index ? 'true' : 'false');
      });

      scenes.forEach((sc, i) => {
        const isOn = i === index;
        sc.classList.toggle('is-active', isOn);
        if (!hasGSAP || reduced) return;
        if (isOn) {
          gsap.fromTo(sc, { opacity: 0 }, { opacity: 1, duration: .55, ease: 'power2.out' });
          gsap.fromTo($$('[data-hub-anim]', sc),
            { opacity: 0, y: 24 },
            { opacity: 1, y: 0, duration: .8, ease: 'expo.out', stagger: 0.06, delay: 0.05 });
        } else {
          gsap.to(sc, { opacity: 0, duration: .3, ease: 'power2.in' });
        }
      });
    }

    items.forEach((item, i) => {
      const on = () => { stopAuto(); activate(i); };
      item.addEventListener('mouseenter', on);
      item.addEventListener('focus', on);
      item.addEventListener('click', (e) => { e.preventDefault(); on(); });
      item.addEventListener('keydown', (e) => {
        if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
        e.preventDefault();
        const next = e.key === 'ArrowDown'
          ? (i + 1) % items.length
          : (i - 1 + items.length) % items.length;
        items[next].focus();
      });
    });

    function stopAuto() {
      interacted = true;
      if (auto) { clearInterval(auto); auto = null; }
    }

    /* Slow auto-advance until the visitor takes over. */
    function startAuto() {
      if (interacted || reduced || auto) return;
      auto = setInterval(() => {
        if (document.hidden) return;
        activate((current + 1) % items.length);
      }, 4200);
    }
    function pauseAuto() { if (auto && !interacted) { clearInterval(auto); auto = null; } }

    if (window.IntersectionObserver) {
      const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => (entry.isIntersecting ? startAuto() : pauseAuto()));
      }, { threshold: 0.3 });
      io.observe(section);
    }

    activate(0);
  }

  /* =====================================================================
   * 11c — Ways-to-partner switcher
   * ================================================================== */

  function initSwitcher() {
    const section = $('[data-switcher]');
    if (!section) return;

    const tabs   = $$('.switch__tab', section);
    const panels = $$('.switch__panel', section);
    const pill   = $('.switch__pill', section);
    if (!tabs.length) return;

    let current = 0;

    function movePill(tab, animate = true) {
      if (!pill) return;
      const x = tab.offsetLeft - (tab.parentElement.scrollLeft || 0);
      if (hasGSAP && animate && !reduced) {
        gsap.to(pill, { x, width: tab.offsetWidth, duration: .6, ease: 'expo.out' });
      } else {
        pill.style.transform = `translateX(${x}px)`;
        pill.style.width = tab.offsetWidth + 'px';
      }
    }

    function activate(index, animate = true) {
      current = index;

      tabs.forEach((t, i) => {
        const on = i === index;
        t.classList.toggle('is-active', on);
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.setAttribute('tabindex', on ? '0' : '-1');
      });

      panels.forEach((p, i) => {
        const on = i === index;
        p.classList.toggle('is-active', on);
        p.setAttribute('aria-hidden', on ? 'false' : 'true');
        if (!hasGSAP || reduced || !animate) return;
        if (on) {
          gsap.fromTo(p, { opacity: 0 }, { opacity: 1, duration: .45, ease: 'power2.out' });
          gsap.fromTo($$('[data-switch-anim]', p),
            { opacity: 0, y: 22 },
            { opacity: 1, y: 0, duration: .75, ease: 'expo.out', stagger: 0.05 });
        } else {
          gsap.to(p, { opacity: 0, duration: .25 });
        }
      });

      movePill(tabs[index], animate);
      if (window.ATS.anim) window.ATS.anim.refresh();
    }

    tabs.forEach((tab, i) => {
      tab.addEventListener('click', () => activate(i));
      tab.addEventListener('keydown', (e) => {
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        e.preventDefault();
        const next = e.key === 'ArrowRight'
          ? (current + 1) % tabs.length
          : (current - 1 + tabs.length) % tabs.length;
        tabs[next].focus();
        activate(next);
      });
    });

    requestAnimationFrame(() => activate(0, false));
    window.addEventListener('resize', debounce(() => movePill(tabs[current], false), 180));
  }

  /* =====================================================================
   * 12 — Accordions (jobs + case studies)
   * ================================================================== */

  function initAccordions() {
    $$('[data-acc]').forEach((acc) => {
      const single = acc.getAttribute('data-acc') !== 'multi';
      const items  = $$('.acc__item', acc);

      items.forEach((item) => {
        const trigger = $('.acc__trigger', item);
        const panel   = $('.acc__panel', item);
        if (!trigger || !panel) return;

        trigger.addEventListener('click', () => {
          const isOpen = item.classList.contains('is-open');
          if (single) items.forEach((other) => other !== item && collapse(other));
          isOpen ? collapse(item) : expand(item);
        });
      });

      function expand(item) {
        const panel   = $('.acc__panel', item);
        const trigger = $('.acc__trigger', item);
        const content = $('.acc__content', item);
        item.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');

        if (!hasGSAP || reduced) { panel.style.height = 'auto'; return; }

        gsap.set(panel, { height: 'auto' });
        const target = panel.offsetHeight;
        gsap.fromTo(panel, { height: 0 }, {
          height: target,
          duration: .65,
          ease: 'expo.out',
          onComplete: () => { panel.style.height = 'auto'; if (window.ATS.anim) window.ATS.anim.refresh(); },
        });
        gsap.fromTo(content.children, { opacity: 0, y: 18 },
          { opacity: 1, y: 0, duration: .6, ease: 'power3.out', stagger: 0.06, delay: 0.12 });
      }

      function collapse(item) {
        if (!item.classList.contains('is-open')) return;
        const panel   = $('.acc__panel', item);
        const trigger = $('.acc__trigger', item);
        item.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');

        if (!hasGSAP || reduced) { panel.style.height = '0px'; return; }

        gsap.to(panel, {
          height: 0,
          duration: .45,
          ease: 'expo.inOut',
          onComplete: () => { if (window.ATS.anim) window.ATS.anim.refresh(); },
        });
      }
    });
  }

  /* =====================================================================
   * 13 — Content filters (Resources)
   * ================================================================== */

  function initFilters() {
    const group = $('[data-filter-group]');
    if (!group) return;

    const buttons = $$('[data-filter]', group);
    const grid    = $('[data-filter-target]');
    if (!grid) return;

    const items = $$('[data-category]', grid);
    const empty = $('[data-filter-empty]');

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.getAttribute('data-filter');
        buttons.forEach((b) => {
          const on = b === btn;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });

        let shown = 0;
        items.forEach((item) => {
          const match = filter === 'All' || item.getAttribute('data-category') === filter;
          if (match) shown++;

          if (!hasGSAP || reduced) {
            item.style.display = match ? '' : 'none';
            return;
          }

          if (match) {
            item.style.display = '';
            gsap.fromTo(item, { opacity: 0, y: 22, scale: .97 },
              { opacity: 1, y: 0, scale: 1, duration: .6, ease: 'expo.out', delay: shown * 0.04 });
          } else {
            gsap.to(item, {
              opacity: 0, y: -14, scale: .97, duration: .3, ease: 'power2.in',
              onComplete: () => { item.style.display = 'none'; },
            });
          }
        });

        if (empty) empty.hidden = shown > 0;
        setTimeout(() => { if (window.ATS.anim) window.ATS.anim.refresh(); }, 500);
      });
    });
  }

  /* =====================================================================
   * 14 — Forms
   * ================================================================== */

  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[a-zA-Z]{2,}$/;

  function initForms() {
    $$('form[data-validate]').forEach((form) => {
      const submit = $('[type="submit"]', form);

      form.addEventListener('submit', (e) => {
        const invalid = validateForm(form);
        if (invalid.length) {
          e.preventDefault();
          invalid[0].querySelector('.field__control, input, select, textarea')?.focus();
          scrollTo(invalid[0], -160);
          return;
        }
        if (submit) {
          submit.disabled = true;
          const label = $('.btn__label', submit);
          if (label) label.textContent = 'Sending…';
        }
      });

      $$('.field__control', form).forEach((control) => {
        control.addEventListener('blur', () => validateField(control));
        control.addEventListener('input', () => {
          const field = control.closest('.field');
          if (field && field.classList.contains('has-error')) validateField(control);
        });
      });
    });

    initFileFields();
  }

  function validateForm(form) {
    return $$('.field', form).filter((field) => {
      const control = $('.field__control, input[type="file"]', field);
      if (!control) return false;
      return !validateField(control);
    });
  }

  function validateField(control) {
    const field = control.closest('.field');
    if (!field) return true;

    const errorEl = $('.field__error', field);
    const value   = (control.value || '').trim();
    const required = control.hasAttribute('required');
    let message = '';

    if (required && !value) {
      message = control.getAttribute('data-error') || 'This field is required.';
    } else if (value && control.type === 'email' && !EMAIL_RE.test(value)) {
      message = 'Enter a valid email address.';
    } else if (value && control.type === 'tel' && !/^[\d\s()+.\-]{7,}$/.test(value)) {
      message = 'Enter a valid phone number.';
    } else if (control.tagName === 'TEXTAREA' && value && value.length < 12) {
      message = 'Please add a little more detail (12 characters minimum).';
    } else if (control.type === 'file' && control.files.length) {
      const file = control.files[0];
      const allowed = ['pdf', 'doc', 'docx', 'rtf', 'txt'];
      const ext = file.name.split('.').pop().toLowerCase();
      if (!allowed.includes(ext)) message = 'Upload a PDF, DOC, DOCX, RTF or TXT file.';
      else if (file.size > 5 * 1024 * 1024) message = 'File must be 5 MB or smaller.';
    } else if (control.type === 'checkbox' && required && !control.checked) {
      message = 'Please confirm to continue.';
    }

    field.classList.toggle('has-error', Boolean(message));
    if (errorEl) {
      errorEl.textContent = message;
      errorEl.hidden = !message;
    }
    control.setAttribute('aria-invalid', message ? 'true' : 'false');
    return !message;
  }

  function initFileFields() {
    $$('.field--file').forEach((field) => {
      const input = $('input[type="file"]', field);
      const drop  = $('.field__drop', field);
      const name  = $('.field__file-name', field);
      if (!input || !drop) return;

      const show = () => {
        if (!name) return;
        name.textContent = input.files.length ? input.files[0].name : '';
        name.hidden = !input.files.length;
      };

      drop.addEventListener('click', () => input.click());
      drop.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); }
      });

      input.addEventListener('change', () => { show(); validateField(input); });

      ['dragenter', 'dragover'].forEach((type) =>
        drop.addEventListener(type, (e) => { e.preventDefault(); drop.classList.add('is-drag'); }));
      ['dragleave', 'drop'].forEach((type) =>
        drop.addEventListener(type, (e) => { e.preventDefault(); drop.classList.remove('is-drag'); }));

      drop.addEventListener('drop', (e) => {
        if (!e.dataTransfer.files.length) return;
        input.files = e.dataTransfer.files;
        show();
        validateField(input);
      });
    });
  }

  /* =====================================================================
   * 15 — Utilities
   * ================================================================== */

  function debounce(fn, wait) {
    let t;
    return function (...args) {
      clearTimeout(t);
      t = setTimeout(() => fn.apply(this, args), wait);
    };
  }

  /* =====================================================================
   * Boot
   * ================================================================== */

  function init() {
    initLenis();
    initTransitions();
    initNav();
    initMenu();
    initMagnetic();
    initGlowCards();
    initScrollProgress();
    initAnchors();
    initHeroCanvas();
    initHeroVideo();
    initCtaCanvas();
    initNavDropdown();
    initTabs();
    initHub();
    initSwitcher();
    initAccordions();
    initFilters();
    initForms();
    initPreloader();

    /* Keep pinned/scrubbed sections honest after late layout shifts. */
    window.addEventListener('load', () => {
      setTimeout(() => { if (window.ATS.anim) window.ATS.anim.refresh(); }, 260);
    });

    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(() => {
        setTimeout(() => { if (window.ATS.anim) window.ATS.anim.refresh(); }, 120);
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
