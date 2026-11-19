<?php
$page_title = "Organizing & Advisory Committees | ACMESGA 2K27 | JIS College of Engineering";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo base_url('index.php'); ?>">Home</a>
      <span>/</span>
      <span>Committee</span>
    </div>
    <h1 class="page-title">Organizing &amp; Advisory Committees</h1>
    <p class="page-description">
      Leadership council, conference conveners, and distinguished national and international advisory board members steering ACMESGA 2K27.
    </p>
  </div>
</div>

<main id="main-content">
  <section class="section">
    <div class="container">
      <!-- Interactive Category Tabs -->
      <div class="tab-nav" role="tablist" aria-label="Committee Categories">
        <button class="tab-btn active" data-category="all">All Members</button>
        <button class="tab-btn" data-category="leadership">Chief Patron &amp; Leadership</button>
        <button class="tab-btn" data-category="conveners">Conference Conveners</button>
        <button class="tab-btn" data-category="international">International Advisory</button>
        <button class="tab-btn" data-category="national-academic">National Academics</button>
        <button class="tab-btn" data-category="national-industry">Industry Advisory</button>
      </div>

      <!-- Committee Grid -->
      <div class="cards-grid-3">
        <!-- Chief Patron -->
        <div class="committee-card-wrap" data-category="leadership">
          <div class="committee-member-card" style="border-top: 4px solid var(--accent-gold-600);">
            <div class="member-avatar">TS</div>
            <h3 class="member-name">Sardar Taranjit Singh</h3>
            <div class="member-role">Chief Patron</div>
            <p class="member-affiliation">Managing Director, JIS Group Educational Initiatives</p>
          </div>
        </div>

        <!-- General Chair -->
        <div class="committee-card-wrap" data-category="leadership">
          <div class="committee-member-card" style="border-top: 4px solid var(--primary-700);">
            <div class="member-avatar" style="background: var(--primary-50); color: var(--primary-800);">PS</div>
            <h3 class="member-name">Prof. (Dr.) Partha Sarkar</h3>
            <div class="member-role">General Chair &amp; Principal</div>
            <p class="member-affiliation">Principal, JIS College of Engineering (Autonomous)</p>
          </div>
        </div>

        <!-- Convener: Dr. Alok Kumar Shrivastav -->
        <div class="committee-card-wrap" data-category="conveners">
          <div class="committee-member-card" style="border-top: 4px solid var(--primary-600);">
            <div class="member-avatar" style="background: var(--primary-50); color: var(--primary-700);">AS</div>
            <h3 class="member-name">Dr. Alok Kumar Shrivastav</h3>
            <div class="member-role">Convener</div>
            <p class="member-affiliation">HoD, Department of Electrical Engineering, JISCE<br><small style="color: var(--primary-600);">head_ee@jiscollege.ac.in</small></p>
          </div>
        </div>

        <!-- Co-Convener: Dr. Karabi Ganguly -->
        <div class="committee-card-wrap" data-category="conveners">
          <div class="committee-member-card" style="border-top: 4px solid var(--tech-emerald-600);">
            <div class="member-avatar" style="background: var(--tech-emerald-50); color: var(--tech-emerald-700);">KG</div>
            <h3 class="member-name">Dr. Karabi Ganguly</h3>
            <div class="member-role">Co-Convener</div>
            <p class="member-affiliation">HoD, Department of Biomedical Engineering, JISCE<br><small style="color: var(--tech-emerald-600);">head_bme@jisgroup.org</small></p>
          </div>
        </div>

        <!-- Co-Convener: Dr. Moumita Pal -->
        <div class="committee-card-wrap" data-category="conveners">
          <div class="committee-member-card" style="border-top: 4px solid var(--accent-gold-500);">
            <div class="member-avatar" style="background: var(--accent-gold-50); color: var(--accent-gold-700);">MP</div>
            <h3 class="member-name">Dr. Moumita Pal</h3>
            <div class="member-role">Co-Convener</div>
            <p class="member-affiliation">HoD, Department of Electronics &amp; Communication Engg., JISCE<br><small style="color: var(--accent-gold-700);">head_ece@jisgroup.org</small></p>
          </div>
        </div>

        <!-- Patrons Council -->
        <div class="committee-card-wrap" data-category="leadership">
          <div class="committee-member-card">
            <div class="member-avatar">PG</div>
            <h3 class="member-name">Patrons Council (JIS Group)</h3>
            <div class="member-role">Executive Leadership</div>
            <p class="member-affiliation" style="font-size: 0.82rem; line-height: 1.5;">
              Sardar Haranjit Singh, Sardar Amrik Singh, Mr. Simarpreet Singh, Ms. Manpreet Kaur, Ms. Jaspreet Kaur, Mr. Harjot Singh, Mr. Amanjot Singh, Mr. Anmol Singh Narula
            </p>
          </div>
        </div>

        <!-- International Advisory -->
        <div class="committee-card-wrap" data-category="international">
          <div class="committee-member-card">
            <div class="member-avatar">CR</div>
            <h3 class="member-name">Prof. Dr. Christian Rehtanz</h3>
            <div class="member-role">International Advisory</div>
            <p class="member-affiliation">TU Dortmund University, Germany</p>
          </div>
        </div>

        <div class="committee-card-wrap" data-category="international">
          <div class="committee-member-card">
            <div class="member-avatar">DI</div>
            <h3 class="member-name">Prof. Dr. David Infield</h3>
            <div class="member-role">International Advisory</div>
            <p class="member-affiliation">University of Strathclyde, Glasgow, UK</p>
          </div>
        </div>

        <div class="committee-card-wrap" data-category="international">
          <div class="committee-member-card">
            <div class="member-avatar">GG</div>
            <h3 class="member-name">Prof. Dr. Gabriele Grandi</h3>
            <div class="member-role">International Advisory</div>
            <p class="member-affiliation">University of Bologna, Italy</p>
          </div>
        </div>

        <div class="committee-card-wrap" data-category="international">
          <div class="committee-member-card">
            <div class="member-avatar">SM</div>
            <h3 class="member-name">Prof. Dr. Stig Munk-Nielsen</h3>
            <div class="member-role">International Advisory</div>
            <p class="member-affiliation">Aalborg University, Denmark</p>
          </div>
        </div>

        <div class="committee-card-wrap" data-category="international">
          <div class="committee-member-card">
            <div class="member-avatar">WL</div>
            <h3 class="member-name">Prof. Dr. Wang Lipo</h3>
            <div class="member-role">International Advisory</div>
            <p class="member-affiliation">Nanyang Technological University (NTU), Singapore</p>
          </div>
        </div>

        <!-- National Advisory (Academics) -->
        <div class="committee-card-wrap" data-category="national-academic">
          <div class="committee-member-card">
            <div class="member-avatar">PM</div>
            <h3 class="member-name">Prof. (Dr.) Partha Sarathi Mallick</h3>
            <div class="member-role">National Advisory (Academic)</div>
            <p class="member-affiliation">Pro Vice-Chancellor, VIT Vellore</p>
          </div>
        </div>

        <div class="committee-card-wrap" data-category="national-academic">
          <div class="committee-member-card">
            <div class="member-avatar">PS</div>
            <h3 class="member-name">Prof. (Dr.) P. K. Sadhu</h3>
            <div class="member-role">National Advisory (Academic)</div>
            <p class="member-affiliation">Senior Professor, IIT (ISM) Dhanbad</p>
          </div>
        </div>

        <div class="committee-card-wrap" data-category="national-academic">
          <div class="committee-member-card">
            <div class="member-avatar">AR</div>
            <h3 class="member-name">Prof. (Dr.) Arockia Rajan A</h3>
            <div class="member-role">National Advisory (Academic)</div>
            <p class="member-affiliation">Professor, IIT Madras</p>
          </div>
        </div>

        <!-- National Advisory (Industry) -->
        <div class="committee-card-wrap" data-category="national-industry">
          <div class="committee-member-card" style="border-left: 4px solid #38bdf8;">
            <div class="member-avatar">DN</div>
            <h3 class="member-name">Dr. Debobrata Nayak</h3>
            <div class="member-role">National Advisory (Industry)</div>
            <p class="member-affiliation">Director Cyber Security, PwC India</p>
          </div>
        </div>

        <div class="committee-card-wrap" data-category="national-industry">
          <div class="committee-member-card" style="border-left: 4px solid #38bdf8;">
            <div class="member-avatar">SR</div>
            <h3 class="member-name">Mr. Saikat Roy</h3>
            <div class="member-role">National Advisory (Industry)</div>
            <p class="member-affiliation">Tata Consultancy Services (TCS)</p>
          </div>
        </div>

        <div class="committee-card-wrap" data-category="national-industry">
          <div class="committee-member-card" style="border-left: 4px solid #38bdf8;">
            <div class="member-avatar">MN</div>
            <h3 class="member-name">Mr. Manjit Nayak</h3>
            <div class="member-role">National Advisory (Industry)</div>
            <p class="member-affiliation">Director, STPI Kolkata</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
