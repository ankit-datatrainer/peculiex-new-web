/**
 * Rank Metric Media: motion and interaction for the public site.
 *
 * GSAP + ScrollTrigger drive scroll work, SplitText the headlines, Lenis the
 * smooth scroll, three.js (loaded on demand) the hero. Everything is an
 * enhancement: with scripts off or reduced motion on, all content is visible.
 *
 * Hooks used in the Blade views:
 *   data-split[="hero|chars"]  headline reveal      data-reveal[="fade|left|right|clip"]
 *   data-stagger               children in turn     data-count / data-stat   counters
 *   data-marquee="left|right"  endless ticker       data-parallax / data-parallax-img
 *   data-magnetic, data-tilt, data-cursor           pointer effects
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger, SplitText);
gsap.defaults({ ease: 'expo.out', duration: 1 });

const root = document.documentElement;
const $ = (s, c = document) => c.querySelector(s);
const $$ = (s, c = document) => [...c.querySelectorAll(s)];
const REDUCED = matchMedia('(prefers-reduced-motion: reduce)').matches;
const HOVER = matchMedia('(hover: hover) and (pointer: fine)').matches;
const desktop = matchMedia('(min-width: 1041px)');
let lenis = null;

/** Run one feature at a time so a fault in one can never take the page down. */
const safe = (name, fn) => { try { return fn(); } catch (e) { console.error(`[site] ${name}`, e); } };

/* ---------------------------- smooth scroll ---------------------------- */
function initScroll() {
  if (REDUCED) return;
  lenis = new Lenis({ lerp: 0.115, anchors: false });
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add((t) => lenis.raf(t * 1000));
  gsap.ticker.lagSmoothing(0);
}
const scrollTo = (target) => {
  if (lenis) lenis.scrollTo(target, { duration: 1.3 });
  else if (target === 0) window.scrollTo(0, 0);
  else target.scrollIntoView();
};
function initAnchors() {
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href*="#"]');
    if (!a || a.origin !== location.origin || a.pathname !== location.pathname || a.hash.length < 2) return;
    const target = document.getElementById(decodeURIComponent(a.hash.slice(1)));
    if (!target) return;
    e.preventDefault();
    history.pushState(null, '', a.hash);
    closeMenu();
    scrollTo(target);
    if (!target.matches('a, button, input')) target.setAttribute('tabindex', '-1');
    target.focus({ preventScroll: true });
  });
}

/* ------------------------------ navigation ------------------------------ */
let closeMenu = () => {};
function initNav() {
  const nav = $('#navbar'), toggle = $('#menu-toggle'), menu = $('#mobile-menu'), has = $('.has-mega');
  const progress = $('.scroll-progress'), top = $('#back-to-top');
  let last = 0;
  const onScroll = () => {
    const y = window.scrollY, max = root.scrollHeight - innerHeight, p = max > 0 ? Math.min(1, y / max) : 0;
    nav?.classList.toggle('is-stuck', y > 60);
    if (Math.abs(y - last) > 6) {
      nav?.classList.toggle('is-hidden', y > last && y > 700 && !root.classList.contains('menu-open') && !has?.classList.contains('is-open'));
      last = y;
    }
    if (progress) progress.style.transform = `scaleX(${p})`;
    if (top) { top.classList.toggle('is-on', y > 700); top.style.setProperty('--p', p); }
  };
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  top?.addEventListener('click', () => scrollTo(0));
  nav?.addEventListener('focusin', () => nav.classList.remove('is-hidden'));

  // Mobile menu
  const set = (open) => {
    root.classList.toggle('menu-open', open);
    toggle?.setAttribute('aria-expanded', open);
    toggle?.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    if (menu) menu.inert = !open;
    open ? lenis?.stop() : lenis?.start();
    if (open && !REDUCED) gsap.fromTo($$('nav > *', menu), { y: 44, opacity: 0 }, { y: 0, opacity: 1, stagger: 0.05, delay: 0.12, duration: 0.8, clearProps: 'all' });
  };
  closeMenu = () => root.classList.contains('menu-open') && set(false);
  toggle?.addEventListener('click', () => set(!root.classList.contains('menu-open')));
  desktop.addEventListener('change', closeMenu);

  // Mega menu: hover and keyboard. A click still opens the services page.
  if (has) {
    const link = $('a', has); let t;
    const open = (v) => { clearTimeout(t); has.classList.toggle('is-open', v); link.setAttribute('aria-expanded', v); };
    has.addEventListener('pointerenter', (e) => e.pointerType === 'mouse' && open(true));
    has.addEventListener('pointerleave', () => { t = setTimeout(() => open(false), 160); });
    has.addEventListener('focusin', () => open(true));
    has.addEventListener('focusout', (e) => !has.contains(e.relatedTarget) && open(false));
    addEventListener('keydown', (e) => { if (e.key === 'Escape') { open(false); closeMenu(); } });
  }
}

