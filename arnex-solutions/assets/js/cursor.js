/* ==========================================================================
   AGILE TECH SOLUTIONS — Custom cursor
   A glowing dot that trails the pointer, plus a lagging ring that expands and
   labels itself over interactive elements. Desktop + fine pointer only.
   ========================================================================== */

(function () {
  'use strict';

  window.ATS = window.ATS || {};

  const root = document.documentElement;
  const enabled =
    root.classList.contains('has-cursor') &&
    !root.classList.contains('reduced-motion');

  if (!enabled) {
    window.ATS.cursor = { refresh() {}, enabled: false };
    return;
  }

  const el = document.getElementById('cursor');
  if (!el) return;

  const dot   = el.querySelector('.cursor__dot');
  const ring  = el.querySelector('.cursor__ring');
  const label = el.querySelector('.cursor__label');

  const pointer = { x: window.innerWidth / 2, y: window.innerHeight / 2 };
  const fast    = { x: pointer.x, y: pointer.y };
  const slow    = { x: pointer.x, y: pointer.y };

  let visible = false;
  let rafId   = null;

  /* Selectors that automatically get a cursor treatment. */
  const INTERACTIVE = 'a, button, [data-cursor], input, textarea, select, summary, [role="button"]';

  const DEFAULT_LABELS = {
    A: 'Open',
    BUTTON: 'Click',
    INPUT: 'Type',
    TEXTAREA: 'Type',
    SELECT: 'Select',
  };

  function onMove(e) {
    pointer.x = e.clientX;
    pointer.y = e.clientY;

    if (!visible) {
      visible = true;
      fast.x = slow.x = pointer.x;
      fast.y = slow.y = pointer.y;
      el.classList.remove('is-hidden');
    }
  }

  function render() {
    /* Two different lerp rates give the ring its trailing, magnetic feel. */
    fast.x += (pointer.x - fast.x) * 0.32;
    fast.y += (pointer.y - fast.y) * 0.32;
    slow.x += (pointer.x - slow.x) * 0.16;
    slow.y += (pointer.y - slow.y) * 0.16;

    dot.style.transform  = `translate3d(${fast.x}px, ${fast.y}px, 0)`;
    ring.style.transform = `translate3d(${slow.x}px, ${slow.y}px, 0)`;

    rafId = requestAnimationFrame(render);
  }

  function setHover(target) {
    const text =
      target.getAttribute('data-cursor') ||
      DEFAULT_LABELS[target.tagName] ||
      'Open';

    label.textContent = text;
    el.classList.add('is-hover');
  }

  function clearHover() {
    el.classList.remove('is-hover');
  }

  /* Delegated hover detection survives DOM changes without re-binding. */
  document.addEventListener('pointerover', (e) => {
    const target = e.target.closest(INTERACTIVE);
    if (target && !target.hasAttribute('data-cursor-ignore')) setHover(target);
  });

  document.addEventListener('pointerout', (e) => {
    const target = e.target.closest(INTERACTIVE);
    if (!target) return;
    const next = e.relatedTarget;
    if (next && next.closest && next.closest(INTERACTIVE) === target) return;
    clearHover();
  });

  document.addEventListener('pointermove', onMove, { passive: true });
  document.addEventListener('pointerdown', () => el.classList.add('is-down'));
  document.addEventListener('pointerup',   () => el.classList.remove('is-down'));

  document.addEventListener('mouseleave', () => {
    el.classList.add('is-hidden');
    visible = false;
  });
  document.addEventListener('mouseenter', () => el.classList.remove('is-hidden'));

  window.addEventListener('blur', () => el.classList.add('is-hidden'));

  /* Pause the loop when the tab is hidden. */
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      cancelAnimationFrame(rafId);
      rafId = null;
    } else if (!rafId) {
      rafId = requestAnimationFrame(render);
    }
  });

  el.classList.add('is-hidden');
  rafId = requestAnimationFrame(render);

  window.ATS.cursor = {
    enabled: true,
    hide()  { el.classList.add('is-hidden'); },
    show()  { el.classList.remove('is-hidden'); },
    reset() { clearHover(); },
  };
})();
