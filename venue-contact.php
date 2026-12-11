<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/components.php';

$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$page_title = 'Venue & Contact | ' . $meta['acronym'];
$page_desc = 'JIS College of Engineering, Kalyani campus directions, hybrid venue guide, and official ACMESGA 2027 contact form (acmesga@jiscollege.ac.in).';
require_once __DIR__ . '/includes/header.php';
$flash = get_flash();
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(base_url('index.php')); ?>">Home</a> / <span>Venue &amp; Contact</span>
      </div>
      <span class="section-tag">Campus &amp; Secretariat</span>
      <h1 class="section-title">Conference Venue &amp; Contact</h1>
      <p class="section-subtitle" style="margin: 0 auto;">
        <?php echo e($meta['venueFull']); ?> &bull; <?php echo e($meta['mode']); ?>
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <?php if ($flash): ?>
        <div class="flash-banner <?php echo $flash['type'] === 'success' ? 'flash-success' : 'flash-warning'; ?>" role="alert">
          <?php echo e($flash['message']); ?>
        </div>
      <?php endif; ?>

      <div class="grid-2" style="margin-bottom: 2.5rem; align-items: center;">
        <div>
          <img src="<?php echo e(asset_url('images/campus-official.jpg')); ?>" alt="JIS College of Engineering Campus, Kalyani" style="width: 100%; border-radius: var(--radius-card); border: 1px solid var(--border-default);">
        </div>
        <div class="card">
          <span class="section-tag">Venue Address</span>
          <h2 style="margin: 0 0 0.5rem 0;"><?php echo e($meta['institution']); ?></h2>
          <p style="color: var(--text-primary); margin: 0 0 1rem 0;">
            <?php echo e($meta['venueAddress']); ?>
          </p>
          <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0 0 1.25rem 0;">
            <strong>Hybrid Mode:</strong> Physical sessions will be hosted at the Kalyani campus alongside virtual presentation links for remote delegates.
          </p>
          <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <a href="https://maps.google.com/?q=JIS+College+of+Engineering+Kalyani" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">View Campus on Google Maps ↗</a>
            <button type="button" class="btn btn-outline btn-sm" data-copy="<?php echo e($meta['email']); ?>">Copy <?php echo e($meta['email']); ?></button>
          </div>
        </div>
      </div>

      <div class="grid-3" style="margin-bottom: 3rem;">
        <div class="card">
          <h3 style="margin: 0 0 0.45rem 0; color: var(--accent-primary); font-size: 1.05rem;">By Air</h3>
          <p style="margin: 0; color: var(--text-secondary); font-size: 0.88rem;">
            Netaji Subhash Chandra Bose International Airport (CCU), Kolkata is ~45 km from Kalyani via Kalyani Expressway.
          </p>
        </div>
        <div class="card">
          <h3 style="margin: 0 0 0.45rem 0; color: var(--accent-primary); font-size: 1.05rem;">By Rail</h3>
          <p style="margin: 0; color: var(--text-secondary); font-size: 0.88rem;">
            Kalyani Railway Station on the Sealdah–Ranaghat suburban line is ~3 km from the JISCE campus.
          </p>
        </div>
        <div class="card">
          <h3 style="margin: 0 0 0.45rem 0; color: var(--accent-primary); font-size: 1.05rem;">By Road</h3>
          <p style="margin: 0; color: var(--text-secondary); font-size: 0.88rem;">
            Connected via Kalyani Expressway and NH-12 linking Kolkata, Salt Lake, and Nadia district.
          </p>
        </div>
      </div>

      <div id="contact" class="grid-2">
        <div class="card">
          <span class="section-tag">Official Correspondence</span>
          <h2 style="margin: 0 0 0.75rem 0;">Secretariat Contact Details</h2>
          <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0 0 1rem 0;">
            <strong>Conference Email:</strong> <a href="mailto:<?php echo e($meta['email']); ?>"><?php echo e($meta['email']); ?></a><br>
            <strong>Reviewer Enquiries:</strong> <a href="mailto:<?php echo e($meta['email']); ?>?subject=ACMESGA%202027%20Reviewer%20Enquiry"><?php echo e($meta['email']); ?></a><br>
            <strong>Phone:</strong> <?php echo e($meta['phone']); ?>
          </p>
          <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0;">
            Departmental Conveners: Dr. Moumita Pal (Convener, ECE), Dr. Alok Kumar Shrivastav (Co-Convener, EE), Dr. Karabi Ganguly (Co-Convener, BME).
          </p>
        </div>

        <div class="card">
          <span class="section-tag">Send Message</span>
          <h2 style="margin: 0 0 0.75rem 0;">Secretariat Inquiry Form</h2>
          <form action="<?php echo e(base_url('api/contact.php')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" class="sr-only" aria-hidden="true">
            <div class="form-group">
              <label for="vc-name" class="form-label">Full Name *</label>
              <input id="vc-name" name="name" type="text" class="form-input" required maxlength="100">
            </div>
            <div class="form-group">
              <label for="vc-email" class="form-label">Email Address *</label>
              <input id="vc-email" name="email" type="email" class="form-input" required maxlength="100">
            </div>
            <div class="form-group">
              <label for="vc-subject" class="form-label">Subject *</label>
              <input id="vc-subject" name="subject" type="text" class="form-input" required maxlength="150">
            </div>
            <div class="form-group">
              <label for="vc-message" class="form-label">Message *</label>
              <textarea id="vc-message" name="message" rows="4" class="form-textarea" required maxlength="2000"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Inquiry →</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
