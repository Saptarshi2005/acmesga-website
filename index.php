<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = $meta['acronym'] . ' | ' . $meta['officialName'];
$page_desc = $meta['officialName'] . ' — 23–24 April 2027, Hybrid Mode at JIS College of Engineering, Kalyani, India. Organized by Depts. of ECE, EE & BME.';
$include_event_schema = true;

require_once __DIR__ . '/includes/header.php';
$flash = get_flash();
?>

<main id="main-content">
  <?php if ($flash): ?>
    <div class="container" style="padding-top: 1.5rem;">
      <div class="flash-banner <?php echo $flash['type'] === 'success' ? 'flash-success' : 'flash-warning'; ?>" role="alert">
        <?php echo e($flash['message']); ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- 1. HERO SECTION -->
  <section id="hero" class="hero-section" aria-labelledby="hero-acronym">
    <div class="container hero-content">
      <!-- Verified Official Poster Logo Strip -->
      <div class="hero-logo-strip" aria-label="Institutional and Publisher Logos">
        <div class="hero-logo-pill">
          <img src="<?php echo e(asset_url('logos/jisce-crest.png')); ?>" alt="JIS College of Engineering Crest">
          <span class="hero-logo-divider" aria-hidden="true"></span>
          <span class="hero-logo-label">JIS College of<br>Engineering</span>
        </div>
        <div class="hero-logo-pill">
          <img src="<?php echo e(asset_url('logos/jis-group.png')); ?>" alt="JIS Group Logo">
          <span class="hero-logo-divider" aria-hidden="true"></span>
          <span class="hero-logo-label">JIS Group</span>
        </div>
        <div class="hero-logo-pill">
          <img src="<?php echo e(asset_url('logos/accred-all.png')); ?>" alt="NAAC, NBA, IQAC, NIRF Accreditations">
        </div>
        <div class="hero-logo-pill">
          <img src="<?php echo e(asset_url('logos/atlantis-springer.svg')); ?>" alt="Atlantis Press, part of Springer Nature">
        </div>
      </div>

      <div class="hero-status-pill">
        <span class="pulse-dot" aria-hidden="true"></span>
        <span><?php echo e($meta['mode']); ?></span>
      </div>

      <p class="hero-edition">3<sup>rd</sup> INTERNATIONAL CONFERENCE ON</p>
      <h1 id="hero-acronym" class="hero-acronym">ACMESGA 2027</h1>
      <p class="hero-subtitle"><?php echo e($meta['titleShort']); ?></p>

      <div class="hero-meta-row">
        <div class="meta-pill">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          <span><strong><?php echo e($meta['dates']); ?></strong></span>
        </div>
        <div class="meta-pill">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          <span><?php echo e($meta['venueShort']); ?></span>
        </div>
        <div class="meta-pill">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span>Depts. of ECE, EE &amp; BME</span>
        </div>
      </div>

      <div class="hero-ctas">
        <a href="<?php echo e($meta['cmtSubmissionUrl']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
          Submit Your Manuscript <span aria-hidden="true">→</span>
        </a>
        <a href="#tracks" class="btn btn-outline">
          Call for Papers <span aria-hidden="true">→</span>
        </a>
        <a href="#dates" class="btn btn-outline">
          Important Dates
        </a>
      </div>

      <div class="hero-secondary-links">
        <button type="button" data-open-poster>🔍 View Official Poster</button>
        <a href="<?php echo e(asset_url('downloads/ACMESGA_2027_Official_Poster.pdf')); ?>" download>📥 Download Official Poster (PDF)</a>
        <a href="<?php echo e(asset_url('downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf')); ?>" download>📄 Download Conference Brochure</a>
      </div>

      <!-- Selectable Live Countdown Timer -->
      <div id="countdown-widget" class="countdown-card" role="region" aria-label="Conference Countdown Timer">
        <div class="countdown-top">
          <span id="cd-heading" class="countdown-label">TIME REMAINING TO FULL PAPER SUBMISSION (31 JAN 2027)</span>
          <div class="countdown-tabs" role="group" aria-label="Select countdown milestone">
            <button type="button" class="countdown-tab active" aria-pressed="true">Full Paper Submission</button>
            <button type="button" class="countdown-tab" aria-pressed="false">Conference Commencement</button>
          </div>
        </div>
        <div class="countdown-grid">
          <div class="countdown-box">
            <div id="cd-days" class="countdown-value">--</div>
            <div class="countdown-unit">Days</div>
          </div>
          <div class="countdown-box">
            <div id="cd-hours" class="countdown-value">--</div>
            <div class="countdown-unit">Hours</div>
          </div>
          <div class="countdown-box">
            <div id="cd-mins" class="countdown-value">--</div>
            <div class="countdown-unit">Minutes</div>
          </div>
          <div class="countdown-box">
            <div id="cd-secs" class="countdown-value">--</div>
            <div class="countdown-unit">Seconds</div>
          </div>
        </div>
        <p id="cd-note" class="countdown-note">Cutoff time displayed as 23:59:59 IST by convention; exact CMT closing hour is subject to official confirmation.</p>
      </div>

      <!-- Verified Highlights Stats Panel -->
      <div class="highlights-strip" aria-label="Conference Highlights">
        <?php foreach ($conf['highlights'] as $h): ?>
          <div class="highlight-item">
            <div class="highlight-value"><?php echo e($h['value']); ?></div>
            <div class="highlight-label"><?php echo e($h['label']); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 2. ABOUT THE CONFERENCE & JISCE -->
  <section id="about" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">About the Conference</span>
        <h2 class="section-title">Interdisciplinary Convergence at JIS College of Engineering</h2>
        <p class="section-subtitle">Uniting researchers, engineers, and practitioners across communication networks, medical electronics, autonomous energy grids, and applied AI.</p>
      </div>

      <div class="about-feature-card">
        <p class="about-lead">
          The <strong>3<sup>rd</sup> International Conference on Advances in Communication, Medical Electronics and Smart Grid Automation (ACMESGA 2027)</strong> is jointly organized by the <strong>Departments of Electronics and Communication Engineering (ECE), Electrical Engineering (EE), and Biomedical Engineering (BME)</strong> at <strong>JIS College of Engineering, Kalyani, India</strong> on <strong>23–24 April 2027</strong> in hybrid mode.
        </p>

        <div class="grid-3">
          <div class="about-subcard">
            <div class="about-subcard-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <h3 style="margin: 0 0 0.4rem 0; font-size: 1.05rem;">Conference Objectives</h3>
            <p style="margin: 0; font-size: 0.88rem; color: var(--text-secondary);">
              Provide a peer-reviewed forum for original research in sensor networks, autonomous power systems, biomedical telemetry, and AI/mathematical modelling.
            </p>
          </div>

          <div class="about-subcard">
            <div class="about-subcard-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
            </div>
            <h3 style="margin: 0 0 0.4rem 0; font-size: 1.05rem;">Host Institution</h3>
            <p style="margin: 0; font-size: 0.88rem; color: var(--text-secondary);">
              JIS College of Engineering (Autonomous), Kalyani — NAAC 'A' Accredited, NBA Accredited, IQAC, and NIRF ranked institution under JIS Group.
            </p>
          </div>

          <div class="about-subcard">
            <div class="about-subcard-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
            </div>
            <h3 style="margin: 0 0 0.4rem 0; font-size: 1.05rem;">Hybrid Participation</h3>
            <p style="margin: 0; font-size: 0.88rem; color: var(--text-secondary);">
              Flexible on-campus sessions in Kalyani, West Bengal alongside virtual presentation access for remote and international contributors.
            </p>
          </div>
        </div>

        <div style="margin-top: 1.5rem; text-align: right;">
          <a href="<?php echo e(base_url('about.php')); ?>" class="btn btn-outline btn-sm">Explore Institutional &amp; Objectives Profile →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. INTERACTIVE TECHNICAL TRACKS -->
  <section id="tracks" class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Technical Domains</span>
        <h2 class="section-title">Conference Tracks</h2>
        <p class="section-subtitle">ACMESGA 2027 invites original, unpublished manuscripts across five specialized technical tracks in exact official sequence.</p>
      </div>

      <?php render_tracks_interactive($conf, false); ?>

      <div style="text-align: center; margin-top: 2rem;">
        <a href="<?php echo e(base_url('call-for-papers.php')); ?>" class="btn btn-outline">View Complete Call for Papers &amp; Author Guidelines →</a>
      </div>
    </div>
  </section>

  <!-- 4. IMPORTANT DATES -->
  <section id="dates" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Conference Schedule</span>
        <h2 class="section-title">Important Dates</h2>
        <p class="section-subtitle">Key deadlines for manuscript submission, peer-review notification, camera-ready upload, and conference dates.</p>
      </div>

      <?php render_dates_grid($conf); ?>
    </div>
  </section>

  <!-- 5. REGISTRATION FEES & INTERACTIVE CALCULATOR -->
  <section id="registration" class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Registration</span>
        <h2 class="section-title">Official Registration Fee Structure</h2>
        <p class="section-subtitle">Transparent tariff schedule for Industry Authors, Academic Authors, and Non-Author Attendees across Indian and International regions.</p>
      </div>

      <?php render_fee_table_and_calculator($conf); ?>

      <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap; margin-top: 2rem;">
        <a href="<?php echo e(base_url('register.php')); ?>" class="btn btn-primary">Open Registration Portal &amp; Guidelines →</a>
        <a href="<?php echo e(base_url('participants.php')); ?>" class="btn btn-outline">Participants Information Hub →</a>
      </div>
    </div>
  </section>

  <!-- 6. OFFICIAL POSTER & SUBMISSION (MICROSOFT CMT + QR) -->
  <section id="submission" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Submissions &amp; Official Poster</span>
        <h2 class="section-title">Microsoft CMT Submission &amp; Conference Poster</h2>
        <p class="section-subtitle">Submit original, unpublished work through Microsoft CMT and access the verified official ACMESGA 2027 poster.</p>
      </div>

      <div class="poster-showcase-grid">
        <div class="poster-frame">
          <img src="<?php echo e(asset_url('images/acmesga-official-poster.png')); ?>" alt="Official ACMESGA 2027 Call for Papers Poster" loading="lazy">
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
          <div class="card">
            <span class="section-tag">Paper Submission</span>
            <h3 style="margin: 0 0 0.5rem 0; font-size: 1.35rem;">Submit via Microsoft CMT</h3>
            <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0 0 1.25rem 0;">
              All manuscripts are managed via Microsoft Conference Management Toolkit (Track ID: <code>ACMESGA2027</code>). Submit original, unpublished work following the submission guidelines.
            </p>

            <div style="display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; margin-bottom: 1.25rem;">
              <div class="qr-card">
                <img src="<?php echo e(asset_url('images/cmt-submission-qr.png')); ?>" alt="Scan to submit to ACMESGA 2027 on Microsoft CMT">
                <span class="qr-caption">Scan to submit</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 0.75rem; flex: 1; min-width: 210px;">
                <a href="<?php echo e($meta['cmtSubmissionUrl']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                  Open Microsoft CMT ↗
                </a>
                <a href="<?php echo e(base_url('submit.php')); ?>" class="btn btn-outline">
                  Submission Guidelines &amp; Templates
                </a>
                <a href="mailto:<?php echo e($meta['email']); ?>" class="btn btn-outline btn-sm">
                  Email: <?php echo e($meta['email']); ?>
                </a>
              </div>
            </div>
          </div>

          <div class="card">
            <h3 style="margin: 0 0 0.5rem 0; font-size: 1.15rem;">Official Poster, Brochure &amp; Manuscript Template</h3>
            <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0 0 1rem 0;">
              Preview the official conference poster or download the Springer Nature manuscript template and conference brochure.
            </p>
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
              <button type="button" class="btn btn-outline-accent btn-sm" data-open-poster>🔍 View Full Poster</button>
              <a href="<?php echo e(asset_url('downloads/ACMESGA_2027_Official_Poster.pdf')); ?>" class="btn btn-outline btn-sm" download>📥 Poster PDF</a>
              <a href="<?php echo e(asset_url('downloads/splnproc2311_mac.docm')); ?>" class="btn btn-primary btn-sm" download>📥 Download Manuscript Template</a>
              <a href="<?php echo e(base_url('downloads.php')); ?>" class="btn btn-outline btn-sm">All Downloads →</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 7. PUBLICATION SECTION -->
  <section id="publication" class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Proceedings &amp; Publication</span>
        <h2 class="section-title">Atlantis Press — Part of Springer Nature</h2>
        <p class="section-subtitle">Published in <em>Advances in Engineering Research</em>.</p>
      </div>

      <div class="card" style="max-width: 900px; margin: 0 auto; text-align: center; padding: 2.25rem;">
        <div style="display: flex; justify-content: center; margin-bottom: 1.5rem;">
          <span class="hero-logo-pill" style="padding: 0.75rem 1.5rem;">
            <img src="<?php echo e(asset_url('logos/atlantis-springer.svg')); ?>" alt="Atlantis Press, part of Springer Nature" style="height: 52px;">
          </span>
        </div>
        <h3 style="margin: 0 0 0.75rem 0; font-size: 1.3rem;">Published in Advances in Engineering Research</h3>
        <p style="font-size: 1rem; color: var(--text-primary); max-width: 720px; margin: 0 auto 1rem auto; line-height: 1.75;">
          “<?php echo e($meta['publicationStatement']); ?>”
        </p>
        <p style="font-size: 0.85rem; color: var(--text-secondary); margin: 0;">
          All manuscripts undergo independent peer review and publisher quality verification prior to consideration.
        </p>
      </div>
    </div>
  </section>

  <!-- 8. KEYNOTE SPEAKERS & ORGANIZING COMMITTEE PREVIEW -->
  <section id="speakers" class="section">
    <div class="container">
      <div class="grid-2" style="align-items: start;">
        <div>
          <span class="section-tag">Plenary Sessions</span>
          <h2 class="section-title" style="font-size: 1.75rem;">Keynote &amp; Invited Speakers</h2>
          <div class="card" style="border-top: 3px solid var(--accent-primary);">
            <p style="font-size: 1.05rem; font-weight: 700; color: var(--accent-primary); margin: 0 0 0.5rem 0;">
              <?php echo e($conf['speakers']['statusMessage']); ?>
            </p>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0 0 1.25rem 0;">
              <?php echo e($conf['speakers']['note']); ?>
            </p>
            <a href="<?php echo e(base_url('speakers.php')); ?>" class="btn btn-outline btn-sm">View Speakers Page →</a>
          </div>
        </div>

        <div id="participants">
          <span class="section-tag">Delegate Guide</span>
          <h2 class="section-title" style="font-size: 1.75rem;">Participants &amp; Presenters</h2>
          <div class="card">
            <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0 0 1rem 0;">
              Dedicated guidance for Authors, Paper Presenters, Academics, Industry Delegates, Research Scholars, Students, Non-Author Attendees, and Indian/International participants.
            </p>
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
              <a href="<?php echo e(base_url('participants.php')); ?>" class="btn btn-primary btn-sm">Open Participants Guide →</a>
              <a href="<?php echo e(base_url('programme.php')); ?>" class="btn btn-outline btn-sm">Programme Status →</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 9. ORGANIZING COMMITTEE LEADERSHIP & CALL FOR REVIEWERS -->
  <section id="committees" class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Governance &amp; Leadership</span>
        <h2 class="section-title">Organizing Committee &amp; Conveners</h2>
        <p class="section-subtitle">Guided by JIS Group leadership, JISCE administration, and the heads of ECE, EE, and BME departments.</p>
      </div>

      <div class="grid-3" style="margin-bottom: 1.5rem;">
        <?php foreach (array_merge($conf['committee']['chiefPatron'], $conf['committee']['generalChair'], $conf['committee']['programmeChair']) as $m) render_committee_card($m, 'leadership', true); ?>
      </div>

      <div class="grid-3" style="margin-bottom: 2rem;">
        <?php foreach ($conf['committee']['conveners'] as $m) render_committee_card($m, 'conveners', true); ?>
      </div>

      <div style="text-align: center; margin-bottom: 3rem;">
        <a href="<?php echo e(base_url('committee.php')); ?>" class="btn btn-primary">Explore Full Committee Hierarchy (01–08) →</a>
      </div>

      <!-- Call for Reviewers -->
      <div id="reviewers" class="card" style="border-left: 4px solid var(--accent-primary); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1.5rem;">
        <div style="flex: 1 1 380px;">
          <span class="section-tag">Peer Review Contribution</span>
          <h3 style="margin: 0 0 0.45rem 0; font-size: 1.35rem;">Call for Reviewers</h3>
          <p style="margin: 0 0 0.45rem 0; color: var(--text-secondary); font-size: 0.94rem;">
            ACMESGA 2027 invites experts from academia, industry, and research organizations to express their interest in contributing to the conference's peer-review process. Interested experts are requested to complete the Reviewer Expression of Interest Form.
          </p>
          <p style="margin: 0; color: var(--text-muted); font-size: 0.85rem;">
            Reviewer enquiries: <a href="mailto:<?php echo e($meta['email']); ?>"><?php echo e($meta['email']); ?></a>
          </p>
        </div>
        <a href="<?php echo e($meta['reviewerFormUrl']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
          Apply as a Reviewer ↗
        </a>
      </div>
    </div>
  </section>

  <!-- 10. VENUE & CONTACT -->
  <section id="venue" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Venue &amp; Contact</span>
        <h2 class="section-title">JIS College of Engineering, Kalyani</h2>
        <p class="section-subtitle">Block A, Phase III, Kalyani, Nadia, West Bengal, PIN - 741235, India</p>
      </div>

      <div class="grid-2" style="align-items: start;">
        <div class="card">
          <img src="<?php echo e(asset_url('images/campus-official.jpg')); ?>" alt="JIS College of Engineering Campus, Kalyani" style="width: 100%; height: 220px; object-fit: cover; border-radius: var(--radius-md); margin-bottom: 1rem;" loading="lazy">
          <h3 style="margin: 0 0 0.5rem 0;">Campus &amp; Connectivity</h3>
          <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0 0 1rem 0;">
            Accessible via Netaji Subhash Chandra Bose International Airport, Kolkata (~45 km), Kalyani Railway Station (~3 km via Sealdah–Ranaghat mainline), and Kalyani Expressway / NH-12.
          </p>
          <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1rem;">
            <span style="font-size: 0.88rem;"><strong>Email:</strong> <?php echo e($meta['email']); ?></span>
            <button type="button" class="btn btn-outline btn-sm" data-copy="<?php echo e($meta['email']); ?>">Copy Email</button>
          </div>
          <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <a href="https://maps.google.com/?q=JIS+College+of+Engineering+Kalyani" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">Open Google Maps ↗</a>
            <a href="<?php echo e(base_url('venue-contact.php')); ?>" class="btn btn-outline-accent btn-sm">Full Travel &amp; Venue Guide →</a>
          </div>
        </div>

        <div id="contact" class="card">
          <h3 style="margin: 0 0 0.45rem 0;">Contact Conference Secretariat</h3>
          <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0 0 1rem 0;">
            Send inquiries regarding tracks, submission guidelines, reviewer applications, or registration.
          </p>
          <form action="<?php echo e(base_url('api/contact.php')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" class="sr-only" aria-hidden="true">
            <div class="form-group">
              <label for="home-name" class="form-label">Full Name *</label>
              <input id="home-name" name="name" type="text" class="form-input" required maxlength="100" placeholder="Your full name">
            </div>
            <div class="form-group">
              <label for="home-email" class="form-label">Email Address *</label>
              <input id="home-email" name="email" type="email" class="form-input" required maxlength="100" placeholder="you@institution.edu">
            </div>
            <div class="form-group">
              <label for="home-subject" class="form-label">Subject *</label>
              <input id="home-subject" name="subject" type="text" class="form-input" required maxlength="150" placeholder="Track query / Reviewer interest / Registration">
            </div>
            <div class="form-group">
              <label for="home-msg" class="form-label">Message *</label>
              <textarea id="home-msg" name="message" rows="3" class="form-textarea" required maxlength="2000" placeholder="Write your message..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message →</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- 11. ACCESSIBLE FAQ ACCORDION -->
  <section id="faq" class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Help &amp; Information</span>
        <h2 class="section-title">Frequently Asked Questions</h2>
        <p class="section-subtitle">Confirmed guidance covering dates, tracks, Microsoft CMT submission, registration tiers, and publication consideration.</p>
      </div>

      <div class="faq-list">
        <?php foreach ($conf['faq'] as $idx => $item): ?>
          <div class="faq-item">
            <button type="button" class="faq-btn" aria-expanded="false" aria-controls="faq-panel-<?php echo $idx; ?>">
              <span><?php echo e($item['q']); ?></span>
              <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-<?php echo $idx; ?>" class="faq-panel" hidden>
              <?php echo e($item['a']); ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
