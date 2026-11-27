<?php
$page_title = "Downloads & Author Templates | ACMESGA 2K27 | JIS College of Engineering";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo base_url('index.php'); ?>">Home</a>
      <span>/</span>
      <span>Downloads</span>
    </div>
    <h1 class="page-title">Downloads &amp; Author Resources</h1>
    <p class="page-description">
      Access official conference literature, manuscript preparation templates in Word and LaTeX formats, and author declaration forms.
    </p>
  </div>
</div>

<main id="main-content">
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Official Documents</span>
        <h2>Download Center</h2>
        <p class="section-lead">All resources have been verified for the 2027 edition and comply with publisher formatting standards.</p>
      </div>

      <div class="cards-grid-2">
        <!-- Official Call for Papers Flyer / Poster -->
        <div class="download-card" style="border: 2px solid var(--primary-600); background: #ffffff;">
          <div class="download-icon" style="background: #eff6ff; color: var(--primary-700);">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
          </div>
          <div class="download-info">
            <h3 class="download-title">Official Call for Papers Flyer &amp; Poster</h3>
            <div class="download-meta">
              <span class="status-pill status-confirmed">Official Flyer</span>
              <span>•</span>
              <span>PDF &amp; High-Res PNG</span>
              <span>•</span>
              <span>Hybrid Mode</span>
            </div>
            <p style="font-size: 0.88rem; color: var(--text-muted); line-height: 1.5; margin-bottom: 1rem;">
              The official 2027 Call for Papers flyer highlighting conference tracks, proceedings in <em>Advances in Engineering Research (Atlantis Press, part of Springer Nature)</em>, submission milestones, and call for reviewers.
            </p>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
              <a href="<?php echo asset_url('downloads/ACMESGA_2027_Call_For_Papers_Flyer.pdf'); ?>" class="btn btn-primary btn-sm" download>
                📥 Download Official Flyer (PDF)
              </a>
              <a href="<?php echo asset_url('images/acmesga-official-poster.png'); ?>" class="btn btn-outline btn-sm" target="_blank" rel="noopener noreferrer">
                🔍 View Full Poster (PNG)
              </a>
            </div>
          </div>
        </div>

        <!-- Brochure -->
        <div class="download-card">
          <div class="download-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
          </div>
          <div class="download-info">
            <h3 class="download-title">ACMESGA 2K27 Official Information Brochure</h3>
            <div class="download-meta">
              <span class="status-pill status-confirmed">PDF</span>
              <span>•</span>
              <span>Brochure &amp; CFP</span>
              <span>•</span>
              <span>Edition: 2027</span>
            </div>
            <p style="font-size: 0.88rem; color: var(--text-muted); line-height: 1.5; margin-bottom: 1rem;">
              Official printable conference brochure containing track scopes, advisory directory, timeline schedule, registration fee matrices, and travel guide.
            </p>
            <a href="<?php echo asset_url('downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf'); ?>" class="btn btn-primary btn-sm" download>
              📥 Download Brochure (PDF)
            </a>
          </div>
        </div>

        <!-- Word Template -->
        <div class="download-card">
          <div class="download-icon" style="background: #e0f2fe; color: #0284c7;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="9" y1="9" x2="15" y2="15"></line><line x1="15" y1="9" x2="9" y2="15"></line></svg>
          </div>
          <div class="download-info">
            <h3 class="download-title">Manuscript Word Template (.docx)</h3>
            <div class="download-meta">
              <span class="status-pill status-scheduled">DOCX</span>
              <span>•</span>
              <span>Dual-Column Layout</span>
              <span>•</span>
              <span>6–8 Pages</span>
            </div>
            <p style="font-size: 0.88rem; color: var(--text-muted); line-height: 1.5; margin-bottom: 1rem;">
              Microsoft Word template configured with standard margins, fonts (18pt title, 10pt body), equation styles, and table formats adhering to publisher norms.
            </p>
            <a href="<?php echo asset_url('downloads/ACMESGA_2027_Paper_Template_Word.docx'); ?>" class="btn btn-outline btn-sm" download>
              📥 Download Word Template (.docx)
            </a>
          </div>
        </div>

        <!-- LaTeX Package -->
        <div class="download-card">
          <div class="download-icon" style="background: #ecfdf5; color: #059669;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
          </div>
          <div class="download-info">
            <h3 class="download-title">LaTeX Manuscript Template Package (.zip)</h3>
            <div class="download-meta">
              <span class="status-pill status-confirmed">ZIP</span>
              <span>•</span>
              <span>Overleaf Compatible</span>
              <span>•</span>
              <span>TeX + BibTeX</span>
            </div>
            <p style="font-size: 0.88rem; color: var(--text-muted); line-height: 1.5; margin-bottom: 1rem;">
              Complete LaTeX package including <code>acmesga2027_sample.tex</code>, sample <code>references.bib</code>, IEEEtran class file, and compilation documentation.
            </p>
            <a href="<?php echo asset_url('downloads/ACMESGA_2027_LaTeX_Template.zip'); ?>" class="btn btn-primary btn-sm" download>
              📥 Download LaTeX Package (.zip)
            </a>
          </div>
        </div>

        <!-- Copyright Form -->
        <div class="download-card">
          <div class="download-icon" style="background: #fef3c7; color: #b45309;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          </div>
          <div class="download-info">
            <h3 class="download-title">Author Copyright &amp; Consent Transfer Form</h3>
            <div class="download-meta">
              <span class="status-pill status-scheduled">PDF</span>
              <span>•</span>
              <span>Camera-Ready Mandate</span>
              <span>•</span>
              <span>Plagiarism Declaration</span>
            </div>
            <p style="font-size: 0.88rem; color: var(--text-muted); line-height: 1.5; margin-bottom: 1rem;">
              Mandatory declaration form affirming originality, anti-plagiarism compliance (&lt;15%), and publication rights transfer for proceedings volumes.
            </p>
            <a href="<?php echo asset_url('downloads/ACMESGA_2027_Copyright_Transfer_Form.pdf'); ?>" class="btn btn-outline btn-sm" download>
              📥 Download Copyright Form (PDF)
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
