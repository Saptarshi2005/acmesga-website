<?php
$page_title = "Important Dates & Deadlines | ACMESGA 2K27 | JIS College of Engineering";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo base_url('index.php'); ?>">Home</a>
      <span>/</span>
      <span>Important Dates</span>
    </div>
    <h1 class="page-title">Important Dates &amp; Milestones</h1>
    <p class="page-description">
      Key deadlines for paper submission, peer review notifications, camera-ready uploads, and the official conference days.
    </p>
  </div>
</div>

<main id="main-content">
  <section class="section">
    <div class="container">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 3rem; background: #ffffff; padding: 1.25rem 1.75rem; border-radius: var(--radius-md); border: 1px solid var(--surface-border); box-shadow: var(--shadow-sm);">
        <div>
          <strong style="color: var(--primary-900); font-size: 1.1rem; display: block;">Conference Edition 2027 Schedule</strong>
          <span style="color: var(--text-muted); font-size: 0.9rem;">Confirmed schedule verified with JIS College of Engineering Conference Secretariat.</span>
        </div>
        <div>
          <button id="btn-add-calendar" class="btn btn-primary btn-sm">
            📅 Add All Dates to Calendar (.ics)
          </button>
        </div>
      </div>

      <!-- Timeline -->
      <div class="timeline-container">
        <!-- Milestone 1 -->
        <div class="timeline-item completed">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <div class="timeline-content">
              <h3 class="timeline-title">Call for Papers &amp; Portal Opening</h3>
              <p class="timeline-desc">Initial call for research contributions announced across all 5 technical tracks.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date">October 01, 2026</span>
              <span class="status-pill status-completed">Completed</span>
            </div>
          </div>
        </div>

        <!-- Milestone 2 (Active) -->
        <div class="timeline-item active">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <div class="timeline-content">
              <h3 class="timeline-title">Full Paper Submission Deadline</h3>
              <p class="timeline-desc">Submission of complete research manuscripts (6 to 8 pages) via submission portal.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date">January 31, 2027</span>
              <span class="status-pill status-active">Currently Active</span>
            </div>
          </div>
        </div>

        <!-- Milestone 3 -->
        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <div class="timeline-content">
              <h3 class="timeline-title">Peer Review Acceptance Notification</h3>
              <p class="timeline-desc">Formal decision letters and detailed peer-review evaluations emailed to corresponding authors.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date">February 15, 2027</span>
              <span class="status-pill status-upcoming">Scheduled</span>
            </div>
          </div>
        </div>

        <!-- Milestone 4 -->
        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <div class="timeline-content">
              <h3 class="timeline-title">Camera-Ready Paper Submission</h3>
              <p class="timeline-desc">Final revised manuscripts incorporating reviewer feedback and author copyright forms due.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date">March 15, 2027</span>
              <span class="status-pill status-upcoming">Scheduled</span>
            </div>
          </div>
        </div>

        <!-- Milestone 5 -->
        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <div class="timeline-content">
              <h3 class="timeline-title">Early Bird Registration Deadline</h3>
              <p class="timeline-desc">Discounted registration tariff cutoff for authors of accepted papers.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date">March 15, 2027</span>
              <span class="status-pill status-upcoming">Scheduled</span>
            </div>
          </div>
        </div>

        <!-- Milestone 6 -->
        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <div class="timeline-content">
              <h3 class="timeline-title">Final Registration Closing</h3>
              <p class="timeline-desc">Mandatory author registration deadline for inclusion in presentation slots and proceedings.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date">March 31, 2027</span>
              <span class="status-pill status-upcoming">Scheduled</span>
            </div>
          </div>
        </div>

        <!-- Milestone 7 (Conference) -->
        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-card" style="border: 2px solid var(--tech-emerald-600); background: #f0fdf4;">
            <div class="timeline-content">
              <h3 class="timeline-title" style="color: var(--tech-emerald-700);">ACMESGA 2K27 Conference Days</h3>
              <p class="timeline-desc">Inaugural ceremony, 4 Keynote addresses, 12 parallel technical oral sessions, and gala dinner.</p>
            </div>
            <div class="timeline-date-badge">
              <span class="timeline-date" style="color: var(--tech-emerald-700);">April 23 – 24, 2027</span>
              <span class="status-pill status-confirmed">Confirmed Event</span>
            </div>
          </div>
        </div>
      </div>

      <div class="cards-grid-2" style="margin-top: 3.5rem;">
        <div class="card">
          <h3 style="color: var(--primary-900); margin-bottom: 0.75rem;">Timezone &amp; Cutoff Protocol</h3>
          <p style="font-size: 0.92rem; color: var(--text-muted); line-height: 1.6;">
            All stated submission and registration deadlines follow <strong>Indian Standard Time (IST, UTC+05:30)</strong> at 23:59 hours. The submission portal automatically closes manuscript intake upon reaching the cutoff timestamp.
          </p>
        </div>
        <div class="card">
          <h3 style="color: var(--primary-900); margin-bottom: 0.75rem;">Ready to Submit?</h3>
          <p style="font-size: 0.92rem; color: var(--text-muted); line-height: 1.6;">
            Submit your manuscript to receive an instant tracking code and monitor peer review milestones in real time.
          </p>
          <a href="<?php echo base_url('submit.php'); ?>" class="btn btn-primary btn-sm" style="margin-top: 0.5rem;">Go to Paper Submission →</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
