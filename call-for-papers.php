<?php
$page_title = "Call for Papers & Tracks | ACMESGA 2K27 | JIS College of Engineering";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo base_url('index.php'); ?>">Home</a>
      <span>/</span>
      <span>Call for Papers</span>
    </div>
    <h1 class="page-title">Call for Papers &amp; Research Tracks</h1>
    <p class="page-description">
      Inviting novel, original, and unpublished research submissions across five interdisciplinary domains. The conference will be held in <strong>hybrid mode</strong> at JIS College of Engineering, Kalyani. Accepted and presented papers will be submitted for consideration by <strong>Atlantis Press, part of Springer Nature</strong>, for publication in <strong>Advances in Engineering Research</strong>.
    </p>
  </div>
</div>

<main id="main-content">
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Conference Scope</span>
        <h2>Official Conference Tracks</h2>
        <p class="section-lead">Select a research track below to view targeted subtopics and focal areas.</p>
      </div>

      <div style="display: flex; flex-direction: column; gap: 2rem;">
        <!-- Track 1 -->
        <div id="track-1" class="track-card">
          <div class="track-header">
            <span class="track-number">TRACK 01</span>
            <span class="track-dept">ECE &amp; CSE Collaboration</span>
          </div>
          <h3 class="track-title">AI &amp; ML &amp; Mathematical Models</h3>
          <p class="track-desc">
            Focuses on theoretical innovations and real-world implementations in machine learning, deep neural representations, and mathematical optimization models.
          </p>
          <div class="track-topics-title">Topics of Interest:</div>
          <ul class="track-topics-list">
            <li>Deep Learning Architectures, Transformers &amp; Large Foundation Models</li>
            <li>Natural Language Processing (NLP) &amp; Cross-Modal Semantic Analysis</li>
            <li>Computer Vision, Video Analytics, Object Detection &amp; Biometrics</li>
            <li>Explainable AI (XAI), Algorithmic Fairness &amp; Trustworthy Systems</li>
            <li>AI in Healthcare Diagnostics, Predictive Clinical Prognosis &amp; Genomics</li>
            <li>Quantum Computing, Quantum Algorithms &amp; High-Performance Optimization</li>
            <li>Edge Machine Intelligence &amp; Lightweight Neural Models for Embedded Hardware</li>
          </ul>
          <div style="margin-top: 1rem;">
            <a href="<?php echo base_url('submit.php?track=1'); ?>" class="btn btn-primary btn-sm">Submit to Track 01 →</a>
          </div>
        </div>

        <!-- Track 2 -->
        <div id="track-2" class="track-card">
          <div class="track-header">
            <span class="track-number">TRACK 02</span>
            <span class="track-dept">Dept. of Electronics &amp; Communication Engg.</span>
          </div>
          <h3 class="track-title">Device, Communication &amp; Sensor Networks</h3>
          <p class="track-desc">
            Explores next-generation communication architectures, radio frequency devices, pervasive sensor networks, and connected smart city systems.
          </p>
          <div class="track-topics-title">Topics of Interest:</div>
          <ul class="track-topics-list">
            <li>5G, Beyond 5G &amp; 6G Wireless Telecommunication Architectures</li>
            <li>Internet of Things (IoT) Protocols, Fog/Edge Computing &amp; Cyber-Physical Systems</li>
            <li>Wireless Sensor Networks (WSN), Cognitive Radio &amp; Spectrum Sensing</li>
            <li>Antenna Design, RF Transceivers, Massive MIMO &amp; Microwave Engineering</li>
            <li>Satellite Communications, Optical Fiber Networks &amp; Free-Space Optics</li>
            <li>Smart City Infrastructure, Intelligent Transportation &amp; Vehicle-to-Everything (V2X)</li>
            <li>Ultra-Reliable Low-Latency Communication (URLLC) for Mission-Critical Systems</li>
          </ul>
          <div style="margin-top: 1rem;">
            <a href="<?php echo base_url('submit.php?track=2'); ?>" class="btn btn-primary btn-sm">Submit to Track 02 →</a>
          </div>
        </div>

        <!-- Track 3 -->
        <div id="track-3" class="track-card">
          <div class="track-header">
            <span class="track-number">TRACK 03</span>
            <span class="track-dept">Dept. of Electrical Engineering</span>
          </div>
          <h3 class="track-title">Energy Engineering &amp; Autonomous System</h3>
          <p class="track-desc">
            Addresses modern power grid resilience, renewable energy harvesting, advanced power electronic conversion, electric mobility, and robotics.
          </p>
          <div class="track-topics-title">Topics of Interest:</div>
          <ul class="track-topics-list">
            <li>Smart Grid Automation, Wide-Area Monitoring &amp; Microgrid Control</li>
            <li>Renewable Energy Systems (Solar PV, Wind, Biomass, Hybrid Integration)</li>
            <li>Power Electronics Converters, Inverters &amp; Electric Vehicle (EV) Powertrains</li>
            <li>Energy Storage Systems, Battery Management Systems (BMS) &amp; Grid Stability</li>
            <li>Robotics, Unmanned Aerial Vehicles (UAVs), Autonomous Mobile Robots &amp; Drones</li>
            <li>Industrial Automation, SCADA Systems &amp; Cyber-Physical Security of Power Grids</li>
            <li>Condition Monitoring, Fault Diagnosis &amp; Predictive Maintenance of High-Voltage Equipment</li>
          </ul>
          <div style="margin-top: 1rem;">
            <a href="<?php echo base_url('submit.php?track=3'); ?>" class="btn btn-primary btn-sm">Submit to Track 03 →</a>
          </div>
        </div>

        <!-- Track 4 -->
        <div id="track-4" class="track-card">
          <div class="track-header">
            <span class="track-number">TRACK 04</span>
            <span class="track-dept">Dept. of Biomedical Engineering</span>
          </div>
          <h3 class="track-title">Signal Processing &amp; Medical Electronics</h3>
          <p class="track-desc">
            Dedicated to bio-instrumentation, wearable health monitoring, neural engineering, medical imaging, and computational health informatics.
          </p>
          <div class="track-topics-title">Topics of Interest:</div>
          <ul class="track-topics-list">
            <li>Biomedical Signal Processing (ECG, EEG, EMG, PPG) &amp; Artifact Removal</li>
            <li>Medical Imaging Modalities (MRI, CT, Ultrasound) &amp; Deep Image Reconstruction</li>
            <li>Health Informatics, Telemedicine Platforms &amp; Remote Patient Monitoring Systems</li>
            <li>Wearable Health Sensors, Bio-MEMS Devices &amp; Point-of-Care Diagnostics</li>
            <li>Neural Engineering, Brain-Computer Interfaces (BCI) &amp; Neuro-Prosthetics</li>
            <li>Biosensors, Microfluidics &amp; Lab-on-a-Chip Medical Telemetry</li>
            <li>Rehabilitation Robotics, Assistive Healthcare Devices &amp; Biomechanical Modelling</li>
          </ul>
          <div style="margin-top: 1rem;">
            <a href="<?php echo base_url('submit.php?track=4'); ?>" class="btn btn-primary btn-sm">Submit to Track 04 →</a>
          </div>
        </div>

        <!-- Track 5 -->
        <div id="track-5" class="track-card">
          <div class="track-header">
            <span class="track-number">TRACK 05</span>
            <span class="track-dept">Interdisciplinary Science &amp; IT</span>
          </div>
          <h3 class="track-title">Recent Trends in Science and Technology</h3>
          <p class="track-desc">
            Cross-cutting scientific frontiers spanning cybersecurity, distributed ledger systems, nanotechnology, and advanced computing paradigms.
          </p>
          <div class="track-topics-title">Topics of Interest:</div>
          <ul class="track-topics-list">
            <li>Cybersecurity, Cryptography, Intrusion Detection &amp; Zero-Trust Architecture</li>
            <li>Blockchain Technologies, Decentralized Finance (DeFi) &amp; Smart Contract Verification</li>
            <li>Nanotechnology, 2D Materials &amp; Advanced Semiconductor Fabrication</li>
            <li>Augmented Reality (AR), Virtual Reality (VR), Metaverse &amp; Industrial Digital Twins</li>
            <li>Sustainable Green Technologies, Circular Economy &amp; Carbon Footprint Informatics</li>
            <li>Cloud Computing, Distributed Data Architectures &amp; Scalable Big Data Analytics</li>
            <li>Computational Physics, Space Science Telemetry &amp; Atmospheric Modeling</li>
          </ul>
          <div style="margin-top: 1rem;">
            <a href="<?php echo base_url('submit.php?track=5'); ?>" class="btn btn-primary btn-sm">Submit to Track 05 →</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Submission Specifications -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Submission Protocol</span>
        <h2>Author Guidelines &amp; Submission Instructions</h2>
        <p class="section-lead">All papers must comply with international academic standards to be accepted for peer review.</p>
      </div>

      <div class="cards-grid-2">
        <div class="card">
          <h3 style="color: var(--primary-900); margin-bottom: 1rem;">Manuscript Specifications</h3>
          <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.92rem; color: var(--text-muted);">
            <li><strong>Language:</strong> English only (clear, grammatically sound prose).</li>
            <li><strong>Paper Length:</strong> Full papers should typically be 6 to 8 pages in standard two-column format including figures, tables, and references.</li>
            <li><strong>File Format:</strong> Submissions must be uploaded as PDF or DOCX files through the conference submission portal.</li>
            <li><strong>Double-Blind Review:</strong> Initial submission drafts must be completely anonymized. Authors must remove names, affiliations, email addresses, and obvious institutional funding acknowledgments from the text.</li>
          </ul>
        </div>

        <div class="card">
          <h3 style="color: var(--primary-900); margin-bottom: 1rem;">Plagiarism &amp; Ethics Policy</h3>
          <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.92rem; color: var(--text-muted);">
            <li><strong>Originality:</strong> Manuscripts must represent original, unpublished contributions not currently submitted elsewhere.</li>
            <li><strong>Similarity Limit:</strong> Submissions will be screened using Turnitin / iThenticate. A strict overall similarity index of under 15% (and under 3% from any single source) is enforced.</li>
            <li><strong>AI Authorship:</strong> Generative AI tools (LLMs) cannot be credited as authors. Any usage of AI for grammar polishing must be disclosed in the methodology or acknowledgments.</li>
            <li><strong>Presentation Mandate:</strong> At least one author must register and present the paper during the technical parallel sessions to be included in final proceedings.</li>
          </ul>
        </div>
      </div>

      <!-- Download Template Cards -->
      <div style="margin-top: 3rem; background: #ffffff; border: 1px solid var(--surface-border); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;">
          <div>
            <h3 style="color: var(--primary-900); margin-bottom: 0.25rem;">Download Official Manuscript Templates</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 0;">Prepare your manuscript in Microsoft Word or LaTeX.</p>
          </div>
          <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="<?php echo asset_url('downloads/ACMESGA_2027_Call_For_Papers_Flyer.pdf'); ?>" class="btn btn-outline" download>
              📄 Official CFP Flyer (PDF)
            </a>
            <a href="<?php echo asset_url('downloads/ACMESGA_2027_Paper_Template_Word.docx'); ?>" class="btn btn-outline" download>
              📥 Word Template (.docx)
            </a>
            <a href="<?php echo asset_url('downloads/ACMESGA_2027_LaTeX_Template.zip'); ?>" class="btn btn-primary" download>
              📥 LaTeX Package (.zip)
            </a>
          </div>
        </div>
      </div>

      <!-- Call for Reviewers Section -->
      <div class="card" style="margin-top: 2rem; border-left: 4px solid var(--accent-gold-500); background: #ffffff; padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;">
          <div style="max-width: 720px;">
            <span class="badge badge-gold" style="margin-bottom: 0.5rem; display: inline-block;">Technical Program Committee</span>
            <h3 style="color: var(--primary-900); margin-bottom: 0.5rem;">Call for Reviewers</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 0.5rem;">
              Experts from academia, industry, and research organizations are invited to express interest in reviewing manuscripts for <strong>ACMESGA 2027</strong>.
            </p>
            <p style="font-size: 0.92rem; color: var(--primary-700); font-weight: 700; margin-bottom: 0;">
              For reviewer enquiries, contact: <a href="mailto:acmesga@jiscollege.ac.in" style="color: var(--primary-700); text-decoration: underline;">acmesga@jiscollege.ac.in</a>
            </p>
          </div>
          <div>
            <a href="mailto:acmesga@jiscollege.ac.in?subject=ACMESGA%202027%20-%20Expression%20of%20Interest%20in%20Reviewing" class="btn btn-primary">
              ✉️ Express Interest in Reviewing
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
