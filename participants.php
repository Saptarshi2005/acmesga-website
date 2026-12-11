<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Participants Guide | ' . $meta['acronym'];
$page_desc = 'Information and guidelines for authors, presenters, academics, industry participants, students, and non-author attendees at ACMESGA 2027.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Participants</span>
      </div>
      <span class="section-tag">Delegate &amp; Author Hub</span>
      <h1 class="section-title">Participants &amp; Presenter Guidelines</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        Structured guidance for Authors, Presenters, Academics, Industry Delegates, Research Scholars, Students, and Non-Author Attendees participating from India and abroad.
      </p>
    </div>
  </section>

  <!-- Participant Categories -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Who Can Participate</span>
        <h2 class="section-title">Participant Categories</h2>
        <p class="section-subtitle">ACMESGA 2027 welcomes contributions and participation in hybrid mode across all academic, research, and industrial backgrounds.</p>
      </div>

      <div class="grid-3">
        <article class="card card-hover">
          <span class="track-badge" style="margin-bottom: 0.75rem;">Authors &amp; Presenters</span>
          <h3 style="margin: 0 0 0.5rem 0;">Paper Presenters</h3>
          <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0;">
            Submit original, unpublished manuscripts via Microsoft CMT. At least one author of an accepted manuscript must register and present the work in-person or virtually.
          </p>
        </article>

        <article class="card card-hover">
          <span class="track-badge" style="margin-bottom: 0.75rem;">Academics &amp; Scholars</span>
          <h3 style="margin: 0 0 0.5rem 0;">Faculty, PhD &amp; Students</h3>
          <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0;">
            Academic authors qualify under the Academics (Author) tariff tier (₹9,000 Early Bird / ₹10,000 Late for India; $150 Early Bird / $275 Late for Other Countries).
          </p>
        </article>

        <article class="card card-hover">
          <span class="track-badge" style="margin-bottom: 0.75rem;">Industry R&amp;D</span>
          <h3 style="margin: 0 0 0.5rem 0;">Industry Participants</h3>
          <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0;">
            Engineers, R&amp;D scientists, and corporate practitioners presenting applied research or attending technical sessions under the Industry (Author) or Attendee categories.
          </p>
        </article>

        <article class="card card-hover">
          <span class="track-badge" style="margin-bottom: 0.75rem;">Non-Author Delegates</span>
          <h3 style="margin: 0 0 0.5rem 0;">Non-Author Attendees</h3>
          <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0;">
            Students, listeners, and non-author delegates attending sessions without presenting a paper (₹1,000 for Indian participants; $100 for Other Countries).
          </p>
        </article>

        <article class="card card-hover">
          <span class="track-badge" style="margin-bottom: 0.75rem;">Domestic</span>
          <h3 style="margin: 0 0 0.5rem 0;">Indian Participants</h3>
          <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0;">
            Domestic delegates may attend on-campus at JIS College of Engineering, Kalyani (near Kolkata) or join virtual sessions; fees are denominated in INR (₹).
          </p>
        </article>

        <article class="card card-hover">
          <span class="track-badge" style="margin-bottom: 0.75rem;">Overseas</span>
          <h3 style="margin: 0 0 0.5rem 0;">International Participants</h3>
          <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0;">
            International delegates benefit from hybrid virtual presentation options and USD ($) fee tiers across Industry, Academic, and Non-Author categories.
          </p>
        </article>
      </div>
    </div>
  </section>

  <!-- Participation, Presentation & Ethics Instructions -->
  <section class="section section-alt">
    <div class="container">
      <div class="grid-2">
        <div class="card">
          <span class="section-tag">Participation Rules</span>
          <h2 style="margin: 0 0 0.75rem 0; font-size: 1.35rem;">Submission &amp; Presentation Instructions</h2>
          <ul style="margin: 0; padding-left: 1.2rem; color: var(--text-secondary); font-size: 0.9rem;">
            <li style="margin-bottom: 0.5rem;"><strong style="color: var(--text-primary);">Originality:</strong> Submit original, unpublished work not under concurrent review elsewhere.</li>
            <li style="margin-bottom: 0.5rem;"><strong style="color: var(--text-primary);">Review Process:</strong> Manuscripts are submitted via Microsoft CMT (Track ID: <code>ACMESGA2027</code>) and undergo peer review.</li>
            <li style="margin-bottom: 0.5rem;"><strong style="color: var(--text-primary);">Presentation Modes:</strong> Hybrid mode — physical oral presentations in Kalyani, India or online live presentation for remote/overseas presenters.</li>
            <li style="margin-bottom: 0.5rem;"><strong style="color: var(--text-primary);">Publication Policy:</strong> <?php echo e($meta['publicationStatement']); ?></li>
            <li><strong style="color: var(--text-primary);">Session Timings:</strong> Exact oral/virtual presentation slot durations and hall assignments will be released after camera-ready registration (15 March 2027).</li>
          </ul>
        </div>

        <div class="card">
          <span class="section-tag">Registration &amp; Resources</span>
          <h2 style="margin: 0 0 0.75rem 0; font-size: 1.35rem;">Fees, Dates &amp; Downloads</h2>
          <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0 0 1rem 0;">
            Verify your applicable category using the official fee calculator and download the poster, brochure, and manuscript templates.
          </p>
          <div style="display: flex; flex-direction: column; gap: 0.65rem;">
            <a href="<?php echo e(base_url('register.php')); ?>" class="btn btn-primary btn-sm">Open Registration Fees &amp; Calculator →</a>
            <a href="<?php echo e(base_url('submit.php')); ?>" class="btn btn-outline btn-sm">Paper Submission (Microsoft CMT &amp; QR) →</a>
            <a href="<?php echo e(base_url('downloads.php')); ?>" class="btn btn-outline btn-sm">Official Poster &amp; Templates →</a>
            <a href="mailto:<?php echo e($meta['email']); ?>?subject=ACMESGA%202027%20Participant%20Enquiry" class="btn btn-outline-accent btn-sm">Enquiries: <?php echo e($meta['email']); ?> ↗</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Important Dates Strip -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Schedule</span>
        <h2 class="section-title">Key Dates for Participants</h2>
      </div>
      <?php render_dates_grid($conf); ?>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
