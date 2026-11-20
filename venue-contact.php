<?php
$page_title = "Venue, Travel & Contact | ACMESGA 2K27 | JIS College of Engineering";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo base_url('index.php'); ?>">Home</a>
      <span>/</span>
      <span>Venue &amp; Contact</span>
    </div>
    <h1 class="page-title">Conference Venue &amp; Official Contact</h1>
    <p class="page-description">
      Travel directions to the Kalyani campus, transit from Kolkata International Airport, local accommodation guide, and secretariat contacts.
    </p>
  </div>
</div>

<main id="main-content">
  <section class="section">
    <div class="container">
      <div class="cards-grid-2" style="align-items: center; margin-bottom: 3.5rem;">
        <div>
          <span class="section-subtitle">Conference Location</span>
          <h2>JIS College of Engineering Campus</h2>
          <p style="font-size: 1.05rem; line-height: 1.7; color: var(--text-muted);">
            <strong>ACMESGA 2K27</strong> will be convened at the serene, lush academic campus of JIS College of Engineering located in the planned knowledge hub of Kalyani, West Bengal.
          </p>
          <div class="card" style="margin-top: 1.5rem; background: #ffffff; border-left: 4px solid var(--accent-gold-600);">
            <h3 style="font-size: 1.1rem; color: var(--primary-900); margin-bottom: 0.35rem;">Official Campus Address</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 0.5rem;">
              <strong>JIS College of Engineering (Autonomous)</strong><br>
              Block A, Phase III, Kalyani, Nadia District,<br>
              West Bengal, PIN - 741235, India
            </p>
            <div style="font-size: 0.85rem; color: var(--primary-700); font-weight: 700;">
              Coordinates: 22.9868° N, 88.4414° E
            </div>
          </div>
        </div>
        <div>
          <div style="position: relative;">
            <img src="<?php echo asset_url('images/campus-photo.jpg'); ?>" alt="JIS College of Engineering Kalyani Campus" style="width: 100%; height: auto; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--surface-border); display: block; object-fit: cover;">
            <div style="position: absolute; bottom: 12px; left: 12px; right: 12px; background: rgba(7, 25, 47, 0.85); backdrop-filter: blur(8px); color: #ffffff; padding: 0.5rem 0.9rem; border-radius: var(--radius-sm); font-size: 0.82rem; font-weight: 600; display: flex; justify-content: space-between; align-items: center;">
              <span>📍 JIS College of Engineering, Kalyani</span>
              <span style="color: var(--accent-gold-400);">Kalyani Campus</span>
            </div>
          </div>
        </div>
      </div>

      <!-- How to Reach -->
      <div class="section-header">
        <span class="section-subtitle">Travel Directions</span>
        <h2>How to Reach Kalyani</h2>
        <p class="section-lead">Convenient connectivity via domestic and international flight hubs, suburban express trains, and expressways.</p>
      </div>

      <div class="cards-grid-3">
        <div class="card">
          <div style="font-size: 2rem; margin-bottom: 0.75rem;">✈️</div>
          <h3 style="color: var(--primary-900); margin-bottom: 0.5rem;">By Air (Kolkata Airport)</h3>
          <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">
            <strong>Netaji Subhash Chandra Bose International Airport (CCU)</strong> in Kolkata is approximately <strong>45 km</strong> away. Prepaid taxis and app-based cabs (Uber / Ola) reach the campus via the Kalyani Expressway in approximately 75–90 minutes.
          </p>
        </div>

        <div class="card">
          <div style="font-size: 2rem; margin-bottom: 0.75rem;">🚆</div>
          <h3 style="color: var(--primary-900); margin-bottom: 0.5rem;">By Train (Kalyani Railway)</h3>
          <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">
            <strong>Kalyani Railway Station</strong> is on the Sealdah–Ranaghat mainline with suburban EMU local trains departing every 15 minutes from Sealdah Station, Kolkata (~1 hr 15 mins). Campus is 3 km from the station by e-rickshaw or auto.
          </p>
        </div>

        <div class="card">
          <div style="font-size: 2rem; margin-bottom: 0.75rem;">🚗</div>
          <h3 style="color: var(--primary-900); margin-bottom: 0.5rem;">By Road (Expressway)</h3>
          <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">
            Direct high-speed four-lane access via the <strong>Kalyani Expressway</strong> or National Highway 12 (NH-12) connecting central Kolkata, Salt Lake Sector V, and New Town directly to Kalyani Phase III.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Accommodation & Contact Form Section -->
  <section class="section section-alt" id="contact-form">
    <div class="container">
      <div class="cards-grid-2">
        <!-- Lodging -->
        <div>
          <span class="section-subtitle">Lodging &amp; Hospitality</span>
          <h2>Accommodation in Kalyani</h2>
          <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6;">
            JIS College of Engineering maintains dedicated on-campus guest facilities. Preferential conference rates are also arranged with hotels in Kalyani and nearby Kolkata.
          </p>

          <div style="display: flex; flex-direction: column; gap: 1rem; margin-top: 1.5rem;">
            <div class="card" style="padding: 1.25rem;">
              <h4 style="color: var(--primary-900); margin-bottom: 0.25rem;">JISCE Executive Guest House</h4>
              <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0;">
                Air-conditioned rooms located directly within campus grounds. Reserved primarily for Keynote Speakers and international delegates. Request upon registration.
              </p>
            </div>

            <div class="card" style="padding: 1.25rem;">
              <h4 style="color: var(--primary-900); margin-bottom: 0.25rem;">Hotels in Kalyani &amp; Nadia</h4>
              <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0;">
                Quality partner hotels including Hotel City Pride and Kalyani Guest House located within 3–5 km from the conference venue. Tariff ranges from ₹2,000 to ₹4,500/night.
              </p>
            </div>

            <div class="card" style="padding: 1.25rem;">
              <h4 style="color: var(--primary-900); margin-bottom: 0.25rem;">Airport Transit Hotels (Kolkata)</h4>
              <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0;">
                Delegates wishing to reside in Kolkata can access transit hotels near CCU Airport with direct shuttle coordination.
              </p>
            </div>
          </div>
        </div>

        <!-- Working Database Contact Form -->
        <div>
          <span class="section-subtitle">Direct Correspondence</span>
          <h2>Conference Contact Desk</h2>
          <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6;">
            Have questions regarding track suitability, payment receipt reconciliation, or visa recommendation letters? Submit your inquiry directly.
          </p>

          <form action="<?php echo base_url('api/contact.php'); ?>" method="POST" style="background: #ffffff; border: 1px solid var(--surface-border); border-radius: var(--radius-lg); padding: 2rem; margin-top: 1.5rem; box-shadow: var(--shadow-sm);">
            <div class="form-group" style="margin-bottom: 1rem;">
              <label for="name">Full Name *</label>
              <input type="text" id="name" name="name" class="form-input" placeholder="e.g. Dr. Jane Doe" required>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
              <label for="contact_email">Email Address *</label>
              <input type="email" id="contact_email" name="email" class="form-input" placeholder="e.g. author@university.edu" required>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
              <label for="subject">Inquiry Subject *</label>
              <select id="subject" name="subject" class="form-select">
                <option value="Paper Submission / Track Query">Paper Submission / Track Suitability Query</option>
                <option value="Registration / Fee Verification">Registration / Fee Verification Receipt</option>
                <option value="Visa Support Letter">International Visa Support Invitation Letter</option>
                <option value="Accommodation Request">Accommodation / Guest House Booking</option>
                <option value="Sponsorship & Partnership">Sponsorship &amp; Technical Partnership</option>
              </select>
            </div>

            <div class="form-group" style="margin-bottom: 1.5rem;">
              <label for="message">Message Details *</label>
              <textarea id="message" name="message" class="form-textarea" rows="4" placeholder="Detail your inquiry, paper code (if applicable), and institutional affiliation..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
              Send Inquiry to Conference Secretariat →
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
