/**
 * Rank Metric Media — Super Admin runtime.
 *
 * Dependency-light on purpose: a rich-text editor built on contenteditable,
 * a live SEO scorer that mirrors the server-side rules, an SVG sparkline
 * chart, and small UI conveniences. Framer Motion drives the transitions.
 */

import { animate, inView, stagger } from 'framer-motion/dom';

const EASE = [0.16, 1, 0.3, 1];
const REDUCED = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ==================================================================== *
 * Shell: side menu (drawer on mobile, foldable on desktop) + theme
 * ==================================================================== */
function initShell() {
  const root = document.documentElement;
  const burger = document.querySelector('[data-sidebar-toggle]');
  const setOpen = (open) => {
    root.classList.toggle('side-open', open);
    burger?.setAttribute('aria-expanded', open);
  };
  burger?.addEventListener('click', () => setOpen(!root.classList.contains('side-open')));
  document.querySelector('[data-sidebar-backdrop]')?.addEventListener('click', () => setOpen(false));
  document.addEventListener('keydown', (e) => e.key === 'Escape' && setOpen(false));

  const fold = document.querySelector('[data-sidebar-fold]');
  fold?.setAttribute('aria-pressed', root.classList.contains('side-folded'));
  fold?.addEventListener('click', () => {
    const on = root.classList.toggle('side-folded');
    fold.setAttribute('aria-pressed', on);
    try { localStorage.setItem('admin-fold', on ? '1' : '0'); } catch (_) {}
    setTimeout(() => window.dispatchEvent(new Event('resize')), 320);
  });

  // Theme: light unless dark was chosen
  const themeBtn = document.querySelector('[data-theme-toggle]');
  const themeIcon = document.querySelector('[data-theme-icon]');
  const apply = (mode, save = true) => {
    const light = mode === 'light';
    document.body.classList.toggle('admin-light', light);
    root.classList.toggle('admin-light', light);
    root.classList.toggle('admin-dark', !light);
    root.setAttribute('data-theme', mode);
    if (themeIcon) themeIcon.textContent = light ? 'dark_mode' : 'light_mode';
    themeBtn?.setAttribute('aria-label', light ? 'Switch to dark theme' : 'Switch to light theme');
    if (save) { try { localStorage.setItem('admin-theme', mode); } catch (_) {} }
    window.__renderAdminChart?.();
  };
  apply(root.classList.contains('admin-dark') ? 'dark' : 'light', false);
  themeBtn?.addEventListener('click', () => apply(document.body.classList.contains('admin-light') ? 'dark' : 'light'));

  // Meta boxes fold and remember it
  document.querySelectorAll('[data-box]').forEach((box) => {
    const key = `box:${box.dataset.box}`, btn = box.querySelector('.box-toggle');
    const set = (folded) => { box.classList.toggle('is-folded', folded); btn?.setAttribute('aria-expanded', !folded); };
    try { set(localStorage.getItem(key) === '1'); } catch (_) {}
    btn?.addEventListener('click', () => {
      const folded = !box.classList.contains('is-folded');
      set(folded);
      try { localStorage.setItem(key, folded ? '1' : '0'); } catch (_) {}
      if (!folded) window.__renderAdminChart?.();
    });
  });

  // Welcome banner can be dismissed
  document.querySelector('[data-welcome-close]')?.addEventListener('click', (e) => {
    try { localStorage.setItem('admin-welcome', '0'); } catch (_) {}
    e.target.closest('.welcome').remove();
  });

  // Select-all for list tables
  const all = document.querySelector('[data-check-all]');
  const boxes = [...document.querySelectorAll('[data-check]')];
  all?.addEventListener('change', () => boxes.forEach((b) => { b.checked = all.checked; }));
  boxes.forEach((b) => b.addEventListener('change', () => {
    const n = boxes.filter((x) => x.checked).length;
    all.checked = n === boxes.length;
    all.indeterminate = n > 0 && n < boxes.length;
  }));

  // Flash messages auto-dismiss
  document.querySelectorAll('[data-flash]').forEach((el) => {
    const dismiss = () => animate(el, { opacity: 0, transform: 'translateY(-8px)' }, { duration: 0.35, ease: EASE })
      .then(() => el.remove());
    el.querySelector('[data-flash-close]')?.addEventListener('click', dismiss);
    setTimeout(dismiss, 6000);
  });
}