function initTheme() {
  $$('[data-theme-toggle]').forEach((b) => b.addEventListener('click', () => {
    const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
    const apply = () => { root.dataset.theme = next; };
    document.startViewTransition && !REDUCED ? document.startViewTransition(apply) : apply();
    try { localStorage.setItem('theme', next); } catch (_) {}
  }));
}

/* -------------------------------- loader -------------------------------- */
function runLoader() {
  const loader = $('#loader');
  if (!loader || REDUCED) { loader?.remove(); return Promise.resolve(); }
  try { sessionStorage.setItem('rmm-loaded', '1'); } catch (_) {}
  return new Promise((resolve) => {
    gsap.timeline({ defaults: { ease: 'power3.inOut' } })
      .from('.loader .mark__b1, .loader .mark__b2', { scaleY: 0, stagger: 0.12, duration: 0.5 })
      .from('.loader .mark__r', { clipPath: 'inset(100% 0 0 0)', duration: 0.6 }, 0.15)
      .from('.loader p, .loader small', { y: 18, opacity: 0, stagger: 0.07, duration: 0.45 }, 0.2)
      .to('.loader__bar i', { scaleX: 1, duration: 0.85 }, 0.1)
      .add(resolve, '+=0.05')
      .to(loader, { clipPath: 'inset(0 0 100% 0)', duration: 0.8, ease: 'expo.inOut' }, '<')
      .set(loader, { display: 'none' });
    setTimeout(resolve, 2500);
  });
}

