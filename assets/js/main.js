/**
 * ACMESGA 2027 - Main Interactive Runtime
 * Powers countdown switcher, track search/filtering, 12-combination fee calculator,
 * committee filtering, accessible FAQ accordions, poster lightbox, and mobile navigation.
 */

(function () {
  'use strict';

  const data = window.CONFERENCE_DATA || {};

  // Toast Notification Utility
  function showToast(msg) {
    const toast = document.getElementById('toast-notification');
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add('show');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => {
      toast.classList.remove('show');
    }, 3000);
  }

  // Mobile Drawer Navigation
  function initMobileNav() {
    const toggle = document.getElementById('menu-toggle');
    const drawer = document.getElementById('mobile-drawer');
    const header = document.querySelector('.site-header');
    if (!toggle || !drawer) return;

    function syncDrawerOffset() {
      if (!header) return;
      const rect = header.getBoundingClientRect();
      drawer.style.top = Math.max(0, Math.round(rect.bottom)) + 'px';
    }

    function setOpen(open) {
      if (open) syncDrawerOffset();
      drawer.classList.toggle('open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
    }

    toggle.addEventListener('click', () => {
      setOpen(!drawer.classList.contains('open'));
    });

    window.addEventListener('resize', () => {
      if (drawer.classList.contains('open')) syncDrawerOffset();
    });

    drawer.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && drawer.classList.contains('open')) {
        setOpen(false);
        toggle.focus();
      }
    });
  }

  // Accessible Desktop Dropdowns
  function initDropdowns() {
    const items = document.querySelectorAll('.nav-item.has-dropdown');
    items.forEach((item) => {
      const btn = item.querySelector('.nav-dropdown-trigger');
      if (!btn) return;
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const isOpen = item.classList.contains('open');
        items.forEach((i) => {
          i.classList.remove('open');
          const b = i.querySelector('.nav-dropdown-trigger');
          if (b) b.setAttribute('aria-expanded', 'false');
        });
        if (!isOpen) {
          item.classList.add('open');
          btn.setAttribute('aria-expanded', 'true');
        }
      });
    });

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.nav-item.has-dropdown')) {
        items.forEach((i) => {
          i.classList.remove('open');
          const b = i.querySelector('.nav-dropdown-trigger');
          if (b) b.setAttribute('aria-expanded', 'false');
        });
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        items.forEach((i) => {
          i.classList.remove('open');
          const b = i.querySelector('.nav-dropdown-trigger');
          if (b) b.setAttribute('aria-expanded', 'false');
        });
      }
    });
  }

  // Selectable Countdown Timer (Asia/Kolkata IST)
  function initCountdown() {
    const wrapper = document.getElementById('countdown-widget');
    if (!wrapper) return;

    const targets = data.countdownTargets || [
      {
        id: 'submission',
        buttonLabel: 'Full Paper Submission',
        heading: 'TIME REMAINING TO FULL PAPER SUBMISSION (31 JAN 2027)',
        targetIso: '2027-01-31T23:59:59+05:30',
        conventionNote: 'Cutoff time displayed as 23:59:59 IST by convention; exact CMT closing hour is subject to official confirmation.'
      },
      {
        id: 'conference',
        buttonLabel: 'Conference Commencement',
        heading: 'TIME REMAINING TO CONFERENCE COMMENCEMENT (23 APR 2027)',
        targetIso: '2027-04-23T09:00:00+05:30',
        conventionNote: 'Start time displayed as 09:00:00 IST by convention; detailed schedule awaiting official programme release.'
      }
    ];

    let activeIndex = 0;
    const daysEl = document.getElementById('cd-days');
    const hoursEl = document.getElementById('cd-hours');
    const minsEl = document.getElementById('cd-mins');
    const secsEl = document.getElementById('cd-secs');
    const headingEl = document.getElementById('cd-heading');
    const noteEl = document.getElementById('cd-note');
    const tabs = wrapper.querySelectorAll('.countdown-tab');

    function pad(n) {
      return String(Math.max(0, n)).padStart(2, '0');
    }

    function update() {
      const active = targets[activeIndex] || targets[0];
      if (headingEl) headingEl.textContent = active.heading;
      if (noteEl) noteEl.textContent = active.conventionNote || '';

      const targetMs = new Date(active.targetIso).getTime();
      const nowMs = Date.now();
      const diff = Math.max(0, targetMs - nowMs);

      if (diff <= 0) {
        if (daysEl) daysEl.textContent = '00';
        if (hoursEl) hoursEl.textContent = '00';
        if (minsEl) minsEl.textContent = '00';
        if (secsEl) secsEl.textContent = '00';
        if (headingEl) headingEl.textContent = active.heading + ' — MILESTONE REACHED';
        return;
      }

      const d = Math.floor(diff / (1000 * 60 * 60 * 24));
      const h = Math.floor((diff / (1000 * 60 * 60)) % 24);
      const m = Math.floor((diff / (1000 * 60)) % 60);
      const s = Math.floor((diff / 1000) % 60);

      if (daysEl) daysEl.textContent = String(d);
      if (hoursEl) hoursEl.textContent = pad(h);
      if (minsEl) minsEl.textContent = pad(m);
      if (secsEl) secsEl.textContent = pad(s);
    }

    tabs.forEach((tab, idx) => {
      tab.addEventListener('click', () => {
        activeIndex = idx;
        tabs.forEach((t, j) => {
          const isActive = j === idx;
          t.classList.toggle('active', isActive);
          t.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
        update();
      });
    });

    update();
    setInterval(update, 1000);
  }

  // Interactive Tracks Search & Category Filter
  function initTracksFilter() {
    const searchInput = document.getElementById('track-search');
    const clearBtn = document.getElementById('track-clear');
    const countEl = document.getElementById('track-count');
    const emptyEl = document.getElementById('track-empty');
    const chips = document.querySelectorAll('.track-filter-chip');
    const cards = document.querySelectorAll('.track-card-item');

    if (!cards.length) return;
    let activeCat = 'all';

    function applyFilter() {
      const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
      let visible = 0;

      cards.forEach((card) => {
        const cat = card.getAttribute('data-category') || '';
        const text = (card.getAttribute('data-search') || card.textContent || '').toLowerCase();
        const catMatch = activeCat === 'all' || cat === activeCat;
        const queryMatch = q === '' || text.includes(q);
        const show = catMatch && queryMatch;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
      });

      if (countEl) {
        countEl.textContent = `Showing ${visible} of ${cards.length} official tracks`;
      }
      if (emptyEl) {
        emptyEl.hidden = visible > 0;
      }
    }

    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        activeCat = chip.getAttribute('data-filter') || 'all';
        chips.forEach((c) => {
          const isAct = c === chip;
          c.classList.toggle('active', isAct);
          c.setAttribute('aria-selected', isAct ? 'true' : 'false');
        });
        applyFilter();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applyFilter);
    }

    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        if (searchInput) searchInput.value = '';
        activeCat = 'all';
        chips.forEach((c) => {
          const isAll = c.getAttribute('data-filter') === 'all';
          c.classList.toggle('active', isAll);
          c.setAttribute('aria-selected', isAll ? 'true' : 'false');
        });
        applyFilter();
        if (searchInput) searchInput.focus();
      });
    }

    applyFilter();
  }

  // Centralized Registration Fee Calculator (12 Exact Combinations)
  function initFeeCalculator() {
    const typeSel = document.getElementById('calc-type');
    const regionSel = document.getElementById('calc-region');
    const periodSel = document.getElementById('calc-period');
    const priceEl = document.getElementById('calc-price');
    const summaryEl = document.getElementById('calc-summary');

    if (!typeSel || !regionSel || !periodSel || !priceEl) return;

    const categories = (data.registrationFees && data.registrationFees.categories) || [
      {
        id: 'industry',
        label: 'Industry (Author)',
        fees: {
          earlyBird: { india: { formatted: '₹12,000', currency: 'INR' }, other: { formatted: '$300', currency: 'USD' } },
          late: { india: { formatted: '₹15,000', currency: 'INR' }, other: { formatted: '$400', currency: 'USD' } }
        }
      },
      {
        id: 'academics',
        label: 'Academics (Author)',
        fees: {
          earlyBird: { india: { formatted: '₹9,000', currency: 'INR' }, other: { formatted: '$150', currency: 'USD' } },
          late: { india: { formatted: '₹10,000', currency: 'INR' }, other: { formatted: '$275', currency: 'USD' } }
        }
      },
      {
        id: 'attendee',
        label: 'Non-Author or Attendee',
        fees: {
          earlyBird: { india: { formatted: '₹1,000', currency: 'INR' }, other: { formatted: '$100', currency: 'USD' } },
          late: { india: { formatted: '₹1,000', currency: 'INR' }, other: { formatted: '$100', currency: 'USD' } }
        }
      }
    ];

    function recalculate() {
      const catId = typeSel.value;
      const region = regionSel.value;
      const period = periodSel.value;

      const catObj = categories.find((c) => c.id === catId) || categories[0];
      const periodObj = catObj.fees[period] || catObj.fees.earlyBird;
      const fee = periodObj[region] || periodObj.india;

      priceEl.textContent = `${fee.formatted} ${fee.currency}`;
      if (summaryEl) {
        const regLabel = region === 'india' ? 'Indian Participant (INR)' : 'Other Countries (USD)';
        const perLabel = period === 'earlyBird' ? 'Early Bird Rate' : 'Late Registration Rate';
        summaryEl.textContent = `${catObj.label} • ${regLabel} • ${perLabel}`;
      }
    }

    [typeSel, regionSel, periodSel].forEach((el) => {
      el.addEventListener('change', recalculate);
    });
    recalculate();
  }

  // Committee Search & Filter
  function initCommitteeFilter() {
    const search = document.getElementById('committee-search');
    const count = document.getElementById('committee-count');
    const chips = document.querySelectorAll('.committee-filter-chip');
    const cards = document.querySelectorAll('.committee-member-card');
    if (!cards.length) return;

    let activeGroup = 'all';

    function filter() {
      const q = (search ? search.value : '').trim().toLowerCase();
      let visible = 0;
      const blocks = document.querySelectorAll('.committee-section-block');
      cards.forEach((card) => {
        const grp = card.getAttribute('data-group') || '';
        const txt = (card.textContent || '').toLowerCase();
        const show = (activeGroup === 'all' || grp === activeGroup) && (q === '' || txt.includes(q));
        card.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      blocks.forEach((blk) => {
        const hasVisible = Array.from(blk.querySelectorAll('.committee-member-card')).some(
          (c) => c.style.display !== 'none'
        );
        blk.style.display = hasVisible ? '' : 'none';
      });
      if (count) count.textContent = `Showing ${visible} of ${cards.length} committee entries`;
    }

    chips.forEach((c) => {
      c.addEventListener('click', () => {
        activeGroup = c.getAttribute('data-group') || 'all';
        chips.forEach((x) => x.classList.toggle('active', x === c));
        filter();
      });
    });

    if (search) search.addEventListener('input', filter);
    filter();
  }

  // FAQ Accordion
  function initFaq() {
    const buttons = document.querySelectorAll('.faq-btn');
    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const expanded = btn.getAttribute('aria-expanded') === 'true';
        const panelId = btn.getAttribute('aria-controls');
        const panel = panelId ? document.getElementById(panelId) : null;
        btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        if (panel) panel.hidden = expanded;
      });
    });
  }

  // Poster Modal & Zoom
  function initPosterModal() {
    const dialog = document.getElementById('poster-dialog');
    const openBtns = document.querySelectorAll('[data-open-poster]');
    const closeBtn = document.getElementById('poster-close-btn');
    const zoomBtn = document.getElementById('poster-zoom-btn');
    const modalImg = document.getElementById('poster-modal-img');
    if (!dialog) return;

    openBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        if (typeof dialog.showModal === 'function') {
          dialog.showModal();
        } else {
          dialog.setAttribute('open', 'open');
        }
      });
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', () => {
        if (typeof dialog.close === 'function') dialog.close();
        else dialog.removeAttribute('open');
      });
    }

    dialog.addEventListener('click', (e) => {
      if (e.target === dialog && typeof dialog.close === 'function') {
        dialog.close();
      }
    });

    if (zoomBtn && modalImg) {
      zoomBtn.addEventListener('click', () => {
        const zoomed = modalImg.classList.toggle('zoomed');
        zoomBtn.textContent = zoomed ? 'Reset Zoom (100%)' : 'Zoom In (150%)';
      });
    }
  }

  // Copy Buttons + Back to Top
  function initUtilities() {
    document.querySelectorAll('[data-copy]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = btn.getAttribute('data-copy');
        if (!val) return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(val).then(() => {
            showToast(`Copied: ${val}`);
          }).catch(() => {
            showToast(val);
          });
        } else {
          showToast(val);
        }
      });
    });

    const topBtn = document.getElementById('back-to-top');
    if (topBtn) {
      topBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initDropdowns();
    initCountdown();
    initTracksFilter();
    initFeeCalculator();
    initCommitteeFilter();
    initFaq();
    initPosterModal();
    initUtilities();
  });
})();
