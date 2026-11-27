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
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/taranjit_singh.jpg'); ?>" alt="Sardar Taranjit Singh" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Sardar Taranjit Singh</h3>
              <div class="member-role">Chief Patron</div>
              <p class="member-affiliation">Managing Director, JIS Group Educational Initiatives</p>
            </div>
          </div>

          <!-- General Chair -->
          <div class="committee-card-wrap" data-category="leadership">
            <div class="committee-member-card" style="border-top: 4px solid var(--primary-700);">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/partha_sarkar.jpg'); ?>" alt="Prof. (Dr.) Partha Sarkar" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Partha Sarkar</h3>
              <div class="member-role">General Chair &amp; Principal</div>
              <p class="member-affiliation">Principal, JIS College of Engineering (Autonomous)</p>
            </div>
          </div>

          <!-- Programme Chair -->
          <div class="committee-card-wrap" data-category="leadership">
            <div class="committee-member-card" style="border-top: 4px solid var(--secondary-600);">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/bidyadhar_subudhi.jpg'); ?>" alt="Prof. (Dr.) Bidyadhar Subudhi" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Bidyadhar Subudhi</h3>
              <div class="member-role">Programme Chair</div>
              <p class="member-affiliation">Director, National Institute of Technology (NIT) Warangal<br><small style="color: var(--text-muted);">Fellow INAE, Fellow IET (UK)</small></p>
            </div>
          </div>

          <!-- Convener: Dr. Moumita Pal -->
          <div class="committee-card-wrap" data-category="conveners">
            <div class="committee-member-card" style="border-top: 4px solid var(--primary-600);">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/moumita_pal.jpg'); ?>" alt="Dr. Moumita Pal" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Dr. Moumita Pal</h3>
              <div class="member-role">Convener</div>
              <p class="member-affiliation">HoD, Department of Electronics &amp; Communication Engg., JISCE<br><small style="color: var(--primary-600);">head_ece@jisgroup.org</small></p>
            </div>
          </div>

          <!-- Co-Convener: Dr. Alok Kumar Shrivastav -->
          <div class="committee-card-wrap" data-category="conveners">
            <div class="committee-member-card" style="border-top: 4px solid var(--accent-gold-500);">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/alok_kumar_shrivastav.jpg'); ?>" alt="Dr. Alok Kumar Shrivastav" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Dr. Alok Kumar Shrivastav</h3>
              <div class="member-role">Co-Convener</div>
              <p class="member-affiliation">HoD, Department of Electrical Engineering, JISCE<br><small style="color: var(--accent-gold-700);">head_ee@jiscollege.ac.in</small></p>
            </div>
          </div>

          <!-- Co-Convener: Dr. Karabi Ganguly -->
          <div class="committee-card-wrap" data-category="conveners">
            <div class="committee-member-card" style="border-top: 4px solid var(--tech-emerald-600);">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/karabi_ganguly.jpg'); ?>" alt="Dr. Karabi Ganguly" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Dr. Karabi Ganguly</h3>
              <div class="member-role">Co-Convener</div>
              <p class="member-affiliation">HoD, Department of Biomedical Engineering, JISCE<br><small style="color: var(--tech-emerald-600);">head_bme@jisgroup.org</small></p>
            </div>
          </div>

          <!-- Patrons Council -->
          <div class="committee-card-wrap" data-category="leadership">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/patrons_council.jpg'); ?>" alt="Patrons Council (JIS Group)" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Patrons Council (JIS Group)</h3>
              <div class="member-role">Executive Leadership</div>
              <p class="member-affiliation" style="font-size: 0.82rem; line-height: 1.5;">
                Sardar Haranjit Singh, Sardar Amrik Singh, Mr. Simarpreet Singh, Ms. Manpreet Kaur, Ms. Jaspreet Kaur, Mr. Harjot Singh, Mr. Amanjot Singh, Mr. Anmol Singh Narula
              </p>
            </div>
          </div>

          <!-- International Advisory Members -->
          <div class="committee-card-wrap" data-category="international">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/christian_rehtanz.jpg'); ?>" alt="Prof. Dr. Christian Rehtanz" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. Dr. Christian Rehtanz</h3>
              <div class="member-role">International Advisory</div>
              <p class="member-affiliation">TU Dortmund University, Germany</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="international">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/david_infield.jpg'); ?>" alt="Prof. Dr. David Infield" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. Dr. David Infield</h3>
              <div class="member-role">International Advisory</div>
              <p class="member-affiliation">University of Strathclyde, Glasgow, UK</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="international">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/gabriele_grandi.jpg'); ?>" alt="Prof. Dr. Gabriele Grandi" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. Dr. Gabriele Grandi</h3>
              <div class="member-role">International Advisory</div>
              <p class="member-affiliation">University of Bologna, Italy</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="international">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/stig_munk_nielsen.jpg'); ?>" alt="Prof. Dr. Stig Munk-Nielsen" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. Dr. Stig Munk-Nielsen</h3>
              <div class="member-role">International Advisory</div>
              <p class="member-affiliation">Aalborg University, Denmark</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="international">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/wang_lipo.jpg'); ?>" alt="Prof. Dr. Wang Lipo" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. Dr. Wang Lipo</h3>
              <div class="member-role">International Advisory</div>
              <p class="member-affiliation">Nanyang Technological University (NTU), Singapore</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="international">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/sekhar_bhattacharya.jpg'); ?>" alt="Prof. Dr. Sekhar Bhattacharya" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. Dr. Sekhar Bhattacharya</h3>
              <div class="member-role">International Advisory</div>
              <p class="member-affiliation">KAUST, Saudi Arabia</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="international">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/barbara_montanari.jpg'); ?>" alt="Prof. Dr. Barbara Montanari" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. Dr. Barbara Montanari</h3>
              <div class="member-role">International Advisory</div>
              <p class="member-affiliation">STFC Daresbury Laboratory, UK</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="international">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/joseph_olorunfemiojo.jpg'); ?>" alt="Prof. Dr. Joseph Olorunfemiojo" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. Dr. Joseph Olorunfemiojo</h3>
              <div class="member-role">International Advisory</div>
              <p class="member-affiliation">Tennessee Technological University, USA</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="international">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/marta_zurek_mortka.jpg'); ?>" alt="Prof. Dr. Marta Zurek-Mortka" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. Dr. Marta Zurek-Mortka</h3>
              <div class="member-role">International Advisory</div>
              <p class="member-affiliation">Lukasiewicz Research Network, Poland</p>
            </div>
          </div>

          <!-- National Advisory (Academics) -->
          <div class="committee-card-wrap" data-category="national-academic">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/partha_sarathi_mallick.jpg'); ?>" alt="Prof. (Dr.) Partha Sarathi Mallick" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Partha Sarathi Mallick</h3>
              <div class="member-role">National Advisory (Academic)</div>
              <p class="member-affiliation">Pro Vice-Chancellor, VIT Vellore</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-academic">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/pk_sadhu.jpg'); ?>" alt="Prof. (Dr.) P. K. Sadhu" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) P. K. Sadhu</h3>
              <div class="member-role">National Advisory (Academic)</div>
              <p class="member-affiliation">Senior Professor, IIT (ISM) Dhanbad</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-academic">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/arockia_rajan.jpg'); ?>" alt="Prof. (Dr.) Arockia Rajan A" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Arockia Rajan A</h3>
              <div class="member-role">National Advisory (Academic)</div>
              <p class="member-affiliation">Professor, IIT Madras</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-academic">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/soumya_ranjan_mohanty.jpg'); ?>" alt="Prof. (Dr.) Soumya Ranjan Mohanty" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Soumya Ranjan Mohanty</h3>
              <div class="member-role">National Advisory (Academic)</div>
              <p class="member-affiliation">Professor, IIT BHU Varanasi</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-academic">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/kailash_chandra_ray.jpg'); ?>" alt="Prof. (Dr.) Kailash Chandra Ray" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Kailash Chandra Ray</h3>
              <div class="member-role">National Advisory (Academic)</div>
              <p class="member-affiliation">Professor, IIT Patna</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-academic">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/kaushik_nayak.jpg'); ?>" alt="Prof. (Dr.) Kaushik Nayak" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Kaushik Nayak</h3>
              <div class="member-role">National Advisory (Academic)</div>
              <p class="member-affiliation">Professor, IIT Hyderabad</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-academic">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/priyadarsi_de.jpg'); ?>" alt="Prof. (Dr.) Priyadarsi De" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Priyadarsi De</h3>
              <div class="member-role">National Advisory (Academic)</div>
              <p class="member-affiliation">IISER Kolkata</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-academic">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/kaushik_ganguly.jpg'); ?>" alt="Prof. (Dr.) Kaushik Ganguly" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Kaushik Ganguly</h3>
              <div class="member-role">National Advisory (Academic)</div>
              <p class="member-affiliation">Jadavpur University</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-academic">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/subhasis_bhaumik.jpg'); ?>" alt="Prof. (Dr.) Subhasis Bhaumik" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Subhasis Bhaumik</h3>
              <div class="member-role">National Advisory (Academic)</div>
              <p class="member-affiliation">IIEST Shibpur</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-academic">
            <div class="committee-member-card">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/angsuman_sarkar.jpg'); ?>" alt="Prof. (Dr.) Angsuman Sarkar" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Prof. (Dr.) Angsuman Sarkar</h3>
              <div class="member-role">National Advisory (Academic)</div>
              <p class="member-affiliation">Kalyani Government Engineering College (KGEC)</p>
            </div>
          </div>

          <!-- National Advisory (Industry) -->
          <div class="committee-card-wrap" data-category="national-industry">
            <div class="committee-member-card" style="border-left: 4px solid #38bdf8;">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/debobrata_nayak.jpg'); ?>" alt="Dr. Debobrata Nayak" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Dr. Debobrata Nayak</h3>
              <div class="member-role">National Advisory (Industry)</div>
              <p class="member-affiliation">Director Cyber Security, PwC India</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-industry">
            <div class="committee-member-card" style="border-left: 4px solid #38bdf8;">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/saikat_roy.jpg'); ?>" alt="Mr. Saikat Roy" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Mr. Saikat Roy</h3>
              <div class="member-role">National Advisory (Industry)</div>
              <p class="member-affiliation">Tata Consultancy Services (TCS)</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-industry">
            <div class="committee-member-card" style="border-left: 4px solid #38bdf8;">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/manjit_nayak.jpg'); ?>" alt="Mr. Manjit Nayak" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Mr. Manjit Nayak</h3>
              <div class="member-role">National Advisory (Industry)</div>
              <p class="member-affiliation">Director, STPI Kolkata</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-industry">
            <div class="committee-member-card" style="border-left: 4px solid #38bdf8;">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/soumya_ghosh.jpg'); ?>" alt="Dr. Soumya Ghosh" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Dr. Soumya Ghosh</h3>
              <div class="member-role">National Advisory (Industry)</div>
              <p class="member-affiliation">Lead Scientist, GE Global Research</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-industry">
            <div class="committee-member-card" style="border-left: 4px solid #38bdf8;">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/subarna_kanti_das.jpg'); ?>" alt="Mr. Subarna Kanti Das" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Mr. Subarna Kanti Das</h3>
              <div class="member-role">National Advisory (Industry)</div>
              <p class="member-affiliation">ITC Limited</p>
            </div>
          </div>

          <div class="committee-card-wrap" data-category="national-industry">
            <div class="committee-member-card" style="border-left: 4px solid #38bdf8;">
              <div class="member-photo-wrap">
            <img src="<?php echo asset_url('images/committee/soumitra_mukhapadhhay.jpg'); ?>" alt="Dr. Soumitra Mukhapadhhay" class="member-photo" width="96" height="96" loading="lazy">
          </div>
              <h3 class="member-name">Dr. Soumitra Mukhapadhhay</h3>
              <div class="member-role">National Advisory (Industry)</div>
              <p class="member-affiliation">GE Healthcare</p>
            </div>
          </div>
        </div>
      </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