/* ==================================================================== *
 * Page entrance animation
 * ==================================================================== */
function initMotion() {
  if (REDUCED) return;

  // The "from" state is applied here rather than in the markup, so the panel
  // still renders fully if scripts fail, are blocked, or are throttled.
  const cards = document.querySelectorAll('[data-anim-card]');
  if (cards.length) {
    cards.forEach((c) => (c.style.opacity = '0'));
    animate(cards, { opacity: [0, 1], transform: ['translateY(16px)', 'translateY(0)'] },
      { duration: 0.55, delay: stagger(0.06), ease: EASE });
  }

  document.querySelectorAll('[data-anim-in]').forEach((el) => {
    el.style.opacity = '0';
    inView(el, () => {
      animate(el, { opacity: [0, 1], transform: ['translateY(18px)', 'translateY(0)'] },
        { duration: 0.6, ease: EASE });
    }, { amount: 0.15 });
  });

  // Safety net: if anything stalls the animation driver (backgrounded tab,
  // throttled rAF), force the final state so nothing is left invisible.
  setTimeout(() => {
    document.querySelectorAll('[data-anim-card], [data-anim-in]').forEach((el) => {
      if (parseFloat(getComputedStyle(el).opacity) < 1) {
        el.style.opacity = '1';
        el.style.transform = 'none';
      }
    });
  }, 2500);

  document.querySelectorAll('[data-count-to]').forEach((el) => {
    const to = parseFloat(el.dataset.countTo || '0');
    const isInt = Number.isInteger(to);
    animate(0, to, {
      duration: 1.4,
      ease: EASE,
      onUpdate: (v) => {
        el.textContent = (isInt ? Math.round(v) : v.toFixed(1))
          .toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
      },
    });
  });
}

/* ==================================================================== *
 * Rich text editor
 * ==================================================================== */
function initEditor() {
  const editor = document.querySelector('[data-editor]');
  if (!editor) return;

  const hidden = document.querySelector(editor.dataset.editor);
  const toolbar = document.querySelector('[data-editor-toolbar]');

  if (hidden && hidden.value) editor.innerHTML = hidden.value;

  const sync = () => {
    if (hidden) hidden.value = editor.innerHTML.trim() === '<br>' ? '' : editor.innerHTML;
    editor.dispatchEvent(new CustomEvent('editor:change', { bubbles: true }));
  };

  editor.addEventListener('input', sync);
  editor.addEventListener('blur', sync);

  // Paste as plain text so Word/Docs styling never leaks into the site
  editor.addEventListener('paste', (e) => {
    e.preventDefault();
    const text = (e.clipboardData || window.clipboardData).getData('text/plain');
    document.execCommand('insertText', false, text);
  });

  toolbar?.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-cmd]');
    if (!btn) return;
    e.preventDefault();
    editor.focus();

    const cmd = btn.dataset.cmd;
    const value = btn.dataset.value || null;

    if (cmd === 'createLink') {
      const url = prompt('Link URL');
      if (url) document.execCommand('createLink', false, url);
    } else if (cmd === 'insertImage') {
      document.querySelector('[data-editor-image]')?.click();
    } else if (cmd === 'formatBlock') {
      document.execCommand('formatBlock', false, value);
    } else {
      document.execCommand(cmd, false, value);
    }

    sync();
  });

  // Inline image upload
  const imageInput = document.querySelector('[data-editor-image]');
  imageInput?.addEventListener('change', async () => {
    const file = imageInput.files?.[0];
    if (!file) return;

    const body = new FormData();
    body.append('file', file);

    try {
      const res = await fetch(imageInput.dataset.url, {
        method: 'POST',
        body,
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
      });
      const json = await res.json();
      if (json.url) {
        editor.focus();
        document.execCommand('insertHTML', false, `<img src="${json.url}" alt="">`);
        sync();
      }
    } catch (err) {
      alert('Image upload failed. Please try again.');
    } finally {
      imageInput.value = '';
    }
  });

  // Word / reading-time counter
  const counter = document.querySelector('[data-word-count]');
  const updateCount = () => {
    if (!counter) return;
    const words = (editor.textContent || '').trim().split(/\s+/).filter(Boolean).length;
    counter.textContent = `${words.toLocaleString()} words · ${Math.max(1, Math.ceil(words / 200))} min read`;
  };
  editor.addEventListener('input', updateCount);
  updateCount();
}

