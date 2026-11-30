<?php
$page_title = "ACMESGA 2K27 | International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

// Fetch active announcements from database
$db = get_db_connection();
$announcements = [];
try {
    $stmt = $db->query("SELECT * FROM announcements WHERE is_active = 1 ORDER BY id DESC LIMIT 5");
    $announcements = $stmt->fetchAll();
} catch (Exception $e) {
    // fallback if table query error
}
?>

<!-- Announcement Marquee Bar -->
<div class="bulletin-bar" role="region" aria-label="Conference Announcements">
  <div class="container bulletin-inner">
    <span class="bulletin-badge">Latest Announcement</span>
    <div class="bulletin-text">
      <?php if (!empty($announcements)): ?>
        <?php foreach ($announcements as $ann): ?>
          <strong>[<?php echo htmlspecialchars($ann['badge']); ?>]</strong> <?php echo htmlspecialchars($ann['content']); ?> &nbsp;&nbsp;|&nbsp;&nbsp;
        <?php endforeach; ?>
      <?php else: ?>
        <strong>Call for Papers Active:</strong> Submissions open for ACMESGA 2K27 across all 5 tracks. Full paper deadline: <strong>January 31, 2027</strong>.
      <?php endif; ?>
    </div>
  </div>
</div>

<main id="main-content">
  <!-- Hero Section -->
  <section class="hero-section" aria-labelledby="hero-title">
    <div class="hero-pattern-overlay"></div>
    <div class="container hero-grid">
      <div class="hero-content">
        <div class="hero-edition-pill">
          <span>★</span> 3rd International Edition • Hybrid In-Person &amp; Virtual
        </div>
        <h1 id="hero-title" class="hero-title">
          Advances in Communication, Medical Electronics &amp; <span>Smart Grid Automation</span>
        </h1>
        <p class="hero-subtitle">
          An International Conference uniting global researchers, engineers, and healthcare pioneers to advance AI-driven solutions for sustainable electrical, biomedical, and communication systems.
        </p>

        <div class="hero-meta-strip">
          <div class="meta-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <div><strong>Dates:</strong> <?php echo CONF_DATES; ?></div>
          </div>
          <div class="meta-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            <div><strong>Venue:</strong> JIS College of Engineering, Kalyani, India</div>
          </div>
          <div class="meta-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            <div><strong>Organizers:</strong> Depts. of ECE, EE &amp; BME</div>
          </div>
        </div>

        <div class="hero-actions">
          <a href="<?php echo base_url('submit.php'); ?>" class="btn btn-accent">Submit Paper (Direct / CMT)</a>
          <a href="<?php echo base_url('call-for-papers.php'); ?>" class="btn btn-outline-white">Explore Research Tracks</a>
          <a href="<?php echo base_url('submission-status.php'); ?>" class="btn btn-outline-white">Track Paper Status</a>
        </div>
      </div>

      <!-- Hero Right Card: Live Countdown & Priority Milestone -->
      <div class="hero-card">
        <div class="hero-card-header">
          <h3>Conference Countdown</h3>
          <p>Convenes at JISCE Kalyani in:</p>
        </div>

        <div class="countdown-grid" aria-live="polite">
          <div class="countdown-box">
            <span id="cd-days" class="countdown-number">--</span>
            <span class="countdown-label">Days</span>
          </div>
          <div class="countdown-box">
            <span id="cd-hours" class="countdown-number">--</span>
            <span class="countdown-label">Hours</span>
          </div>
          <div class="countdown-box">
            <span id="cd-minutes" class="countdown-number">--</span>
            <span class="countdown-label">Minutes</span>
          </div>
          <div class="countdown-box">
            <span id="cd-seconds" class="countdown-number">--</span>
            <span class="countdown-label">Seconds</span>
          </div>
        </div>

        <div class="hero-card-milestone">
          <div class="milestone-info">
            <span class="milestone-title">Submission Window</span>
            <span class="milestone-date">January 31, 2027</span>
          </div>
          <span class="milestone-status">Accepting Papers</span>
        </div>

        <div style="display: flex; gap: 0.75rem;">
          <a href="<?php echo asset_url('downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf'); ?>" class="btn btn-outline btn-sm" style="flex:1;" download>
            📄 2027 Brochure
          </a>
          <button id="btn-add-calendar" class="btn btn-primary btn-sm" style="flex:1;">
            📅 Add to Calendar
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Statistics Strip -->
  <section class="stats-strip" aria-label="Conference Metrics">
    <div class="container stats-grid">
      <div class="stat-item">
        <span class="stat-number">5</span>
        <span class="stat-label">Interdisciplinary Tracks</span>
      </div>
      <div class="stat-item">
        <span class="stat-number">25+</span>
        <span class="stat-label">Global Advisory Universities</span>
      </div>
      <div class="stat-item">
        <span class="stat-number">100%</span>
        <span class="stat-label">Double-Blind Peer Review</span>
      </div>
      <div class="stat-item">
        <span class="stat-number">2</span>
        <span class="stat-label">Successful Past Editions</span>
      </div>
    </div>
  </section>

  <!-- Overview & Welcome from General Chair -->
  <section class="section">
    <div class="container">
      <div class="cards-grid-2" style="align-items: center;">
        <div>
          <span class="section-subtitle">Leadership Welcome</span>
          <h2>Message from the General Chair &amp; Principal</h2>
          <p style="font-size: 1.05rem; line-height: 1.7; color: var(--text-muted);">
            "It is an immense privilege to welcome researchers, innovators, and practitioners from around the globe to the 3rd International Conference on Advances in Communication, Medical Electronics &amp; Smart Grid Automation (<strong>ACMESGA 2K27</strong>). Hosted in our green campus in Kalyani, this conference represents our institutional dedication to multidisciplinary engineering that directly addresses pressing global challenges in energy sustainability, healthcare telemetry, and secure communications."
          </p>
          <div style="display: flex; align-items: center; gap: 1rem; margin-top: 1.5rem;">
            <img src="<?php echo asset_url('images/chair-partha.svg'); ?>" alt="Prof. Partha Sarkar" style="width: 54px; height: 54px; border-radius: 50%;">
            <div>
              <strong style="color: var(--primary-900); font-size: 1.05rem; display: block;">Prof. (Dr.) Partha Sarkar</strong>
              <span style="color: var(--text-subtle); font-size: 0.88rem;">Principal, JIS College of Engineering &amp; General Chair</span>
            </div>
          </div>
        </div>
        <div>
          <div class="card" style="border-top: 4px solid var(--accent-gold-500); background: #ffffff;">
            <h3 style="margin-bottom: 1rem; color: var(--primary-900);">Why Participate in ACMESGA 2K27?</h3>
            <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.85rem;">
              <li style="display: flex; gap: 0.75rem; font-size: 0.95rem; color: var(--text-muted);">
                <span style="color: var(--tech-emerald-600); font-weight: bold;">✔</span>
                <span><strong>Publication Partner:</strong> Accepted and presented papers will be submitted for consideration by <strong>Atlantis Press, part of Springer Nature</strong>, to be published in <strong>Advances in Engineering Research</strong>.</span>
              </li>
              <li style="display: flex; gap: 0.75rem; font-size: 0.95rem; color: var(--text-muted);">
                <span style="color: var(--tech-emerald-600); font-weight: bold;">✔</span>
                <span><strong>Tri-Departmental Synergy:</strong> Co-organized by Electrical (EE), Electronics &amp; Communication (ECE), and Biomedical (BME) engineering departments.</span>
              </li>
              <li style="display: flex; gap: 0.75rem; font-size: 0.95rem; color: var(--text-muted);">
                <span style="color: var(--tech-emerald-600); font-weight: bold;">✔</span>
                <span><strong>Flexible Hybrid Presentation:</strong> Present in-person at our Kalyani campus or remotely via interactive virtual sessions for overseas authors.</span>
              </li>
              <li style="display: flex; gap: 0.75rem; font-size: 0.95rem; color: var(--text-muted);">
                <span style="color: var(--tech-emerald-600); font-weight: bold;">✔</span>
                <span><strong>Distinguished Keynotes:</strong> Learn from world-renowned authorities from TU Dortmund, NTU Singapore, IITs, and industry leaders from PwC and GE.</span>
              </li>
            </ul>
            <div style="margin-top: 1.5rem; display: flex; gap: 1rem;">
              <a href="<?php echo base_url('about.php'); ?>" class="btn btn-outline btn-sm">Institutional Profile →</a>
              <a href="<?php echo base_url('submit.php'); ?>" class="btn btn-primary btn-sm">Submit Manuscript →</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Research Tracks Highlight -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Conference Scope</span>
        <h2>Five Interdisciplinary Research Tracks</h2>
        <p class="section-lead">ACMESGA 2K27 solicits original research contributions across five specialized technical tracks.</p>
      </div>

      <div class="cards-grid-3">
        <div class="track-card">
          <div class="track-header">
            <span class="track-number">01</span>
            <span class="track-dept">ECE Dept</span>
          </div>
          <h3 class="track-title">Device, Communication &amp; Sensor Networks</h3>
          <p class="track-desc">Next-Gen 5G/6G Networks, IoT Architectures, Wireless Sensors, Antenna Design, Smart Cities, and Satellite Communications.</p>
          <a href="<?php echo base_url('call-for-papers.php#track-1'); ?>" class="btn btn-outline btn-sm" style="margin-top:auto;">Track Details &amp; CFP →</a>
        </div>

        <div class="track-card">
          <div class="track-header">
            <span class="track-number">02</span>
            <span class="track-dept">EE Dept</span>
          </div>
          <h3 class="track-title">Energy Engineering &amp; Autonomous System</h3>
          <p class="track-desc">Smart Grid Automation, Renewable Energy, Power Electronics, EV Powertrains, Battery Management, and Robotics.</p>
          <a href="<?php echo base_url('call-for-papers.php#track-2'); ?>" class="btn btn-outline btn-sm" style="margin-top:auto;">Track Details &amp; CFP →</a>
        </div>

        <div class="track-card">
          <div class="track-header">
            <span class="track-number">03</span>
            <span class="track-dept">BME Dept</span>
          </div>
          <h3 class="track-title">Signal Processing &amp; Medical Electronics</h3>
          <p class="track-desc">Biomedical Signal Processing (ECG/EEG), Health Informatics, Medical Imaging, Wearables, and Neural Engineering.</p>
          <a href="<?php echo base_url('call-for-papers.php#track-3'); ?>" class="btn btn-outline btn-sm" style="margin-top:auto;">Track Details &amp; CFP →</a>
        </div>

        <div class="track-card">
          <div class="track-header">
            <span class="track-number">04</span>
            <span class="track-dept">ECE &amp; CSE</span>
          </div>
          <h3 class="track-title">AI &amp; ML &amp; Mathematical Models</h3>
          <p class="track-desc">Deep Learning, NLP, Computer Vision, Explainable AI (XAI), Quantum Computing, and AI for Healthcare diagnostics.</p>
          <a href="<?php echo base_url('call-for-papers.php#track-4'); ?>" class="btn btn-outline btn-sm" style="margin-top:auto;">Track Details &amp; CFP →</a>
        </div>

        <div class="track-card">
          <div class="track-header">
            <span class="track-number">05</span>
            <span class="track-dept">Interdisciplinary</span>
          </div>
          <h3 class="track-title">Recent Trends in Science and Technology</h3>
          <p class="track-desc">Cybersecurity, Blockchain, Nanotechnology, Augmented Reality (AR/VR), Digital Twins, and Sustainable Green Computing.</p>
          <a href="<?php echo base_url('call-for-papers.php#track-5'); ?>" class="btn btn-outline btn-sm" style="margin-top:auto;">Track Details &amp; CFP →</a>
        </div>

        <!-- Quick Submission Card -->
        <div class="track-card" style="background: linear-gradient(135deg, var(--primary-900), var(--primary-800)); color: #ffffff;">
          <div class="track-header">
            <span class="track-number" style="color: var(--accent-gold-400);">PORTAL</span>
            <span class="track-dept" style="background: rgba(255,255,255,0.15); color: #ffffff;">Peer Review</span>
          </div>
          <h3 class="track-title" style="color: #ffffff;">Submit Your Manuscript</h3>
          <p class="track-desc" style="color: #cbd5e1;">Submit manuscripts directly through our full-stack portal with automatic tracking code generation.</p>
          <a href="<?php echo base_url('submit.php'); ?>" class="btn btn-accent btn-sm" style="margin-top:auto;">Go to Submission Portal →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Key Milestone Snapshot -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Mark Your Calendar</span>
        <h2>Important Deadlines &amp; Milestones</h2>
        <p class="section-lead">Adhere to the official 2027 timeline to ensure inclusion in the conference schedule and proceedings.</p>
      </div>

      <div class="timeline-container">
        <div class="timeline-item active">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <div class="timeline-content">
              <h3 class="timeline-title">Full Paper Submission Deadline</h3>
              <p class="timeline-desc">Submit complete 6–8 page manuscripts via submission portal or Microsoft CMT.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date">January 31, 2027</span>
              <span class="status-pill status-active">Active Deadline</span>
            </div>
          </div>
        </div>

        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <div class="timeline-content">
              <h3 class="timeline-title">Notification of Acceptance</h3>
              <p class="timeline-desc">Double-blind peer review outcomes communicated to authors.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date">February 15, 2027</span>
              <span class="status-pill status-upcoming">Scheduled</span>
            </div>
          </div>
        </div>

        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <div class="timeline-content">
              <h3 class="timeline-title">Camera-Ready Paper &amp; Registration</h3>
              <p class="timeline-desc">Final paper upload incorporating reviewer comments and registration.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date">March 15, 2027</span>
              <span class="status-pill status-upcoming">Scheduled</span>
            </div>
          </div>
        </div>

        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <div class="timeline-content">
              <h3 class="timeline-title">Conference Inauguration &amp; Sessions</h3>
              <p class="timeline-desc">Two full days of keynotes, paper presentations, and panels.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date">April 23 – 24, 2027</span>
              <span class="status-pill status-confirmed">Confirmed Date</span>
            </div>
          </div>
        </div>
      </div>

      <div style="text-align: center; margin-top: 2.5rem;">
        <a href="<?php echo base_url('dates.php'); ?>" class="btn btn-primary">View Complete Schedule &amp; Export iCal →</a>
      </div>
    </div>
  </section>

  <!-- Publication Partner -->
  <section class="section section-alt" style="border-top: 1px solid var(--surface-border);">
    <div class="container" style="text-align: center;">
      <span class="section-subtitle">Publication Partner</span>
      <h2>Proceedings in Advances in Engineering Research</h2>
      <p class="section-lead" style="margin-bottom: 2rem;">
        In accordance with our commitment to rigorous academic review, accepted and presented papers will be submitted for consideration by <strong>Atlantis Press, part of Springer Nature</strong>, to be published in <strong>Advances in Engineering Research</strong>.
      </p>

      <div style="display: flex; justify-content: center; align-items: center; gap: 2.5rem; flex-wrap: wrap; margin-bottom: 2.25rem;">
        <div style="background: #ffffff; padding: 14px 28px; border-radius: var(--radius-md); border: 1px solid var(--surface-border); box-shadow: var(--shadow-sm); display: inline-flex; align-items: center; justify-content: center;">
          <img src="<?php echo asset_url('images/partner-atlantis.svg'); ?>" alt="Atlantis Press, part of Springer Nature - Published in Advances in Engineering Research" style="height: 56px; width: auto; display: block;">
        </div>
        <div style="background: #ffffff; padding: 14px 28px; border-radius: var(--radius-md); border: 1px solid var(--surface-border); box-shadow: var(--shadow-sm); display: inline-flex; align-items: center; justify-content: center;">
          <img src="<?php echo asset_url('images/partner-cmt.svg'); ?>" alt="Microsoft CMT Review Portal" style="height: 48px; width: auto; display: block;">
        </div>
      </div>

      <div class="callout-box callout-info" style="max-width: 820px; margin: 0 auto; text-align: left;">
        <div class="callout-title">
          <span>ℹ</span> Official Publication Partner Notice
        </div>
        <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">
          Accepted and presented papers will be submitted for consideration by Atlantis Press, part of Springer Nature, subject to the publisher’s scope and quality requirements. Conference proceedings are published in <strong>Advances in Engineering Research</strong>.
        </p>
      </div>
    </div>
  </section>

  <!-- Call for Reviewers Callout -->
  <section class="section" style="background: #ffffff; border-top: 1px solid var(--surface-border);">
    <div class="container">
      <div style="background: linear-gradient(135deg, var(--primary-900), #0d2847); border-radius: var(--radius-lg); padding: 2.5rem; color: #ffffff; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;">
        <div style="max-width: 750px;">
          <span class="badge badge-gold" style="margin-bottom: 0.75rem; display: inline-block;">Technical Program Committee</span>
          <h2 style="color: #ffffff; margin-bottom: 0.5rem; font-size: 1.6rem;">Call for Reviewers</h2>
          <p style="color: #cbd5e1; font-size: 0.98rem; margin-bottom: 0.5rem; line-height: 1.6;">
            Experts from academia, industry, and research organizations are invited to express interest in reviewing manuscripts for <strong>ACMESGA 2027</strong>.
          </p>
          <p style="color: var(--accent-gold-400); font-size: 0.92rem; font-weight: 600; margin-bottom: 0;">
            For reviewer enquiries, contact: <a href="mailto:acmesga@jiscollege.ac.in" style="color: var(--accent-gold-400); text-decoration: underline;">acmesga@jiscollege.ac.in</a>
          </p>
        </div>
        <div>
          <a href="mailto:acmesga@jiscollege.ac.in?subject=ACMESGA%202027%20-%20Reviewer%20Expression%20of%20Interest" class="btn btn-accent">
            ✉️ Express Interest in Reviewing
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
