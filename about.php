<?php
$page_title = "About the Conference & JISCE | ACMESGA 2K27";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo base_url('index.php'); ?>">Home</a>
      <span>/</span>
      <span>About</span>
    </div>
    <h1 class="page-title">About ACMESGA 2K27 &amp; Host Institution</h1>
    <p class="page-description">
      Fostering interdisciplinary dialogue between electrical, communication, and biomedical engineering to pioneer sustainable, intelligent societal technologies.
    </p>
  </div>
</div>

<main id="main-content">
  <section class="section">
    <div class="container">
      <div class="cards-grid-2" style="align-items: center;">
        <div>
          <span class="section-subtitle">Conference Scope &amp; Vision</span>
          <h2>Bridging Frontiers in Energy, Healthcare &amp; Connectivity</h2>
          <p style="font-size: 1.05rem; line-height: 1.7; color: var(--text-muted);">
            The <strong>3rd International Conference on Advances in Communication, Medical Electronics &amp; Smart Grid Automation (ACMESGA 2K27)</strong> is established to serve as an international forum for presenting novel ideas, empirical frameworks, and disruptive applications.
          </p>
          <p style="color: var(--text-muted); line-height: 1.65;">
            As the global community accelerates the transition toward carbon-neutral power systems, personalized digital health technologies, and ultra-dense telecommunication grids, traditional disciplinary boundaries are dissolving. ACMESGA 2K27 acts as a nexus where artificial intelligence and mathematical rigor meet physical hardware engineering.
          </p>
          <div style="margin-top: 1.5rem; display: flex; gap: 1rem; flex-wrap: wrap;">
            <span class="badge-pill" style="background: var(--primary-50); color: var(--primary-700); border: 1px solid var(--primary-100); font-size: 0.85rem; padding: 0.4rem 0.8rem;">Clean Energy (SDG 7)</span>
            <span class="badge-pill" style="background: var(--tech-emerald-50); color: var(--tech-emerald-700); border: 1px solid #a7f3d0; font-size: 0.85rem; padding: 0.4rem 0.8rem;">Good Health (SDG 3)</span>
            <span class="badge-pill" style="background: var(--accent-gold-50); color: var(--accent-gold-700); border: 1px solid var(--accent-gold-100); font-size: 0.85rem; padding: 0.4rem 0.8rem;">Industry &amp; Innovation (SDG 9)</span>
          </div>
        </div>
        <div>
          <div style="position: relative;">
            <img src="<?php echo asset_url('images/campus-photo.jpg'); ?>" alt="JIS College of Engineering Campus" style="width: 100%; height: auto; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--surface-border); display: block; object-fit: cover;">
            <div style="position: absolute; bottom: 12px; left: 12px; right: 12px; background: rgba(7, 25, 47, 0.85); backdrop-filter: blur(8px); color: #ffffff; padding: 0.5rem 0.9rem; border-radius: var(--radius-sm); font-size: 0.82rem; font-weight: 600; display: flex; justify-content: space-between; align-items: center;">
              <span>🏫 JISCE Autonomous Campus</span>
              <span style="color: var(--accent-gold-400);">NAAC 'A' Accredited</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Host Institution: JISCE -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Host Institution</span>
        <h2>JIS College of Engineering (JISCE)</h2>
        <p class="section-lead">A premier autonomous engineering institution in West Bengal with over two decades of educational excellence.</p>
      </div>

      <div class="cards-grid-3">
        <div class="card">
          <h3 style="color: var(--primary-900); margin-bottom: 0.75rem;">Autonomous Legacy</h3>
          <p style="color: var(--text-muted); font-size: 0.95rem;">
            Established in 2000, JIS College of Engineering has achieved Autonomous status from UGC and is accredited with Grade 'A' by NAAC. The institution has consistently secured ranks in the NIRF Innovation category.
          </p>
        </div>

        <div class="card">
          <h3 style="color: var(--primary-900); margin-bottom: 0.75rem;">JIS Group Conglomerate</h3>
          <p style="color: var(--text-muted); font-size: 0.95rem;">
            JISCE is the flagship institution under <strong>JIS Group Educational Initiatives</strong>, India’s largest private educational group in Eastern India, managing over 30 institutions, 140+ programs, and 38,000+ enrolled students.
          </p>
        </div>

        <div class="card">
          <h3 style="color: var(--primary-900); margin-bottom: 0.75rem;">World-Class Research Facilities</h3>
          <p style="color: var(--text-muted); font-size: 0.95rem;">
            Equipped with state-of-the-art power system simulation labs, advanced biomedical instrumentation telemetry, RF antenna fabrication facilities, and high-performance computing clusters.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Tri-Departmental Venture -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Tri-Departmental Joint Initiative</span>
        <h2>The Organizing Departments</h2>
        <p class="section-lead">ACMESGA 2K27 is collaboratively steered by three pioneering engineering departments at JISCE.</p>
      </div>

      <div class="cards-grid-3">
        <div class="card" style="border-left: 4px solid var(--primary-600);">
          <h3 style="color: var(--primary-900); font-size: 1.2rem; margin-bottom: 0.5rem;">Electrical Engineering (EE)</h3>
          <p style="font-size: 0.85rem; color: var(--accent-gold-700); font-weight: 700; margin-bottom: 0.75rem;">HoD: Dr. Alok Kumar Shrivastav</p>
          <p style="font-size: 0.92rem; color: var(--text-muted);">
            Spearheading research in Smart Grid stability, microgrid architectures, power electronic converters, electric vehicle infrastructure, and renewable energy integration.
          </p>
        </div>

        <div class="card" style="border-left: 4px solid var(--accent-gold-600);">
          <h3 style="color: var(--primary-900); font-size: 1.2rem; margin-bottom: 0.5rem;">Electronics &amp; Comm. (ECE)</h3>
          <p style="font-size: 0.85rem; color: var(--accent-gold-700); font-weight: 700; margin-bottom: 0.75rem;">HoD: Dr. Moumita Pal</p>
          <p style="font-size: 0.92rem; color: var(--text-muted);">
            Focusing on 5G/6G communication systems, pervasive IoT sensor networks, antenna design, embedded signal processors, and machine learning models for telemetry.
          </p>
        </div>

        <div class="card" style="border-left: 4px solid var(--tech-emerald-600);">
          <h3 style="color: var(--primary-900); font-size: 1.2rem; margin-bottom: 0.5rem;">Biomedical Engineering (BME)</h3>
          <p style="font-size: 0.85rem; color: var(--accent-gold-700); font-weight: 700; margin-bottom: 0.75rem;">HoD: Dr. Karabi Ganguly</p>
          <p style="font-size: 0.92rem; color: var(--text-muted);">
            Pioneering biomedical instrumentation, physiological telemetry (ECG/EEG), wearable health sensors, deep learning-assisted diagnostic radiology, and neural engineering.
          </p>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