/* ------------------------------ headlines ------------------------------ */
function initHeadlines() {
  $$('[data-split]').forEach((el) => {
    const mode = el.dataset.split;
    if (mode === 'chars') {
      SplitText.create(el, { type: 'chars', mask: 'chars', autoSplit: true, onSplit: (s) => gsap.from(s.chars, { yPercent: 110, rotate: 8, stagger: 0.035, duration: 1.1, scrollTrigger: { trigger: el, start: 'top 92%', once: true } }) });
      return;
    }
    // Lines rise out of a mask. Extra bottom room keeps descenders unclipped.
    SplitText.create(el, {
      type: 'lines', mask: 'lines', autoSplit: true, linesClass: 'split-line',
      onSplit: (s) => {
        s.masks.forEach((m) => { m.style.paddingBottom = '.14em'; m.style.marginBottom = '-.14em'; });
        return gsap.from(s.lines, mode === 'hero'
          ? { yPercent: 118, stagger: 0.09, duration: 1.25, delay: 0.1 }
          : { yPercent: 118, stagger: 0.09, duration: 1.15, scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
      },
    });
  });
  gsap.fromTo('[data-hero]', { y: 30, opacity: 0 }, { y: 0, opacity: 1, stagger: 0.1, duration: 1.1, delay: 0.3, clearProps: 'transform' });
}

/* -------------------------------- reveals ------------------------------- */
function initReveals() {
  const from = { '': { y: 40 }, fade: {}, left: { x: -40 }, right: { x: 40 }, clip: { clipPath: 'inset(100% 0 0 0 round 14px)' } };
  $$('[data-reveal]').forEach((el) => {
    const kind = el.dataset.reveal in from ? el.dataset.reveal : '';
    if (kind === 'clip') {
      gsap.set(el, { opacity: 1 });
      // The clipped box has no visible area, so watch the untouched parent.
      gsap.fromTo(el, from.clip, { clipPath: 'inset(0% 0 0 0 round 14px)', duration: 1.4, ease: 'expo.inOut', clearProps: 'clipPath', scrollTrigger: { trigger: el, start: 'top 86%', once: true } });
      return;
    }
    gsap.fromTo(el, { ...from[kind], opacity: 0 }, { x: 0, y: 0, opacity: 1, duration: 1.1, clearProps: 'transform', scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
  });
  $$('[data-stagger]').forEach((group) => {
    const kids = [...group.children];
    gsap.set(kids, { y: 54, opacity: 0 });
    ScrollTrigger.batch(kids, { start: 'top 92%', once: true, onEnter: (b) => gsap.to(b, { y: 0, opacity: 1, stagger: 0.09, duration: 1.05, clearProps: 'transform' }) });
  });
  $$('[data-frame]').forEach((el) => gsap.fromTo(el, { '--draw': 0 }, { '--draw': 1, duration: 1.4, ease: 'expo.inOut', scrollTrigger: { trigger: el, start: 'top 82%', once: true } }));
}

function initCircuits() {
  $$('.circuit').forEach((svg) => {
    const trigger = svg.parentElement;
    gsap.timeline({ scrollTrigger: { trigger, start: 'top 82%', once: true } })
      .from($$('path', svg), { strokeDashoffset: 1, duration: 2.2, stagger: 0.12, ease: 'power2.inOut' })
      .from($$('circle', svg), { scale: 0, transformOrigin: '50% 50%', stagger: 0.1, duration: 0.6, ease: 'back.out(3)' }, 0.9);
  });
}

function initCounters() {
  $$('[data-stat]').forEach((card) => {
    const el = $('[data-count]', card);
    const to = parseFloat(el.dataset.count), d = +(el.dataset.decimals || 0), o = { v: 0 };
    el.textContent = (0).toFixed(d);
    gsap.timeline({ scrollTrigger: { trigger: card, start: 'top 90%', once: true } })
      .to(o, { v: to, duration: 2, ease: 'power3.out', onUpdate: () => { el.textContent = o.v.toFixed(d); } })
      .fromTo(card, { '--draw': 0 }, { '--draw': 1, duration: 1.6, ease: 'expo.inOut' }, 0);
  });
}

/* -------------------- tickers: speed follows the scroll ------------------ */
function initMarquees() {
  $$('[data-marquee]').forEach((el) => {
    const track = $('.marquee__track', el), first = track?.firstElementChild;
    if (!first) return;
    if (REDUCED) return;
    const sign = el.dataset.marquee === 'right' ? 1 : -1;
    const speed = el.classList.contains('marquee') ? 70 : 42;
    let w = first.offsetWidth, x = sign > 0 ? -w : 0, on = false, hover = 1;
    new ResizeObserver(() => { w = first.offsetWidth; }).observe(first);
    new IntersectionObserver(([e]) => { on = e.isIntersecting; }).observe(el);
    if (HOVER && !el.classList.contains('marquee')) {
      el.addEventListener('pointerenter', () => { hover = 0.12; });
      el.addEventListener('pointerleave', () => { hover = 1; });
    }
    el.addEventListener('focusin', () => { hover = 0; });
    el.addEventListener('focusout', () => { hover = 1; });
    let ease = 1;
    gsap.ticker.add((_, dt) => {
      if (!on || !w) return;
      ease += (hover - ease) * 0.08;
      const boost = 1 + Math.min(5, Math.abs(lenis?.velocity || 0) * 0.09);
      x = gsap.utils.wrap(-w, 0, x + sign * speed * boost * ease * Math.min(dt, 50) / 1000);
      track.style.transform = `translate3d(${x}px,0,0)`;
    });
  });
}

/* ---------------------------- parallax images ---------------------------- */
function initParallax() {
  $$('[data-parallax]').forEach((el) => gsap.fromTo(el, { yPercent: 0 }, { yPercent: +el.dataset.parallax / 2, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top top', end: 'bottom top', scrub: true } }));
  $$('[data-parallax-img]').forEach((img) => gsap.fromTo(img, { scale: 1.16, yPercent: -5 }, { yPercent: 5, scale: 1.16, ease: 'none', scrollTrigger: { trigger: img.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } }));
}

/* ---------------------- pinned horizontal gallery ------------------------ */
function initGallery() {
  const wrap = $('[data-hgallery]');
  if (!wrap) return;
  const track = $('.hgallery__track', wrap), bar = $('.hgallery__bar i'), section = wrap.closest('.section');
  const native = () => { const m = wrap.scrollWidth - wrap.clientWidth; if (m > 0) gsap.set(bar, { scaleX: Math.max(0.06, wrap.scrollLeft / m) }); };
  wrap.addEventListener('scroll', native, { passive: true });
  if (REDUCED) return;
  gsap.matchMedia().add('(min-width: 1041px) and (min-height: 620px)', () => {
    wrap.classList.add('is-pinned');
    wrap.scrollLeft = 0;
    const dist = () => Math.max(0, track.scrollWidth - innerWidth);
    const tween = gsap.to(track, {
      x: () => -dist(), ease: 'none',
      scrollTrigger: {
        trigger: section, start: () => `top+=${Math.max(0, section.offsetHeight - innerHeight)} top`, end: () => `+=${dist()}`,
        pin: true, scrub: 0.6, invalidateOnRefresh: true, anticipatePin: 1,
        onUpdate: (s) => gsap.set(bar, { scaleX: Math.max(0.06, s.progress) }),
      },
    });
    $$('.project-card__media img', track).forEach((img) => gsap.fromTo(img, { objectPosition: '30% 50%' }, { objectPosition: '70% 50%', ease: 'none', scrollTrigger: { trigger: img, containerAnimation: tween, start: 'left right', end: 'right left', scrub: true } }));
    // Tabbing to a card brings it into view while pinned.
    const onFocus = (e) => {
      const st = tween.scrollTrigger, card = e.target.closest('.project-card');
      if (!card || !dist()) return;
      const p = gsap.utils.clamp(0, 1, (card.offsetLeft - (innerWidth - card.offsetWidth) / 2) / dist());
      (lenis ? lenis.scrollTo(st.start + p * (st.end - st.start), { immediate: true }) : window.scrollTo(0, st.start + p * (st.end - st.start)));
    };
    track.addEventListener('focusin', onFocus);
    return () => { wrap.classList.remove('is-pinned'); track.removeEventListener('focusin', onFocus); gsap.set(track, { clearProps: 'transform' }); };
  });
}

function initProcess() {
  $$('[data-process]').forEach((stage) => {
    gsap.fromTo($('.process__draw', stage), { '--off': 1 }, { '--off': 0, ease: 'none', scrollTrigger: { trigger: stage, start: 'top 80%', end: 'top 25%', scrub: 0.5 } });
    gsap.fromTo($$('.process-card', stage), { y: 90, opacity: 0, rotateX: -22, transformPerspective: 900, transformOrigin: '50% 0%' }, { y: 0, opacity: 1, rotateX: 0, stagger: 0.16, duration: 1.2, clearProps: 'transform', scrollTrigger: { trigger: stage, start: 'top 78%', once: true } });
  });
}

function initScrubText() {
  $$('[data-scrub-text]').forEach((el) => SplitText.create(el, { type: 'words', autoSplit: true, onSplit: (s) => gsap.fromTo(s.words, { opacity: 0.16 }, { opacity: 1, stagger: 0.1, ease: 'none', scrollTrigger: { trigger: el, start: 'top 84%', end: 'bottom 48%', scrub: 0.4 } }) }));
}

function initCharts() {
  $$('.chart').forEach((c) => {
    const tl = gsap.timeline({ scrollTrigger: { trigger: c, start: 'top 80%', once: true } });
    if (c.dataset.chartType === 'bar') tl.from($$('.chart__bar', c), { scaleY: 0, stagger: 0.12, duration: 1.2 });
    else tl.from($$('.chart__line', c), { strokeDashoffset: 1, duration: 1.8, ease: 'power2.inOut' }).from($$('.chart__dot', c), { scale: 0, transformOrigin: '50% 50%', stagger: 0.18, duration: 0.5, ease: 'back.out(3)' }, 0.2);
    tl.from($$('.chart__value', c), { opacity: 0, y: 10, stagger: 0.12, duration: 0.6 }, 0.5);
  });
}

/* ----------------------------- pointer effects --------------------------- */
function initPointer() {
  if (!HOVER || REDUCED) return;
  $$('[data-magnetic]').forEach((el) => {
    const x = gsap.quickTo(el, 'x', { duration: 0.6, ease: 'elastic.out(1, .45)' }), y = gsap.quickTo(el, 'y', { duration: 0.6, ease: 'elastic.out(1, .45)' });
    el.addEventListener('pointermove', (e) => { const r = el.getBoundingClientRect(); x((e.clientX - r.left - r.width / 2) * 0.22); y((e.clientY - r.top - r.height / 2) * 0.32); });
    el.addEventListener('pointerleave', () => { x(0); y(0); });
  });
  $$('[data-tilt]').forEach((el) => {
    gsap.set(el, { transformPerspective: 1000 });
    const rx = gsap.quickTo(el, 'rotationX', { duration: 0.7, ease: 'power3' }), ry = gsap.quickTo(el, 'rotationY', { duration: 0.7, ease: 'power3' });
    el.addEventListener('pointermove', (e) => { const r = el.getBoundingClientRect(); ry(((e.clientX - r.left) / r.width - 0.5) * 6); rx(((e.clientY - r.top) / r.height - 0.5) * -6); });
    el.addEventListener('pointerleave', () => { rx(0); ry(0); });
  });
  const tag = $('.cursor-tag'), label = $('.cursor-tag span');
  if (tag) {
    const x = gsap.quickTo(tag, 'x', { duration: 0.35, ease: 'power3' }), y = gsap.quickTo(tag, 'y', { duration: 0.35, ease: 'power3' });
    addEventListener('pointermove', (e) => {
      x(e.clientX); y(e.clientY);
      const host = e.target.closest?.('[data-cursor]');
      if (host) label.textContent = host.dataset.cursor;
      tag.classList.toggle('is-on', !!host);
    }, { passive: true });
  }
}

/* --------------------------- testimonial slider --------------------------- */
function initSliders() {
  $$('[data-slider]').forEach((root_) => {
    const view = $('.slider__viewport', root_), track = $('.slider__track', root_), cards = [...track.children], dots = $('.slider__dots', root_);
    let i = 0, timer;
    const per = () => Math.max(1, Math.round((view.clientWidth) / (cards[0].offsetWidth + 22)));
    const last = () => Math.max(0, cards.length - per());
    const at = (n) => -Math.min(cards[n].offsetLeft - cards[0].offsetLeft, Math.max(0, track.scrollWidth - track.clientWidth));
    const go = (n, animate = true) => {
      i = gsap.utils.wrap(0, last() + 1, n);
      gsap.to(track, { x: at(i), duration: animate && !REDUCED ? 0.9 : 0, overwrite: true });
      [...dots.children].forEach((d, k) => { d.hidden = k > last(); d.classList.toggle('is-active', k === i); d.setAttribute('aria-current', k === i); });
    };
    cards.forEach((_, k) => { const b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', `Testimonial ${k + 1}`); b.addEventListener('click', () => { stop(); go(k); }); dots.append(b); });
    const stop = () => clearInterval(timer);
    const start = () => { stop(); if (!REDUCED) timer = setInterval(() => go(i + 1), 5200); };
    $('[data-prev]', root_).addEventListener('click', () => { stop(); go(i - 1); });
    $('[data-next]', root_).addEventListener('click', () => { stop(); go(i + 1); });
    view.addEventListener('keydown', (e) => { if (e.key === 'ArrowRight') go(i + 1); if (e.key === 'ArrowLeft') go(i - 1); });
    root_.addEventListener('pointerenter', stop); root_.addEventListener('pointerleave', start); root_.addEventListener('focusin', stop);
    let sx = null, base = 0;
    view.addEventListener('pointerdown', (e) => { sx = e.clientX; base = +gsap.getProperty(track, 'x'); view.setPointerCapture(e.pointerId); });
    view.addEventListener('pointermove', (e) => { if (sx !== null) gsap.set(track, { x: base + (e.clientX - sx) }); });
    const end = (e) => { if (sx === null) return; const dx = e.clientX - sx; sx = null; const n = Math.abs(dx) > 50 ? i - Math.sign(dx) : i; go(gsap.utils.clamp(0, last(), n)); };
    view.addEventListener('pointerup', end); view.addEventListener('pointercancel', end);
    addEventListener('resize', () => go(Math.min(i, last()), false));
    go(0, false); start();
  });
}

/* ------------------------------ work filter ------------------------------ */
function initFilters() {
  const bar = $('[data-filters]'), grid = $('[data-filter-grid]');
  if (!bar || !grid) return;
  const cards = [...grid.children], status = $('[data-filter-status]');
  const apply = (f) => {
    let n = 0;
    cards.forEach((c) => { const ok = f === '*' || c.dataset.filter.split(' ').includes(f); c.hidden = !ok; n += ok; });
    grid.classList.toggle('is-filtered', f !== '*');
    $$('button', bar).forEach((b) => { const on = b.dataset.f === f; b.classList.toggle('is-active', on); b.setAttribute('aria-pressed', on); });
    if (status) status.textContent = `${n} projects shown`;
    if (!REDUCED) gsap.fromTo(cards.filter((c) => !c.hidden), { y: 36, opacity: 0, scale: 0.97 }, { y: 0, opacity: 1, scale: 1, stagger: 0.06, duration: 0.8, clearProps: 'all' });
    ScrollTrigger.refresh();
  };
  bar.addEventListener('click', (e) => { const b = e.target.closest('button'); if (b) apply(b.dataset.f); });
  if (!REDUCED) { gsap.set(cards, { y: 60, opacity: 0 }); ScrollTrigger.batch(cards, { start: 'top 94%', once: true, onEnter: (b) => gsap.to(b, { y: 0, opacity: 1, stagger: 0.1, clearProps: 'transform,opacity' }) }); }
}

/* ------------------------------ small things ----------------------------- */
function initAccordion() {
  $$('.accordion details').forEach((d) => {
    const body = $('div', d), sum = $('summary', d);
    sum.addEventListener('click', (e) => {
      if (REDUCED) return;
      e.preventDefault();
      if (d.open) gsap.to(body, { height: 0, duration: 0.45, ease: 'power3.inOut', onComplete: () => { d.open = false; body.style.height = ''; ScrollTrigger.refresh(); } });
      else {
        const other = $$('.accordion details[open]').find((o) => o !== d);
        if (other) { const ob = $('div', other); other.removeAttribute('name'); d.removeAttribute('name'); gsap.to(ob, { height: 0, duration: 0.45, ease: 'power3.inOut', onComplete: () => { other.open = false; ob.style.height = ''; } }); }
        d.open = true;
        gsap.from(body, { height: 0, duration: 0.6, ease: 'power3.inOut', clearProps: 'height', onComplete: () => ScrollTrigger.refresh() });
      }
    });
  });
}
function initMusic() {
  const btns = $$('[data-music]'), audio = $('#bg-audio');
  if (!btns.length || !audio) return;
  audio.volume = 0.45;
  const sync = () => { const on = !audio.paused; btns.forEach((b) => { b.classList.toggle('is-playing', on); b.setAttribute('aria-pressed', on); b.setAttribute('aria-label', on ? 'Pause background music' : 'Play background music'); }); };
  btns.forEach((b) => b.addEventListener('click', () => (audio.paused ? audio.play().catch(() => {}) : audio.pause())));
  audio.addEventListener('play', sync); audio.addEventListener('pause', sync);
}
function initForms() {
  $$('[data-form]').forEach((f) => f.addEventListener('submit', () => { const b = $('[type=submit]', f); b.setAttribute('aria-busy', 'true'); $('span', b).textContent = 'Sending…'; }));
  addEventListener('pageshow', (e) => { if (e.persisted) $$('[aria-busy]').forEach((b) => { b.removeAttribute('aria-busy'); }); });
}
function initArticle() {
  const body = $('#article-body'), bar = $('.read-progress');
  if (!body) return;
  $('.scroll-progress')?.remove();
  if (bar) ScrollTrigger.create({ trigger: body, start: 'top 60%', end: 'bottom 70%', onUpdate: (s) => { bar.style.transform = `scaleX(${s.progress})`; } });
  const links = $$('.toc a'), heads = links.map((a) => document.getElementById(a.hash.slice(1)));
  heads.forEach((h, k) => h && ScrollTrigger.create({ trigger: h, start: 'top 40%', end: () => heads[k + 1] ? `+=${heads[k + 1].offsetTop - h.offsetTop}` : '+=9999', onToggle: (s) => links[k].classList.toggle('is-active', s.isActive) }));
}

function initHeroScene() {
  const host = $('#hero-scene');
  if (!host) return;
  // The still image steps in when 3D is slow, unavailable or not wanted.
  const poster = () => { if (!host.classList.contains('is-live')) host.classList.add('is-poster'); };
  if (navigator.connection?.saveData) return poster();
  setTimeout(poster, 2600);
  const load = () => import('./hero-scene.js').then((m) => m.mount(host, { reduced: REDUCED })).catch((e) => { poster(); console.warn('[site] hero scene unavailable, poster kept', e?.message); });
  'requestIdleCallback' in window ? requestIdleCallback(load, { timeout: 1200 }) : setTimeout(load, 300);
}

/* ---------------------------------- boot --------------------------------- */
async function boot() {
  window.__rmmReady = true;
  safe('scroll', initScroll);
  [['nav', initNav], ['anchors', initAnchors], ['theme', initTheme], ['sliders', initSliders], ['accordion', initAccordion], ['music', initMusic], ['forms', initForms], ['marquees', initMarquees], ['hero', initHeroScene], ['pointer', initPointer]].forEach(([n, f]) => safe(n, f));
  // Wait for the display face so headline lines are measured once, correctly.
  await Promise.race([document.fonts?.ready, new Promise((r) => setTimeout(r, 900))]);
  safe('filters', initFilters);
  safe('gallery', initGallery);
  if (REDUCED) { runLoader(); safe('article', initArticle); return; }
  safe('reveals', initReveals); safe('circuits', initCircuits); safe('counters', initCounters); safe('parallax', initParallax);
  safe('process', initProcess); safe('scrub', initScrubText); safe('charts', initCharts); safe('article', initArticle);
  await runLoader();
  root.classList.add('is-ready');
  safe('headlines', initHeadlines);
  ScrollTrigger.sort();
  ScrollTrigger.refresh();
  addEventListener('load', () => ScrollTrigger.refresh());
  if (location.hash.length > 1) { const t = document.getElementById(decodeURIComponent(location.hash.slice(1))); if (t) scrollTo(t); }
}
document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', boot) : boot();