/* ==================================================================== *
 * Slug: auto-generate from title + live availability check
 * ==================================================================== */
function initSlug() {
  const title = document.querySelector('[data-slug-source]');
  const slug = document.querySelector('[data-slug-target]');
  if (!title || !slug) return;

  const preview = document.querySelector('[data-slug-preview]');
  const status = document.querySelector('[data-slug-status]');
  const checkUrl = slug.dataset.checkUrl;
  const ignore = slug.dataset.ignore || '';

  const slugify = (s) => s.toLowerCase().trim()
    .replace(/[^\w\s-]/g, '')
    .replace(/[\s_]+/g, '-')
    .replace(/-+/g, '-')
    .replace(/^-|-$/g, '');

  let touched = slug.value.length > 0;
  slug.addEventListener('input', () => { touched = true; });

  const render = (value) => {
    if (preview) preview.textContent = `/blog/${value || '…'}`;
  };

  let timer;
  const check = () => {
    clearTimeout(timer);
    if (!checkUrl || !slug.value) return;

    timer = setTimeout(async () => {
      try {
        const url = new URL(checkUrl, window.location.origin);
        url.searchParams.set('slug', slug.value);
        if (ignore) url.searchParams.set('ignore', ignore);

        const json = await (await fetch(url)).json();
        if (!status) return;

        status.textContent = json.available ? 'Available' : `Taken — try "${json.suggestion}"`;
        status.className = json.available
          ? 'field-hint !text-emerald-400'
          : 'field-hint !text-amber-400';
      } catch (_) { /* non-critical */ }
    }, 450);
  };

  title.addEventListener('input', () => {
    if (touched) return;
    slug.value = slugify(title.value);
    render(slug.value);
    check();
  });

  slug.addEventListener('input', () => {
    slug.value = slugify(slug.value);
    render(slug.value);
    check();
  });

  render(slug.value);
}

/* ==================================================================== *
 * Live SEO analysis — mirrors App\Models\Post::seoChecks()
 * ==================================================================== */
