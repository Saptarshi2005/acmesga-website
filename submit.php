<?php
$page_title = "Submit Paper | ACMESGA 2K27 | JIS College of Engineering";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo base_url('index.php'); ?>">Home</a>
      <span>/</span>
      <span>Submissions</span>
    </div>
    <h1 class="page-title">Author Paper Submission Portal</h1>
    <p class="page-description">
      Submit your original research manuscript for peer review. Submissions are processed through our direct repository and synchronized with the Technical Program Committee.
    </p>
  </div>
</div>

<main id="main-content">
  <section class="section">
    <div class="container">

      <!-- Official Microsoft CMT Submission Banner with QR Code -->
      <div style="background: linear-gradient(135deg, var(--primary-900), var(--primary-700)); color: #ffffff; border-radius: var(--radius-lg); padding: 2rem; margin-bottom: 2.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 2rem; box-shadow: 0 10px 25px rgba(11,37,69,0.2);">
        <div style="flex: 1 1 360px;">
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
            <img src="<?php echo asset_url('images/partner-cmt.svg'); ?>" alt="Microsoft CMT" style="height: 38px; background: #ffffff; border-radius: 4px; padding: 2px;">
            <span style="font-size: 0.85rem; font-weight: 700; color: var(--accent-gold-400); text-transform: uppercase;">Official Conference Submission Workflow</span>
          </div>
          <h2 style="color: #ffffff; font-size: 1.5rem; margin-bottom: 0.5rem;">Microsoft CMT Review Portal (ACMESGA 2027)</h2>
          <p style="color: #e2e8f0; font-size: 0.95rem; line-height: 1.5; margin-bottom: 0.75rem;">
            All prospective authors are requested to submit their manuscripts directly via the official Microsoft Conference Management Toolkit (CMT). Submissions are peer-reviewed under Track ID: <code>ACMESGA2027</code>.
          </p>
          <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; margin-top: 1rem;">
            <a href="https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FACMESGA2027%2FSubmission%2FIndex" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="font-weight: 700; box-shadow: 0 4px 14px rgba(0,0,0,0.25);">
              Open Microsoft CMT (Submit Paper) ↗
            </a>
            <span style="font-size: 0.85rem; color: #cbd5e1;">Conference Email: <a href="mailto:acmesga@jiscollege.ac.in" style="color: var(--accent-gold-400); text-decoration: underline;">acmesga@jiscollege.ac.in</a></span>
          </div>
        </div>

        <!-- Scan to Submit QR Code -->
        <div style="display: flex; flex-direction: column; align-items: center; text-align: center; background: #ffffff; color: var(--primary-900); padding: 1.25rem 1.5rem; border-radius: var(--radius-md); box-shadow: 0 6px 20px rgba(0,0,0,0.25); min-width: 170px;">
          <img src="<?php echo asset_url('images/cmt-submission-qr.png'); ?>" alt="Scan to submit - Microsoft CMT ACMESGA 2027" style="width: 130px; height: 130px; display: block; border-radius: 4px; object-fit: contain;">
          <div style="margin-top: 0.6rem; font-weight: 800; font-size: 0.92rem; color: var(--primary-900); letter-spacing: 0.5px;">
            Scan to submit
          </div>
          <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 0.2rem;">
            Direct CMT Access
          </div>
        </div>
      </div>

      <div class="cards-grid-2" style="align-items: flex-start;">
        <!-- Submission Form (Direct / Institutional Backup) -->
        <div class="card" style="border-top: 4px solid var(--primary-700);">
          <div style="margin-bottom: 1.5rem;">
            <span class="section-subtitle">Local / Offline Backup Intake</span>
            <h3 style="font-size: 1.4rem; color: var(--primary-900);">Direct Manuscript Intake Form</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 0;">
              Internal college authors or authors with limited external connectivity may submit via this form for local archiving and review queue synchronization.
            </p>
          </div>

          <form action="<?php echo base_url('api/submit_paper.php'); ?>" method="POST" enctype="multipart/form-data">
            <!-- Paper Title -->
            <div class="form-group" style="margin-bottom: 1.25rem;">
              <label for="title">Paper Title *</label>
              <input type="text" id="title" name="title" class="form-input" placeholder="e.g. Deep Reinforcement Learning for Dynamic Smart Grid Voltage Control" required>
            </div>

            <!-- Track Selection -->
            <div class="form-group" style="margin-bottom: 1.25rem;">
              <label for="track_id">Select Research Track *</label>
              <select id="track_id" name="track_id" class="form-select" required onchange="updateTrackName(this)">
                <option value="">-- Choose a Track --</option>
                <option value="Track 1" data-name="Device, Communication & Sensor Networks">Track 01: Device, Communication &amp; Sensor Networks</option>
                <option value="Track 2" data-name="Energy Engineering & Autonomous System">Track 02: Energy Engineering &amp; Autonomous System</option>
                <option value="Track 3" data-name="Signal Processing & Medical Electronics">Track 03: Signal Processing &amp; Medical Electronics</option>
                <option value="Track 4" data-name="AI & ML & Mathematical Models">Track 04: AI &amp; ML &amp; Mathematical Models</option>
                <option value="Track 5" data-name="Recent Trends in Science and Technology">Track 05: Recent Trends in Science and Technology</option>
              </select>
              <input type="hidden" id="track_name" name="track_name" value="">
            </div>

            <!-- Primary Author Name -->
            <div class="cards-grid-2" style="gap: 1rem; margin-bottom: 1.25rem;">
              <div class="form-group">
                <label for="primary_author">Corresponding Author Name *</label>
                <input type="text" id="primary_author" name="primary_author" class="form-input" placeholder="e.g. Dr. Debanjan Mukherjee" required>
              </div>
              <div class="form-group">
                <label for="email">Author Email Address *</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="e.g. author@university.edu" required>
              </div>
            </div>

            <!-- Affiliation & Country -->
            <div class="cards-grid-2" style="gap: 1rem; margin-bottom: 1.25rem;">
              <div class="form-group">
                <label for="affiliation">Institutional Affiliation *</label>
                <input type="text" id="affiliation" name="affiliation" class="form-input" placeholder="e.g. JIS College of Engineering / IIT Kharagpur" required>
              </div>
              <div class="form-group">
                <label for="country">Country *</label>
                <input type="text" id="country" name="country" class="form-input" value="India" required>
              </div>
            </div>

            <!-- Co-Authors -->
            <div class="form-group" style="margin-bottom: 1.25rem;">
              <label for="coauthors">Co-Authors (Names &amp; Affiliations, comma-separated)</label>
              <input type="text" id="coauthors" name="coauthors" class="form-input" placeholder="e.g. Dr. Jane Smith (VIT), Prof. Alan Turing (TU Dortmund)">
            </div>

            <!-- Abstract -->
            <div class="form-group" style="margin-bottom: 1.25rem;">
              <label for="abstract">Structured Abstract (150 – 300 words) *</label>
              <textarea id="abstract" name="abstract" class="form-textarea" rows="5" placeholder="Detail the research motivation, proposed methodology, key simulation or experimental results, and significance..." required></textarea>
            </div>

            <!-- Keywords -->
            <div class="form-group" style="margin-bottom: 1.25rem;">
              <label for="keywords">Keywords (3 to 6 keywords, comma-separated) *</label>
              <input type="text" id="keywords" name="keywords" class="form-input" placeholder="e.g. Smart Grid, Microgrid, Deep Learning, EV Infrastructure" required>
            </div>

            <!-- File Upload -->
            <div class="form-group" style="margin-bottom: 1.5rem; background: var(--surface-alt); padding: 1.25rem; border-radius: var(--radius-md); border: 1px dashed var(--surface-border-strong);">
              <label for="manuscript" style="font-weight: 700; color: var(--primary-900);">Upload Manuscript File (.pdf or .docx) *</label>
              <p style="font-size: 0.82rem; color: var(--text-subtle); margin-bottom: 0.5rem;">Maximum file size: 15 MB. Double-blind anonymized format required.</p>
              <input type="file" id="manuscript" name="manuscript" accept=".pdf,.docx" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem;">
              Submit Manuscript to ACMESGA 2K27 →
            </button>
          </form>
        </div>

        <!-- Sidebar Guidelines & Status Check -->
        <div style="display: flex; flex-direction: column; gap: 1.75rem;">
          <!-- Status Check Card -->
          <div class="card" style="background: linear-gradient(135deg, var(--primary-900), var(--primary-800)); color: #ffffff;">
            <h3 style="color: #ffffff; margin-bottom: 0.5rem;">Already Submitted?</h3>
            <p style="color: #cbd5e1; font-size: 0.9rem; margin-bottom: 1.25rem;">
              Track your paper's double-blind peer review progress, reviewer comments, and acceptance decision in real time.
            </p>
            <form action="<?php echo base_url('submission-status.php'); ?>" method="GET" style="display: flex; gap: 0.5rem;">
              <input type="text" name="code" class="form-input" placeholder="Enter Code (e.g. ACMESGA27-P104)" style="background: #ffffff; color: #0f172a;" required>
              <button type="submit" class="btn btn-accent btn-sm" style="flex-shrink: 0;">Check</button>
            </form>
          </div>

          <!-- Template Downloads Box -->
          <div class="card">
            <h3 style="color: var(--primary-900); font-size: 1.15rem; margin-bottom: 0.5rem;">Download Templates</h3>
            <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1rem;">
              Prepare your draft adhering strictly to the dual-column conference specifications:
            </p>
            <div style="display: flex; flex-direction: column; gap: 0.6rem;">
              <a href="<?php echo asset_url('downloads/ACMESGA_2027_Paper_Template_Word.docx'); ?>" class="btn btn-outline btn-sm" style="justify-content: flex-start;" download>
                📥 Word Template (.docx)
              </a>
              <a href="<?php echo asset_url('downloads/ACMESGA_2027_LaTeX_Template.zip'); ?>" class="btn btn-outline btn-sm" style="justify-content: flex-start;" download>
                📥 LaTeX Template Package (.zip)
              </a>
              <a href="<?php echo asset_url('downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf'); ?>" class="btn btn-outline btn-sm" style="justify-content: flex-start;" download>
                📄 Official Conference Brochure (PDF)
              </a>
            </div>
          </div>

          <!-- Microsoft CMT Option Box -->
          <div class="card" style="border-left: 4px solid var(--accent-gold-600);">
            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
              <img src="<?php echo asset_url('images/partner-cmt.svg'); ?>" alt="Microsoft CMT" style="height: 30px;">
            </div>
            <h4 style="color: var(--primary-900); margin-bottom: 0.35rem;">Direct CMT Paper Submission</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.5; margin-bottom: 0.75rem;">
              Authors should submit their complete manuscripts directly through Microsoft CMT under Track ID: <code>ACMESGA2027</code>.
            </p>
            <a href="https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FACMESGA2027%2FSubmission%2FIndex" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm">
              Open Microsoft CMT Portal ↗
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
function updateTrackName(select) {
  var selected = select.options[select.selectedIndex];
  var name = selected.getAttribute('data-name') || '';
  document.getElementById('track_name').value = name;
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
