/* ==========================================================================
   ARNEX SOLUTIONS — Animation system (GSAP + ScrollTrigger)

   Exposes window.ATS.anim. main.js calls init() once the preloader is done and
   Lenis is driving the scroll, so nothing animates against a locked page.
   ========================================================================== */

(function () {
  'use strict';

  window.ATS = window.ATS || {};

  const root    = document.documentElement;
  const reduced = root.classList.contains('reduced-motion');
  const hasGSAP = typeof window.gsap !== 'undefined';

  if (hasGSAP && typeof window.ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
    if (typeof window.ScrollToPlugin !== 'undefined') gsap.registerPlugin(ScrollToPlugin);
    ScrollTrigger.config({ ignoreMobileResize: true });
  }

  const EASE = 'power3.out';
  const isMobile = () => window.matchMedia('(max-width: 767px)').matches;

  /* ---------------------------------------------------------------------
   * Text splitting
   * ------------------------------------------------------------------ */

  /** Wrap every word of `el` (preserving inline markup) in a masked span. */
  function splitWords(el) {
    if (el.dataset.splitDone) return Array.from(el.querySelectorAll('.split-word'));

    const words = [];

    const wrapText = (text, template) => {
      const frag = document.createDocumentFragment();
      const parts = text.split(/(\s+)/);

      parts.forEach((part) => {
        if (part === '') return;
        if (/^\s+$/.test(part)) {
          frag.appendChild(document.createTextNode(' '));
          return;
        }
        const outer = document.createElement('span');
        outer.className = 'split-word';
        outer.style.display = 'inline-block';
        outer.style.overflow = 'hidden';
        outer.style.verticalAlign = 'top';

        const inner = document.createElement('span');
        inner.className = 'split-inner';
        inner.style.display = 'inline-block';
        inner.textContent = part;

        if (template) {
          inner.className += ' ' + template.className;
        }

        outer.appendChild(inner);
        frag.appendChild(outer);
        words.push(outer);
      });

      return frag;
    };

    const walk = (node, template) => {
      Array.from(node.childNodes).forEach((child) => {
        if (child.nodeType === Node.TEXT_NODE) {
          if (!child.textContent.trim()) return;
          node.replaceChild(wrapText(child.textContent, template), child);
        } else if (child.nodeType === Node.ELEMENT_NODE) {
          if (child.tagName === 'BR') return;
          walk(child, child);
          /* Unwrap the original inline element — its class now rides on each word. */
          if (child !== node && child.classList.contains('split-word') === false) {
            const parent = child.parentNode;
            while (child.firstChild) parent.insertBefore(child.firstChild, child);
            parent.removeChild(child);
          }
        }
      });
    };

    walk(el, null);
    el.dataset.splitDone = 'words';
    return words;
  }

  /** Group split words into per-visual-line masked blocks. */
  function splitLines(el) {
    const words = splitWords(el);
    if (el.dataset.splitDone === 'lines') return Array.from(el.querySelectorAll('.split-line'));
    if (!words.length) return [];

    const lines = [];
    let currentTop = null;
    let bucket = null;

    words.forEach((word) => {
      const top = Math.round(word.offsetTop);
      if (currentTop === null || Math.abs(top - currentTop) > 4) {
        currentTop = top;
        bucket = [];
        lines.push(bucket);
      }
      bucket.push(word);
    });

    /* Rebuild: one masked line wrapper per bucket. */
    const frag = document.createDocumentFragment();
    lines.forEach((bucketWords) => {
      const line = document.createElement('span');
      line.className = 'split-line';
      const inner = document.createElement('span');
      inner.className = 'split-inner';

      bucketWords.forEach((word, i) => {
        /* Unwrap the per-word mask; the line mask now does the clipping. */
        const wordInner = word.querySelector('.split-inner');
        if (i > 0) inner.appendChild(document.createTextNode(' '));
        while (wordInner.firstChild) {
          const child = wordInner.firstChild;
          if (wordInner.className.trim() !== 'split-inner') {
            const keep = document.createElement('span');
            keep.className = wordInner.className.replace('split-inner', '').trim();
            keep.appendChild(child);
            inner.appendChild(keep);
          } else {
            inner.appendChild(child);
          }
        }
      });

      line.appendChild(inner);
      frag.appendChild(line);
    });

    el.textContent = '';
    el.appendChild(frag);
    el.dataset.splitDone = 'lines';
    return Array.from(el.querySelectorAll('.split-line'));
  }

  /* ---------------------------------------------------------------------
   * Scroll reveals
   * ------------------------------------------------------------------ */

  function initReveals() {
    if (reduced || !hasGSAP) {
      document.querySelectorAll('[data-reveal], [data-reveal-stagger], [data-split], [data-clip]')
        .forEach((el) => el.classList.add('is-revealed'));
      return;
    }

    /* Split-text headings */
    document.querySelectorAll('[data-split]').forEach((el) => {
      const mode  = el.getAttribute('data-split') || 'lines';
      const parts = mode === 'words' ? splitWords(el) : splitLines(el);
      if (!parts.length) return;

      const inners = parts.map((p) => p.querySelector('.split-inner') || p);
      /* y:0 clears the CSS pre-hide translate — otherwise GSAP treats it as a
         base offset and yPercent stacks on top of it, leaving text clipped. */
      gsap.set(inners, { y: 0, yPercent: 105 });

      ScrollTrigger.create({
        trigger: el,
        start: 'top 88%',
        once: true,
        onEnter: () => {
          el.classList.add('is-revealed');
          gsap.to(inners, {
            yPercent: 0,
            duration: 1.05,
            ease: 'expo.out',
            stagger: 0.075,
            delay: parseFloat(el.getAttribute('data-delay')) || 0,
          });
        },
      });
    });

    /* Simple directional reveals */
    document.querySelectorAll('[data-reveal]').forEach((el) => {
      ScrollTrigger.create({
        trigger: el,
        start: 'top 90%',
        once: true,
        onEnter: () => {
          const delay = parseFloat(el.getAttribute('data-delay')) || 0;
          gsap.to(el, {
            opacity: 1, x: 0, y: 0, scale: 1, filter: 'blur(0px)',
            duration: 1, ease: EASE, delay,
            onStart: () => el.classList.add('is-revealed'),
            clearProps: 'filter',
          });
        },
      });
    });

    /* Staggered groups */
    document.querySelectorAll('[data-reveal-stagger]').forEach((el) => {
      const children = Array.from(el.children);
      if (!children.length) return;
      ScrollTrigger.create({
        trigger: el,
        start: 'top 88%',
        once: true,
        onEnter: () => {
          el.classList.add('is-revealed');
          gsap.to(children, {
            opacity: 1, y: 0,
            duration: 0.95,
            ease: EASE,
            stagger: parseFloat(el.getAttribute('data-stagger')) || 0.08,
          });
        },
      });
    });

    /* Clip-path media reveals */
    document.querySelectorAll('[data-clip]').forEach((el) => {
      ScrollTrigger.create({
        trigger: el,
        start: 'top 88%',
        once: true,
        onEnter: () => {
          gsap.to(el, {
            clipPath: 'inset(0 0 0% 0)',
            duration: 1.25,
            ease: 'expo.out',
            onStart: () => el.classList.add('is-revealed'),
          });
        },
      });
    });
  }

  /* ---------------------------------------------------------------------
   * Counters
   * ------------------------------------------------------------------ */

  function initCounters() {
    document.querySelectorAll('[data-counter]').forEach((el) => {
      const target  = parseFloat(el.getAttribute('data-counter')) || 0;
      const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);

      if (reduced || !hasGSAP) {
        el.textContent = el.getAttribute('data-format') === 'thousands'
          ? target.toLocaleString('en-US')
          : target.toFixed(decimals);
        return;
      }

      const grouped = el.getAttribute('data-format') === 'thousands';
      const render = (n) => (grouped
        ? Math.round(n).toLocaleString('en-US')
        : n.toFixed(decimals));

      const obj = { v: 0 };
      ScrollTrigger.create({
        trigger: el,
        start: 'top 92%',
        once: true,
        onEnter: () => {
          gsap.to(obj, {
            v: target,
            duration: 2.2,
            ease: 'power2.out',
            onUpdate: () => { el.textContent = render(obj.v); },
          });
        },
      });
    });
  }

  /* ---------------------------------------------------------------------
   * Hero cinematic intro
   * ------------------------------------------------------------------ */

  function heroIntro() {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return null;

    const q = gsap.utils.selector(hero);
    const words = hero.querySelectorAll('.hero__title .word');
    const stats = hero.querySelectorAll('.hero__stat');

    if (reduced || !hasGSAP) {
      gsap.set?.([q('.hero__canvas'), q('.hero__eyebrow'),
        q('.hero__actions'), q('.hero__stats'), q('.hero__scroll')],
        { opacity: 1, clearProps: 'transform' });
      gsap.set?.(words, { yPercent: 0, opacity: 1 });
      hero.classList.add('is-ready');
      return null;
    }

    gsap.set(words, { yPercent: 108, opacity: 1 });

    const tl = gsap.timeline({ defaults: { ease: 'expo.out' } });

    /* 1 — the board fades up behind everything */
    tl.to(q('.hero__canvas'), { opacity: 1, duration: 1.6, ease: 'power2.out' }, 0)
      /* 2 — eyebrow */
      .fromTo(q('.hero__eyebrow'), { opacity: 0, y: 22 }, { opacity: 1, y: 0, duration: 1 }, 0.35)
      /* 3 — headline words rise */
      .to(words, { yPercent: 0, duration: 1.35, stagger: 0.085 }, 0.5)
      /* 4 — CTAs */
      .fromTo(q('.hero__actions'), { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 1 }, 1.05)
      /* 5 — the ruled stats deal in left to right */
      .fromTo(q('.hero__stats'), { opacity: 0 }, { opacity: 1, duration: .45 }, 1.12)
      .fromTo(stats, { opacity: 0, y: 26 },
        { opacity: 1, y: 0, duration: 1, stagger: 0.08 }, 1.15)
      .fromTo(q('.hero__scroll'), { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: .9 }, 1.6)
      .add(() => hero.classList.add('is-ready'), 1.4);

    /* Depth parallax on scroll */
    if (!isMobile()) {
      gsap.to(q('.hero__inner'), {
        y: 110, opacity: 0.35, ease: 'none',
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.6 },
      });
    }

    return tl;
  }

  /** Inner-page hero reveal (no canvas sequence). */
  /**
   * The band under the hero is tied to scroll position: it closes onto the
   * hero as you scroll down and opens back up as you scroll up, tracking the
   * wheel rather than playing a fixed animation. At the top of the page the
   * wave-shaped gap between the two sections is fully open.
   *
   * CSS parks the band docked (pulled up by one curve-height, both waves
   * coincident); this offsets it back down by the remaining progress.
   *
   * Driven by onUpdate rather than a scrub tween so nothing writes to the
   * element behind our back: the transform has to be REMOVED once the band is
   * home, not merely set to zero. A transformed ancestor becomes the
   * containing block for position:sticky descendants and clamps their pin
   * travel — .cap__aside loses 100px of its 180px that way. A scrub tween
   * would keep re-applying translate(0,0) after any attempt to clear it.
   */
  function dockRise() {
    const phero = document.querySelector('[data-phero]');
    if (!phero || reduced || !hasGSAP) return;

    const dock = phero.nextElementSibling;
    if (!dock) return;

    let curve = 0;
    const measure = () => {
      curve = parseFloat(getComputedStyle(dock, '::before').height) || 0;
    };
    measure();
    if (!curve) return;

    /* Cached rather than measured per frame — onUpdate runs on every scroll
       tick, and getComputedStyle forces layout. */
    const place = (self) => {
      const y = Math.max(0, curve * (1 - self.progress));
      if (y < 0.5) gsap.set(dock, { clearProps: 'transform' });
      else gsap.set(dock, { y });
    };

    ScrollTrigger.create({
      /* Explicit scroll positions: the hero's top sits at scroll 0, so any
         'top top...' start would resolve to <= 0 and never open a range. */
      start: 0,
      end: () => Math.round(curve * 2),
      invalidateOnRefresh: true,
      onRefresh: (self) => { measure(); place(self); },
      onUpdate: place,
      onLeave: place,
      onLeaveBack: place,
      onEnterBack: place,
    });
  }

  function pheroIntro() {
    const phero = document.querySelector('[data-phero]');
    if (!phero || !hasGSAP) return;

    const lines = phero.querySelectorAll('.phero__title .line > span, .phero__title .split-inner');
    const rest  = phero.querySelectorAll('[data-phero-item]');

    if (reduced) {
      gsap.set([lines, rest], { opacity: 1, y: 0, yPercent: 0 });
      return;
    }

    gsap.timeline({ defaults: { ease: 'expo.out' } })
      .fromTo(phero.querySelectorAll('[data-phero-eyebrow]'), { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: .9 }, 0.1)
      .fromTo(lines, { yPercent: 108 }, { yPercent: 0, duration: 1.25, stagger: 0.09 }, 0.2)
      .fromTo(rest, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 1, stagger: 0.09 }, 0.6);
  }

  /* ---------------------------------------------------------------------
   * Capability rail — pinned horizontal scroll
   * ------------------------------------------------------------------ */

  function railScroll() {
    const section = document.querySelector('[data-rail]');
    if (!section || !hasGSAP) return;

    const track = section.querySelector('.rail__track');
    const fill  = section.querySelector('.rail__progress-fill');
    if (!track) return;

    const mm = gsap.matchMedia();

    mm.add('(min-width: 1024px) and (prefers-reduced-motion: no-preference)', () => {
      const distance = () => Math.max(0, track.scrollWidth - window.innerWidth + 80);

      const tween = gsap.to(track, {
        x: () => -distance(),
        ease: 'none',
        scrollTrigger: {
          trigger: section,
          start: 'top top',
          end: () => '+=' + (distance() + window.innerHeight * 0.4),
          pin: true,
          scrub: 0.8,
          anticipatePin: 1,
          invalidateOnRefresh: true,
          onUpdate: (self) => { if (fill) gsap.set(fill, { scaleX: self.progress }); },
        },
      });

      return () => {
        tween.scrollTrigger && tween.scrollTrigger.kill();
        tween.kill();
        gsap.set(track, { x: 0 });
      };
    });
  }

  /* ---------------------------------------------------------------------
   * Core values — scroll-driven story with a building circular system
   * ------------------------------------------------------------------ */

  function valuesStory() {
    const section = document.querySelector('[data-story]');
    if (!section || !hasGSAP) return;

    const steps  = section.querySelectorAll('.story__step');
    const arc    = section.querySelector('.story__ring-fg');
    const points = section.querySelectorAll('.story__point');
    const value  = section.querySelector('[data-story-count]');
    if (!steps.length) return;

    if (arc) {
      const len = arc.getTotalLength();
      gsap.set(arc, { strokeDasharray: len, strokeDashoffset: reduced ? 0 : len });
    }
    if (!reduced) gsap.set(points, { opacity: 0.2 });

    steps.forEach((step, i) => {
      ScrollTrigger.create({
        trigger: step,
        start: 'top 72%',
        end: 'bottom 42%',
        onEnter:     () => activate(i),
        onEnterBack: () => activate(i),
      });
    });

    function activate(index) {
      steps.forEach((s, i) => s.classList.toggle('is-active', i === index));
      if (value) value.textContent = String(index + 1).padStart(2, '0');
      if (reduced || !arc) return;

      const len = arc.getTotalLength();
      gsap.to(arc, {
        strokeDashoffset: len - (len * (index + 1)) / steps.length,
        duration: 1,
        ease: 'power3.out',
      });

      points.forEach((p, i) => {
        gsap.to(p, { opacity: i <= index ? 1 : 0.2, duration: .6, ease: EASE });
        const c = p.querySelector('circle');
        if (c) gsap.to(c, { attr: { r: i <= index ? 7 : 4 }, duration: .55, ease: 'back.out(2)' });
      });
    }

    activate(0);
  }

  /* ---------------------------------------------------------------------
   * Who we are — SVG node network draws on scroll
   * ------------------------------------------------------------------ */

  function nodeNetwork() {
    const net = document.querySelector('[data-nodenet]');
    if (!net || !hasGSAP) return;

    const lines = net.querySelectorAll('.node-net__line');
    const nodes = net.querySelectorAll('.node');

    lines.forEach((line) => {
      const len = line.getTotalLength();
      gsap.set(line, { strokeDasharray: len, strokeDashoffset: reduced ? 0 : len });
    });

    if (reduced) return;
    gsap.set(nodes, { opacity: 0, scale: 0.6 });

    ScrollTrigger.create({
      trigger: net,
      start: 'top 78%',
      once: true,
      onEnter: () => {
        gsap.timeline()
          .to(nodes, { opacity: 1, scale: 1, duration: .9, ease: 'back.out(1.7)', stagger: 0.08 })
          .to(lines, { strokeDashoffset: 0, duration: 1.5, ease: 'power2.inOut', stagger: 0.09 }, 0.25);
      },
    });
  }

  /* ---------------------------------------------------------------------
   * Process rail (capability processes)
   * ------------------------------------------------------------------ */

  function processRail() {
    const process = document.querySelector('[data-process]');
    if (!process || !hasGSAP) return;

    const fill  = process.querySelector('.process__rail-fill');
    const steps = process.querySelectorAll('.process__step');

    if (fill && !reduced) {
      gsap.to(fill, {
        scaleY: 1,
        ease: 'none',
        scrollTrigger: {
          trigger: process,
          start: 'top 65%',
          end: 'bottom 75%',
          scrub: 0.5,
        },
      });
    } else if (fill) {
      gsap.set(fill, { scaleY: 1 });
    }

    steps.forEach((step) => {
      ScrollTrigger.create({
        trigger: step,
        start: 'top 78%',
        end: 'bottom 40%',
        onToggle: (self) => step.classList.toggle('is-active', self.isActive),
      });
    });
  }

  /* ---------------------------------------------------------------------
   * About — story mosaic drifting at three different depths
   * ------------------------------------------------------------------ */

  function aboutMosaic() {
    const mosaic = document.querySelector('[data-mosaic]');
    if (!mosaic || !hasGSAP) return;

    const layers = mosaic.querySelectorAll('[data-depth]');
    if (!layers.length || reduced) return;

    const mm = gsap.matchMedia();

    /* Depth only reads on a tall enough viewport — on phones the sheet and
       the counter sit too close for the offsets to be anything but noise. */
    mm.add('(min-width: 768px)', () => {
      const tweens = Array.from(layers).map((layer) => {
        const depth = parseFloat(layer.getAttribute('data-depth')) || 0;
        return gsap.fromTo(layer,
          { yPercent: -depth * 10 },
          {
            yPercent: depth * 10,
            rotate: 0,
            ease: 'none',
            scrollTrigger: {
              trigger: mosaic,
              start: 'top bottom',
              end: 'bottom top',
              scrub: 0.9,
            },
          });
      });

      return () => tweens.forEach((t) => {
        t.scrollTrigger && t.scrollTrigger.kill();
        t.kill();
      });
    });
  }

  /* ---------------------------------------------------------------------
   * About — capability deck: sticky cards that peel as the next arrives
   * ------------------------------------------------------------------ */

  function capabilityDeck() {
    const deck = document.querySelector('[data-deck]');
    if (!deck || !hasGSAP) return;

    const cards = deck.querySelectorAll('[data-deck-card]');
    if (cards.length < 2 || reduced) return;

    const mm = gsap.matchMedia();

    /* Below 1024px the cards are static (see responsive.css), so the peel
       would animate elements that never overlap. */
    mm.add('(min-width: 1025px)', () => {
      const tweens = [];

      cards.forEach((card, i) => {
        if (i === cards.length - 1) return;

        /* Fades hard: four stacked cards at 0.45 would pile their headings on
           top of each other and read as a rendering fault, not a stack. */
        tweens.push(gsap.to(card, {
          scale: 0.9,
          opacity: 0.22,
          filter: 'blur(3px)',
          ease: 'none',
          scrollTrigger: {
            trigger: cards[i + 1],
            start: 'top 88%',
            end: 'top 38%',
            scrub: 0.6,
          },
        }));
      });

      return () => {
        tweens.forEach((t) => {
          t.scrollTrigger && t.scrollTrigger.kill();
          t.kill();
        });
        gsap.set(cards, { clearProps: 'scale,opacity,filter' });
      };
    });
  }

  /* ---------------------------------------------------------------------
   * About — showreel: process steps cross-fade the sticky plate
   * ------------------------------------------------------------------ */

  function showreel() {
    const reel = document.querySelector('[data-showreel]');
    if (!reel || !hasGSAP) return;

    const plates = reel.querySelectorAll('[data-showreel-plate]');
    const steps  = reel.querySelectorAll('.process__step');
    const num    = reel.querySelector('[data-showreel-step]');
    const label  = reel.querySelector('[data-showreel-label]');
    if (!plates.length || !steps.length) return;

    const titles = Array.from(steps).map((s) => {
      const t = s.querySelector('.process__title');
      return t ? t.textContent.trim() : '';
    });

    if (reduced) {
      gsap.set(plates[0], { opacity: 1 });
      return;
    }

    gsap.set(plates, { opacity: 0, scale: 1.05 });
    gsap.set(plates[0], { opacity: 1, scale: 1 });

    let current = 0;

    steps.forEach((step, i) => {
      ScrollTrigger.create({
        trigger: step,
        start: 'top 68%',
        end: 'bottom 42%',
        onEnter:     () => show(i),
        onEnterBack: () => show(i),
      });
    });

    function show(index) {
      if (index === current) return;
      current = index;

      plates.forEach((plate, i) => {
        gsap.to(plate, {
          opacity: i === index ? 1 : 0,
          scale:   i === index ? 1 : 1.05,
          duration: 0.75,
          ease: EASE,
        });
      });

      if (num)   num.textContent = String(index + 1).padStart(2, '0');
      if (label) label.textContent = titles[index];
    }
  }

  /* ---------------------------------------------------------------------
   * Pointer-driven 3D tilt on cards
   * ------------------------------------------------------------------ */

  function tiltCards() {
    if (reduced || !hasGSAP) return;
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    document.querySelectorAll('[data-tilt]').forEach((card) => {
      const max = parseFloat(card.getAttribute('data-tilt')) || 7;

      const rotX = gsap.quickTo(card, 'rotationX', { duration: 0.5, ease: 'power3.out' });
      const rotY = gsap.quickTo(card, 'rotationY', { duration: 0.5, ease: 'power3.out' });

      card.addEventListener('pointerenter', () => {
        gsap.to(card, { y: -5, z: 26, duration: 0.5, ease: EASE });
      });

      card.addEventListener('pointermove', (event) => {
        const r = card.getBoundingClientRect();
        rotY(((event.clientX - r.left) / r.width - 0.5) * 2 * max);
        rotX(((event.clientY - r.top) / r.height - 0.5) * -2 * max);
      });

      card.addEventListener('pointerleave', () => {
        rotX(0);
        rotY(0);
        gsap.to(card, { y: 0, z: 0, duration: 0.7, ease: 'power3.out' });
      });
    });
  }

  /* ---------------------------------------------------------------------
   * Generic parallax + section ambience
   * ------------------------------------------------------------------ */

  function parallax() {
    if (reduced || !hasGSAP || isMobile()) return;

    document.querySelectorAll('[data-parallax]').forEach((el) => {
      const speed = parseFloat(el.getAttribute('data-parallax')) || 0.15;
      gsap.to(el, {
        yPercent: speed * 100,
        ease: 'none',
        scrollTrigger: { trigger: el.parentElement || el, start: 'top bottom', end: 'bottom top', scrub: 0.7 },
      });
    });

    const wordmark = document.querySelector('[data-footer-wordmark]');
    if (wordmark) {
      gsap.fromTo(wordmark, { xPercent: -6 }, {
        xPercent: 6, ease: 'none',
        scrollTrigger: { trigger: wordmark.parentElement, start: 'top bottom', end: 'bottom top', scrub: 0.8 },
      });
    }
  }

  /* ---------------------------------------------------------------------
   * Public API
   * ------------------------------------------------------------------ */

  window.ATS.anim = {
    splitWords,
    splitLines,
    heroIntro,
    init() {
      if (!hasGSAP) {
        document.querySelectorAll('[data-reveal], [data-reveal-stagger], [data-split], [data-clip]')
          .forEach((el) => el.classList.add('is-revealed'));
        return;
      }
      pheroIntro();
      dockRise();
      initReveals();
      initCounters();
      railScroll();
      valuesStory();
      nodeNetwork();
      processRail();
      aboutMosaic();
      capabilityDeck();
      showreel();
      tiltCards();
      parallax();
      ScrollTrigger.refresh();
    },
    refresh() { if (hasGSAP && window.ScrollTrigger) ScrollTrigger.refresh(); },
  };
})();