function initSeoAnalyzer() {
  const root = document.querySelector('[data-seo-analyzer]');
  if (!root) return;

  const $ = (sel) => document.querySelector(sel);

  const fields = {
    title: $('[data-seo-title]'),
    metaTitle: $('[data-seo-meta-title]'),
    metaDesc: $('[data-seo-meta-description]'),
    keyword: $('[data-seo-focus-keyword]'),
    metaKeywords: $('[data-seo-meta-keywords]'),
    slug: $('[data-slug-target]'),
    alt: $('[data-seo-image-alt]'),
    editor: $('[data-editor]'),
    image: $('[data-seo-has-image]'),
  };

  const list = root.querySelector('[data-seo-checks]');
  const dial = root.querySelector('[data-seo-dial]');
  const dialValue = root.querySelector('[data-seo-dial-value]');
  const verdict = root.querySelector('[data-seo-verdict]');

  // Google SERP preview
  const serpTitle = $('[data-serp-title]');
  const serpUrl = $('[data-serp-url]');
  const serpDesc = $('[data-serp-desc]');

  const counters = document.querySelectorAll('[data-char-count]');

  function evaluate() {
    const title = (fields.metaTitle?.value || fields.title?.value || '').trim();
    const desc = (fields.metaDesc?.value || '').trim();
    const keyword = (fields.keyword?.value || '').trim().toLowerCase();
    const content = (fields.editor?.textContent || '').trim();
    const words = content ? content.split(/\s+/).filter(Boolean).length : 0;
    const slugVal = (fields.slug?.value || '').trim();
    const alt = (fields.alt?.value || '').trim();
    const hasImage = fields.image?.value === '1';

    const checks = [
      { label: 'Meta title is 30–60 characters', pass: title.length >= 30 && title.length <= 60, hint: `${title.length} characters` },
      { label: 'Meta description is 120–160 characters', pass: desc.length >= 120 && desc.length <= 160, hint: `${desc.length} characters` },
      { label: 'Focus keyword is set', pass: keyword.length > 0, hint: 'The phrase you want to rank for' },
      { label: 'Focus keyword in the title', pass: !!keyword && title.toLowerCase().includes(keyword), hint: 'Work it in naturally' },
      { label: 'Focus keyword in the content', pass: !!keyword && content.toLowerCase().includes(keyword), hint: 'Mention it in the body' },
      { label: 'Slug is short and readable', pass: slugVal.length > 0 && slugVal.length <= 75, hint: `${slugVal.length} characters` },
      { label: 'Featured image is set', pass: hasImage, hint: 'Drives clicks in search and social' },
      { label: 'Image alt text is set', pass: alt.length > 0, hint: 'Accessibility + image search' },
      { label: 'At least 300 words of content', pass: words >= 300, hint: `${words} words` },
      { label: 'Meta keywords provided', pass: (fields.metaKeywords?.value || '').trim().length > 0, hint: 'Comma separated supporting terms' },
    ];

    const passed = checks.filter((c) => c.pass).length;
    const score = Math.round((passed / checks.length) * 100);

    /* --- dial --- */
    const color = score >= 80 ? '#34d399' : score >= 50 ? '#fbbf24' : '#f87171';
    if (dial) {
      dial.style.setProperty('--score', score);
      dial.style.setProperty('--score-color', color);
    }
    if (dialValue) {
      dialValue.textContent = score;
      dialValue.style.color = color;
    }
    if (verdict) {
      verdict.textContent = score >= 80 ? 'Strong' : score >= 50 ? 'Needs work' : 'Weak';
      verdict.style.color = color;
    }

    /* --- checklist --- */
    if (list) {
      list.innerHTML = checks.map((c) => `
        <li class="flex items-start gap-2.5 py-1.5">
          <span class="mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full text-[10px] font-bold
                       ${c.pass ? 'bg-emerald-500/20 text-emerald-300' : 'bg-white/8 text-ink-500'}">
            ${c.pass ? '✓' : '·'}
          </span>
          <span class="min-w-0">
            <span class="block text-[13px] ${c.pass ? 'text-ink-300' : 'text-ink-200'}">${c.label}</span>
            <span class="block text-[11.5px] text-ink-600">${c.hint}</span>
          </span>
        </li>`).join('');
    }

    /* --- SERP preview --- */
    if (serpTitle) serpTitle.textContent = title || 'Your post title appears here';
    if (serpDesc) serpDesc.textContent = desc || 'Your meta description appears here. Write 120–160 characters that earn the click.';
    if (serpUrl) serpUrl.textContent = `${window.location.origin}/blog/${slugVal || '…'}`;
  }

  /* character counters with colour thresholds */
  function updateCounters() {
    counters.forEach((el) => {
      const target = document.querySelector(el.dataset.charCount);
      if (!target) return;
      const len = target.value.length;
      const min = parseInt(el.dataset.min || '0', 10);
      const max = parseInt(el.dataset.max || '0', 10);
      el.textContent = `${len}${max ? ` / ${max}` : ''}`;
      el.className = 'text-[11.5px] font-semibold tabular-nums ' +
        (len === 0 ? 'text-ink-600'
          : len >= min && len <= max ? 'text-emerald-400'
            : 'text-amber-400');
    });
  }

  const inputs = [
    fields.title, fields.metaTitle, fields.metaDesc, fields.keyword,
    fields.metaKeywords, fields.slug, fields.alt,
  ].filter(Boolean);

  inputs.forEach((el) => el.addEventListener('input', () => { evaluate(); updateCounters(); }));
  fields.editor?.addEventListener('input', evaluate);
  document.addEventListener('editor:change', evaluate);

  evaluate();
  updateCounters();
}

