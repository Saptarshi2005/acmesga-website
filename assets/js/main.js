/**
 * ACMESGA 2K27 - Main Client-Side Controller
 * Powers navigation, countdown, accessibility, interactive fee calculator, schedule tabs & widgets
 */

document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  // 1. Accessibility Controls & Preference Persistence
  const body = document.body;
  const contrastBtn = document.getElementById('toggle-contrast');
  const fontIncBtn = document.getElementById('font-increase');
  const fontDecBtn = document.getElementById('font-decrease');
  const fontResetBtn = document.getElementById('font-reset');

  // Load saved preferences
  if (localStorage.getItem('acmesga_contrast') === 'high') {
    body.classList.add('high-contrast');
    if (contrastBtn) contrastBtn.setAttribute('aria-pressed', 'true');
  }

  const savedFontSize = localStorage.getItem('acmesga_fontsize');
  if (savedFontSize === 'lg') body.classList.add('font-lg');
  if (savedFontSize === 'xl') body.classList.add('font-xl');

  if (contrastBtn) {
    contrastBtn.addEventListener('click', function () {
      const isHigh = body.classList.toggle('high-contrast');
      contrastBtn.setAttribute('aria-pressed', isHigh ? 'true' : 'false');
      localStorage.setItem('acmesga_contrast', isHigh ? 'high' : 'normal');
    });
  }

  if (fontIncBtn) {
    fontIncBtn.addEventListener('click', function () {
      if (!body.classList.contains('font-lg') && !body.classList.contains('font-xl')) {
        body.classList.add('font-lg');
        localStorage.setItem('acmesga_fontsize', 'lg');
      } else if (body.classList.contains('font-lg')) {
        body.classList.remove('font-lg');
        body.classList.add('font-xl');
        localStorage.setItem('acmesga_fontsize', 'xl');
      }
    });
  }

  if (fontDecBtn) {
    fontDecBtn.addEventListener('click', function () {
      if (body.classList.contains('font-xl')) {
        body.classList.remove('font-xl');
        body.classList.add('font-lg');
        localStorage.setItem('acmesga_fontsize', 'lg');
      } else if (body.classList.contains('font-lg')) {
        body.classList.remove('font-lg');
        localStorage.removeItem('acmesga_fontsize');
      }
    });
  }

  if (fontResetBtn) {
    fontResetBtn.addEventListener('click', function () {
      body.classList.remove('font-lg', 'font-xl');
      localStorage.removeItem('acmesga_fontsize');
    });
  }

  // 2. Mobile Drawer Navigation
  const mobileToggle = document.getElementById('mobile-nav-toggle');
  const mobileDrawer = document.getElementById('mobile-drawer');
  const drawerOverlay = document.getElementById('mobile-drawer-overlay');
  const drawerClose = document.getElementById('drawer-close');

  function openDrawer() {
    if (mobileDrawer && drawerOverlay) {
      mobileDrawer.classList.add('open');
      drawerOverlay.classList.add('open');
      mobileToggle.setAttribute('aria-expanded', 'true');
      if (drawerClose) drawerClose.focus();
    }
  }

  function closeDrawer() {
    if (mobileDrawer && drawerOverlay) {
      mobileDrawer.classList.remove('open');
      drawerOverlay.classList.remove('open');
      if (mobileToggle) {
        mobileToggle.setAttribute('aria-expanded', 'false');
        mobileToggle.focus();
      }
    }
  }

  if (mobileToggle) mobileToggle.addEventListener('click', openDrawer);
  if (drawerClose) drawerClose.addEventListener('click', closeDrawer);
  if (drawerOverlay) drawerOverlay.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && mobileDrawer && mobileDrawer.classList.contains('open')) {
      closeDrawer();
    }
  });

  // 3. Countdown Timer to April 23, 2027
  const countdownDays = document.getElementById('cd-days');
  const countdownHours = document.getElementById('cd-hours');
  const countdownMinutes = document.getElementById('cd-minutes');
  const countdownSeconds = document.getElementById('cd-seconds');

  if (countdownDays && countdownHours && countdownMinutes && countdownSeconds) {
    const targetDate = new Date("2027-04-23T09:00:00+05:30").getTime();

    function updateCountdown() {
      const now = new Date().getTime();
      const distance = targetDate - now;

      if (distance < 0) {
        countdownDays.innerText = "00";
        countdownHours.innerText = "00";
        countdownMinutes.innerText = "00";
        countdownSeconds.innerText = "00";
        return;
      }

      const days = Math.floor(distance / (1000 * 60 * 60 * 24));
      const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((distance % (1000 * 60)) / 1000);

      countdownDays.innerText = String(days).padStart(2, '0');
      countdownHours.innerText = String(hours).padStart(2, '0');
      countdownMinutes.innerText = String(minutes).padStart(2, '0');
      countdownSeconds.innerText = String(seconds).padStart(2, '0');
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
  }

  // 4. Interactive Fee Calculator Widget
  const feeCategorySelect = document.getElementById('fee-calc-category');
  const feeCountrySelect = document.getElementById('fee-calc-country');
  const feePapersInput = document.getElementById('fee-calc-papers');
  const feeResultDisplay = document.getElementById('fee-calc-amount');
  const feeNoteDisplay = document.getElementById('fee-calc-note');

  function calculateFee() {
    if (!feeCategorySelect || !feeResultDisplay) return;

    const category = feeCategorySelect.value;
    const isDomestic = feeCountrySelect ? feeCountrySelect.value === 'domestic' : true;
    const papers = feePapersInput ? Math.max(1, parseInt(feePapersInput.value, 10) || 1) : 1;

    let baseAmount = 0;
    let currencySymbol = isDomestic ? "₹" : "$";
    let note = "";

    if (isDomestic) {
      if (category === 'academician') {
        baseAmount = 8000;
        note = "Faculty / Academicians rate (Per Paper)";
      } else if (category === 'student') {
        baseAmount = 7000;
        note = "Student / Research Scholar rate (Valid ID required)";
      } else if (category === 'industry') {
        baseAmount = 10000;
        note = "Industry Professional rate";
      } else if (category === 'attendee') {
        baseAmount = 2500;
        note = "Listener / Non-Author Attendee Pass";
      }
    } else {
      if (category === 'student') {
        baseAmount = 80;
        note = "Foreign Student Rate (USD)";
      } else if (category === 'attendee') {
        baseAmount = 50;
        note = "Foreign Attendee Rate (USD)";
      } else {
        baseAmount = 100;
        note = "Foreign Author Standard Rate (USD)";
      }
    }

    const total = category === 'attendee' ? baseAmount : baseAmount * papers;
    feeResultDisplay.innerText = currencySymbol + total.toLocaleString();
    if (feeNoteDisplay) feeNoteDisplay.innerText = note;
  }

  if (feeCategorySelect) feeCategorySelect.addEventListener('change', calculateFee);
  if (feeCountrySelect) feeCountrySelect.addEventListener('change', calculateFee);
  if (feePapersInput) feePapersInput.addEventListener('input', calculateFee);

  // 5. Committee Directory Tabs Filter
  const committeeTabs = document.querySelectorAll('.tab-btn[data-category]');
  const committeeCards = document.querySelectorAll('.committee-card-wrap');

  if (committeeTabs.length > 0) {
    committeeTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        committeeTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        const targetCat = tab.getAttribute('data-category');
        committeeCards.forEach(function (card) {
          if (targetCat === 'all' || card.getAttribute('data-category') === targetCat) {
            card.style.display = 'block';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  }

  // 6. Schedule Programme Tabs (Day 1 vs Day 2)
  const schedTabs = document.querySelectorAll('.schedule-tab-btn');
  const day1Pane = document.getElementById('sched-day-1');
  const day2Pane = document.getElementById('sched-day-2');

  if (schedTabs.length > 0 && day1Pane && day2Pane) {
    schedTabs.forEach(function (btn) {
      btn.addEventListener('click', function () {
        schedTabs.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const day = btn.getAttribute('data-day');
        if (day === 'day1') {
          day1Pane.style.display = 'block';
          day2Pane.style.display = 'none';
        } else {
          day1Pane.style.display = 'none';
          day2Pane.style.display = 'block';
        }
      });
    });
  }

  // 7. Contact Form Handler (Client validation)
  const contactForm = document.getElementById('conference-contact-form');
  const formStatus = document.getElementById('contact-form-status');

  if (contactForm && formStatus) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const name = document.getElementById('cf-name').value.trim();
      const email = document.getElementById('cf-email').value.trim();
      const subject = document.getElementById('cf-subject').value.trim();
      const message = document.getElementById('cf-message').value.trim();

      if (!name || !email || !message) {
        formStatus.innerHTML = '<div class="callout-box callout-warning">Please fill in all required fields.</div>';
        return;
      }

      // Simulation of submission
      formStatus.innerHTML = '<div class="callout-box callout-success"><strong>Thank you, ' + name + '!</strong> Your inquiry has been forwarded to the ACMESGA 2K27 Organizing Secretariat. We will respond within 2 business days.</div>';
      contactForm.reset();
    });
  }

  // 8. Add to Calendar (iCalendar .ics generator)
  const icsBtn = document.getElementById('btn-add-calendar');
  if (icsBtn) {
    icsBtn.addEventListener('click', function (e) {
      e.preventDefault();
      const icsContent = [
        "BEGIN:VCALENDAR",
        "VERSION:2.0",
        "PRODID:-//JIS College of Engineering//ACMESGA 2K27//EN",
        "BEGIN:VEVENT",
        "UID:acmesga-2027-" + Date.now() + "@jiscollege.ac.in",
        "DTSTAMP:20261119T120000Z",
        "DTSTART:20270423T033000Z",
        "DTEND:20270424T123000Z",
        "SUMMARY:ACMESGA 2K27 - International Conference",
        "DESCRIPTION:International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation at JIS College of Engineering, Kalyani.",
        "LOCATION:JIS College of Engineering, Block A, Phase III, Kalyani, Nadia, West Bengal 741235, India",
        "STATUS:CONFIRMED",
        "END:VEVENT",
        "END:VCALENDAR"
      ].join("\r\n");

      const blob = new Blob([icsContent], { type: 'text/calendar;charset=utf-8' });
      const link = document.createElement('a');
      link.href = window.URL.createObjectURL(blob);
      link.setAttribute('download', 'ACMESGA_2027_Conference.ics');
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    });
  }
});
