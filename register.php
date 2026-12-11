<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Registration & Fees | ' . $meta['acronym'];
$page_desc = 'Official ACMESGA 2027 registration fee schedule (Industry, Academics, Non-Author/Attendee across India and Other Countries) and interactive 12-combination fee calculator.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Registration</span>
      </div>
      <span class="section-tag">Delegate Tariff</span>
      <h1 class="section-title">Registration &amp; Official Fee Structure</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        Camera-ready submission &amp; registration milestone: <strong>15 March 2027</strong>
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <?php render_fee_table_and_calculator($conf); ?>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="grid-2">
        <div class="card">
          <span class="section-tag">Payment &amp; Portal Status</span>
          <h2 style="margin: 0 0 0.5rem 0; font-size: 1.35rem;">Payment Instructions</h2>
          <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0 0 1rem 0;">
            Official payment instructions, institutional remittance/bank transfer details, Early Bird cutoff date, and the registration form portal URL are currently <strong>awaiting official confirmation</strong> from the JIS College of Engineering conference secretariat.
          </p>
          <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0;">
            Do not remit funds to any unverified third-party link. Confirmed payment channels will be announced directly on this page and via <a href="mailto:<?php echo e($meta['email']); ?>"><?php echo e($meta['email']); ?></a>.
          </p>
        </div>

        <div class="card">
          <span class="section-tag">Next Steps</span>
          <h2 style="margin: 0 0 0.5rem 0; font-size: 1.35rem;">Registration Guidance</h2>
          <ul style="margin: 0 0 1rem 0; padding-left: 1.2rem; color: var(--text-secondary); font-size: 0.9rem;">
            <li style="margin-bottom: 0.45rem;">Paper submission and author registration are distinct workflows.</li>
            <li style="margin-bottom: 0.45rem;">Submit full manuscripts first via Microsoft CMT by <strong>31 January 2027</strong>.</li>
            <li style="margin-bottom: 0.45rem;">Review <a href="<?php echo e(base_url('participants.php')); ?>">Participant Categories</a> for presenter and attendee eligibility.</li>
            <li>For registration enquiries, contact <a href="mailto:<?php echo e($meta['email']); ?>"><?php echo e($meta['email']); ?></a>.</li>
          </ul>
          <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <a href="<?php echo e(base_url('submit.php')); ?>" class="btn btn-outline btn-sm">Go to Paper Submission (CMT) →</a>
            <a href="<?php echo e(base_url('venue-contact.php#contact')); ?>" class="btn btn-primary btn-sm">Contact Secretariat →</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