/* ==================================================================== *
 * Image preview for file inputs
 * ==================================================================== */
function initImagePreviews() {
  document.querySelectorAll('[data-image-input]').forEach((input) => {
    const preview = document.querySelector(input.dataset.imageInput);
    const flag = document.querySelector('[data-seo-has-image]');

    input.addEventListener('change', () => {
      const file = input.files?.[0];
      if (!file || !preview) return;

      const reader = new FileReader();
      reader.onload = (e) => {
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        preview.closest('[data-image-empty]')?.classList.add('hidden');
        if (flag) { flag.value = '1'; flag.dispatchEvent(new Event('input', { bubbles: true })); }
        document.dispatchEvent(new CustomEvent('editor:change'));
      };
      reader.readAsDataURL(file);
    });
  });
}

/* ==================================================================== *
 * Dashboard chart (dependency-free SVG area chart)
 * ==================================================================== */
function initChart() {
  const host = document.querySelector('[data-chart]');
  if (!host) return;

  let data = JSON.parse(host.dataset.chart || '{"labels":[],"values":[]}');

  function render() {
    const { labels, values } = data;
    const w = host.clientWidth || 720;
    const h = host.clientHeight || 240;
    const pad = { t: 14, r: 8, b: 22, l: 8 };
    const max = Math.max(1, ...values);
    const iw = w - pad.l - pad.r;
    const ih = h - pad.t - pad.b;

    const pt = (i, v) => [
      pad.l + (values.length === 1 ? iw / 2 : (i / (values.length - 1)) * iw),
      pad.t + ih - (v / max) * ih,
    ];

    const pts = values.map((v, i) => pt(i, v));
    const line = pts.map(([x, y], i) => `${i ? 'L' : 'M'}${x.toFixed(1)},${y.toFixed(1)}`).join(' ');
    const area = `${line} L${(pad.l + iw).toFixed(1)},${(pad.t + ih).toFixed(1)} L${pad.l},${(pad.t + ih).toFixed(1)} Z`;

    const ticks = [0, Math.floor(labels.length / 2), labels.length - 1]
      .filter((i, idx, arr) => i >= 0 && arr.indexOf(i) === idx);

    const isLight = document.body.classList.contains('admin-light');
    const gridStroke = isLight ? 'rgba(0,0,0,0.06)' : 'rgba(255,255,255,0.05)';
    const dotFill = isLight ? '#ffffff' : '#0a0c10';
    const axisColor = isLight ? 'text-slate-600' : 'text-ink-400';
    const fillOpacity = isLight ? '0.22' : '0.45';

    host.innerHTML = `
      <svg viewBox="0 0 ${w} ${h}" width="100%" height="100%" preserveAspectRatio="none" role="img"
           aria-label="Daily article views">
        <defs>
          <linearGradient id="chartFill" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%"   stop-color="#f97316" stop-opacity="${fillOpacity}"/>
            <stop offset="100%" stop-color="#f97316" stop-opacity="0"/>
          </linearGradient>
        </defs>
        ${[0.25, 0.5, 0.75].map((f) => `
          <line x1="${pad.l}" x2="${w - pad.r}"
                y1="${(pad.t + ih * f).toFixed(1)}" y2="${(pad.t + ih * f).toFixed(1)}"
                stroke="${gridStroke}" stroke-width="1"/>`).join('')}
        <path d="${area}" fill="url(#chartFill)"/>
        <path d="${line}" fill="none" stroke="#f97316" stroke-width="2.5"
              stroke-linecap="round" stroke-linejoin="round" pathLength="1"
              style="stroke-dasharray:1;stroke-dashoffset:${REDUCED ? 0 : 1};"/>
        ${pts.map(([x, y], i) => `
          <circle cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="4" fill="${dotFill}"
                  stroke="#f97316" stroke-width="2" opacity="0">
            <title>${labels[i]}: ${values[i]} views</title>
          </circle>`).join('')}
      </svg>
      <div class="mt-1 flex justify-between px-1 text-[11px] ${axisColor}">
        ${ticks.map((i) => `<span>${labels[i] ?? ''}</span>`).join('')}
      </div>`;

    window.__renderAdminChart = render;

    if (!REDUCED) {
      const path = host.querySelector('path[pathLength]');
      if (path) animate(path, { strokeDashoffset: [1, 0] }, { duration: 1.4, ease: EASE });
      const dots = host.querySelectorAll('circle');
      if (dots.length) animate(dots, { opacity: [0, 1] }, { duration: 0.3, delay: stagger(0.012, { startDelay: 0.5 }) });
    } else {
      host.querySelectorAll('circle').forEach((c) => (c.style.opacity = '1'));
    }
  }

  render();

  let resizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(render, 180);
  });

  // Range switcher
  document.querySelectorAll('[data-chart-range]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      document.querySelectorAll('[data-chart-range]').forEach((b) => {
        b.classList.toggle('bg-white/10', b === btn);
        b.classList.toggle('text-white', b === btn);
      });

      try {
        const res = await fetch(`${host.dataset.chartUrl}?days=${btn.dataset.chartRange}`);
        data = await res.json();
        render();
        const total = document.querySelector('[data-chart-total]');
        if (total) total.textContent = data.total.toLocaleString();
      } catch (_) { /* keep the current chart */ }
    });
  });
}

