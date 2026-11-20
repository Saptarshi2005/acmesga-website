<?php
$page_title = "Programme Schedule & Speakers | ACMESGA 2K27 | JIS College of Engineering";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo base_url('index.php'); ?>">Home</a>
      <span>/</span>
      <span>Programme &amp; Speakers</span>
    </div>
    <h1 class="page-title">Conference Programme &amp; Keynote Speakers</h1>
    <p class="page-description">
      Explore the two-day schedule spanning inaugural ceremonies, world-class keynote lectures, parallel technical tracks, and industry panel forums.
    </p>
  </div>
</div>

<main id="main-content">
  <!-- Keynotes -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Distinguished Academics</span>
        <h2>Keynote Speakers</h2>
        <p class="section-lead">World-renowned experts delivering plenary addresses on critical breakthroughs in smart energy, AI, and healthcare technology.</p>
      </div>

      <div class="cards-grid-4">
        <!-- Speaker 1 -->
        <div class="speaker-card">
          <div class="speaker-banner">
            <span class="speaker-badge">Keynote I</span>
            <div class="speaker-avatar-wrap">
              <img src="<?php echo asset_url('images/speakers/speaker-rehtanz.jpg'); ?>" alt="Prof. Christian Rehtanz" style="width: 100%; height: 100%; border-radius: 50%;">
            </div>
            <h3 class="speaker-name">Prof. Dr. Christian Rehtanz</h3>
            <div class="speaker-affiliation">TU Dortmund University, Germany</div>
          </div>
          <div class="speaker-body">
            <span class="speaker-topic-label">Keynote Address:</span>
            <h4 class="speaker-topic-title">"Resilient Smart Grid Automation in High Renewable Penetration"</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: auto;">
              Head of Institute of Energy Systems, TU Dortmund. International expert on dynamic microgrids and grid security.
            </p>
          </div>
        </div>

        <!-- Speaker 2 -->
        <div class="speaker-card">
          <div class="speaker-banner" style="background: linear-gradient(135deg, #064e3b 0%, #047857 100%);">
            <span class="speaker-badge" style="background: #10b981;">Keynote II</span>
            <div class="speaker-avatar-wrap" style="border-color: #34d399;">
              <img src="<?php echo asset_url('images/speakers/speaker-wang.jpg'); ?>" alt="Prof. Wang Lipo" style="width: 100%; height: 100%; border-radius: 50%;">
            </div>
            <h3 class="speaker-name">Prof. Dr. Wang Lipo</h3>
            <div class="speaker-affiliation">NTU Singapore</div>
          </div>
          <div class="speaker-body">
            <span class="speaker-topic-label">Keynote Address:</span>
            <h4 class="speaker-topic-title">"Explainable Deep Learning Models for Complex Medical Electronics"</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: auto;">
              Professor at School of EEE, Nanyang Technological University. Pioneer in neural networks and biomedical informatics.
            </p>
          </div>
        </div>

        <!-- Speaker 3 -->
        <div class="speaker-card">
          <div class="speaker-banner" style="background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 100%);">
            <span class="speaker-badge">Keynote III</span>
            <div class="speaker-avatar-wrap">
              <img src="<?php echo asset_url('images/speakers/speaker-sadhu.jpg'); ?>" alt="Prof. P. K. Sadhu" style="width: 100%; height: 100%; border-radius: 50%;">
            </div>
            <h3 class="speaker-name">Prof. (Dr.) P. K. Sadhu</h3>
            <div class="speaker-affiliation">IIT (ISM) Dhanbad, India</div>
          </div>
          <div class="speaker-body">
            <span class="speaker-topic-label">Keynote Address:</span>
            <h4 class="speaker-topic-title">"Next-Gen Power Converters for Grid-Tied Electric Vehicle Ecosystems"</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: auto;">
              Senior Professor of Electrical Engineering, IIT (ISM) Dhanbad. Specialist in high-efficiency industrial power conversion.
            </p>
          </div>
        </div>

        <!-- Speaker 4 -->
        <div class="speaker-card">
          <div class="speaker-banner" style="background: linear-gradient(135deg, #312e81 0%, #4338ca 100%);">
            <span class="speaker-badge" style="background: #38bdf8;">Industry Keynote</span>
            <div class="speaker-avatar-wrap" style="border-color: #38bdf8;">
              <img src="<?php echo asset_url('images/speakers/speaker-nayak.jpg'); ?>" alt="Dr. Debobrata Nayak" style="width: 100%; height: 100%; border-radius: 50%;">
            </div>
            <h3 class="speaker-name">Dr. Debobrata Nayak</h3>
            <div class="speaker-affiliation">PwC India</div>
          </div>
          <div class="speaker-body">
            <span class="speaker-topic-label">Industry Keynote Address:</span>
            <h4 class="speaker-topic-title">"Securing Critical Infrastructure: Cybersecurity in Sensor Networks &amp; Grids"</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: auto;">
              Director of Cyber Security, PwC India. National advisory member on critical telemetry and infrastructure defense.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Detailed Schedule Tabs -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Chronological Agenda</span>
        <h2>Conference Schedule (April 23–24, 2027)</h2>
        <p class="section-lead">Select Day 1 or Day 2 to inspect plenary speeches, track oral sessions, and venue locations.</p>
      </div>

      <div class="schedule-tabs" role="tablist" aria-label="Schedule Day Tabs">
        <button class="schedule-tab-btn active" data-day="day1" role="tab" aria-selected="true" aria-controls="sched-day-1">
          Day 1: Friday, April 23, 2027
        </button>
        <button class="schedule-tab-btn" data-day="day2" role="tab" aria-selected="false" aria-controls="sched-day-2">
          Day 2: Saturday, April 24, 2027
        </button>
      </div>

      <!-- Day 1 Pane -->
      <div id="sched-day-1" role="tabpanel">
        <div class="session-card">
          <div>
            <div class="session-time">09:00 AM – 10:00 AM</div>
            <div class="session-location">📍 Central Auditorium Foyer</div>
          </div>
          <div>
            <h3 class="session-title">Delegate Registration, Kit Collection &amp; Welcome Refreshment</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">In-person attendee verification and hybrid login desk for online participants.</p>
          </div>
        </div>

        <div class="session-card inaugural">
          <div>
            <div class="session-time">10:00 AM – 11:15 AM</div>
            <div class="session-location">📍 Rabindra Sabhagriha (Main Auditorium)</div>
          </div>
          <div>
            <h3 class="session-title">Official Inaugural Ceremony &amp; Presidential Address</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">Lamp lighting, opening remarks by Principal Prof. (Dr.) Partha Sarkar, address by JIS Group Patrons.</p>
          </div>
        </div>

        <div class="session-card keynote">
          <div>
            <div class="session-time">11:30 AM – 12:30 PM</div>
            <div class="session-location">📍 Rabindra Sabhagriha</div>
          </div>
          <div>
            <h3 class="session-title">Keynote Lecture I: Prof. Dr. Christian Rehtanz (TU Dortmund, Germany)</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">"Resilient Smart Grid Automation in High Renewable Penetration". Chair: Dr. Alok Kumar Shrivastav.</p>
          </div>
        </div>

        <div class="session-card keynote">
          <div>
            <div class="session-time">12:30 PM – 01:30 PM</div>
            <div class="session-location">📍 Rabindra Sabhagriha</div>
          </div>
          <div>
            <h3 class="session-title">Keynote Lecture II: Prof. Dr. Wang Lipo (NTU Singapore)</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">"Explainable Deep Learning Models for Complex Medical Electronics". Chair: Dr. Karabi Ganguly.</p>
          </div>
        </div>

        <div class="session-card">
          <div>
            <div class="session-time">01:30 PM – 02:30 PM</div>
            <div class="session-location">📍 JISCE Banquet Hall</div>
          </div>
          <div>
            <h3 class="session-title">Conference Networking Luncheon</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">Networking opportunity for national and international delegates, faculty, and industry partners.</p>
          </div>
        </div>

        <div class="session-card">
          <div>
            <div class="session-time">02:30 PM – 05:00 PM</div>
            <div class="session-location">📍 Seminar Halls A &amp; B (Hybrid)</div>
          </div>
          <div>
            <h3 class="session-title">Technical Parallel Sessions (Oral Paper Presentations)</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">
              Hall A: Track 01 (AI &amp; Machine Learning) | Hall B: Track 02 (Device &amp; Communication Networks).
            </p>
          </div>
        </div>

        <div class="session-card inaugural">
          <div>
            <div class="session-time">06:30 PM – 08:30 PM</div>
            <div class="session-location">📍 Campus Amphitheatre</div>
          </div>
          <div>
            <h3 class="session-title">Cultural Performance &amp; Conference Gala Dinner</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">Traditional cultural showcase presented by JIS College of Engineering students followed by gala dinner.</p>
          </div>
        </div>
      </div>

      <!-- Day 2 Pane -->
      <div id="sched-day-2" role="tabpanel" style="display: none;">
        <div class="session-card keynote">
          <div>
            <div class="session-time">09:30 AM – 10:30 AM</div>
            <div class="session-location">📍 Rabindra Sabhagriha</div>
          </div>
          <div>
            <h3 class="session-title">Keynote Lecture III: Prof. (Dr.) P. K. Sadhu (IIT ISM Dhanbad)</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">"Next-Gen Power Converters for Grid-Tied Electric Vehicle Ecosystems".</p>
          </div>
        </div>

        <div class="session-card keynote">
          <div>
            <div class="session-time">10:30 AM – 11:30 AM</div>
            <div class="session-location">📍 Rabindra Sabhagriha</div>
          </div>
          <div>
            <h3 class="session-title">Industry Keynote IV: Dr. Debobrata Nayak (Director Cyber Security, PwC)</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">"Securing Critical Infrastructure: Cybersecurity in Sensor Networks and Smart Grids".</p>
          </div>
        </div>

        <div class="session-card">
          <div>
            <div class="session-time">11:45 AM – 01:30 PM</div>
            <div class="session-location">📍 Seminar Halls A &amp; B</div>
          </div>
          <div>
            <h3 class="session-title">Technical Parallel Sessions: Tracks 03 &amp; 04</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">
              Hall A: Track 03 (Energy Engineering &amp; Autonomous Systems) | Hall B: Track 04 (Signal Processing &amp; Medical Electronics).
            </p>
          </div>
        </div>

        <div class="session-card inaugural">
          <div>
            <div class="session-time">04:00 PM – 05:30 PM</div>
            <div class="session-location">📍 Rabindra Sabhagriha</div>
          </div>
          <div>
            <h3 class="session-title">Valedictory Ceremony, Best Paper Awards &amp; Formal Closing</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">Announcement of Best Paper Awards across all 5 tracks, presentation of certificates, and valedictory address.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