/* ==================================================================== *
 * Confirm-before-destroy
 * ==================================================================== */
function initConfirms() {
  const dialog = document.querySelector('[data-confirm-dialog]');
  document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      if (form.dataset.confirmed) return;
      // The bulk form only needs a check when it is about to trash something.
      if (form.dataset.confirmWhen && form.elements.action?.value !== form.dataset.confirmWhen) return;
      e.preventDefault();
      if (!dialog?.showModal) { if (window.confirm(form.dataset.confirm)) { form.dataset.confirmed = '1'; form.submit(); } return; }
      dialog.querySelector('p').textContent = form.dataset.confirm;
      dialog.returnValue = '';
      dialog.showModal();
      dialog.addEventListener('close', () => {
        if (dialog.returnValue === 'yes') { form.dataset.confirmed = '1'; form.requestSubmit(); }
      }, { once: true });
    });
  });
}

/* ==================================================================== *
 * Tabs
 * ==================================================================== */
function initTabs() {
  document.querySelectorAll('[data-tabs]').forEach((group) => {
    const buttons = group.querySelectorAll('[data-tab]');
    const panels = document.querySelectorAll('[data-tab-panel]');

    const show = (name) => {
      buttons.forEach((b) => {
        const on = b.dataset.tab === name;
        b.classList.toggle('bg-white/8', on);
        b.classList.toggle('text-white', on);
        b.classList.toggle('text-ink-400', !on);
      });
      panels.forEach((p) => {
        const on = p.dataset.tabPanel === name;
        p.classList.toggle('hidden', !on);
        if (on && !REDUCED) {
          animate(p, { opacity: [0, 1], transform: ['translateY(8px)', 'translateY(0)'] },
            { duration: 0.35, ease: EASE });
        }
      });
      try { localStorage.setItem(`tab:${location.pathname}`, name); } catch (_) {}
    };

    buttons.forEach((b) => b.addEventListener('click', () => show(b.dataset.tab)));

    let initial = buttons[0]?.dataset.tab;
    try {
      const saved = localStorage.getItem(`tab:${location.pathname}`);
      if (saved && [...buttons].some((b) => b.dataset.tab === saved)) initial = saved;
    } catch (_) {}
    if (initial) show(initial);
  });
}

/* ==================================================================== *
 * Boot
 * ==================================================================== */
function boot() {
  initShell();
  initMotion();
  initEditor();
  initSlug();
  initSeoAnalyzer();
  initImagePreviews();
  initChart();
  initConfirms();
  initTabs();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', boot);
} else {
  boot();
}
