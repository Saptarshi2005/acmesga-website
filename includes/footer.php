<?php require_once __DIR__ . '/../config/config.php'; ?>
  <!-- Site Footer -->
  <footer class="site-footer" role="contentinfo">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <div style="background: rgba(255, 255, 255, 0.95); display: inline-block; padding: 6px 14px; border-radius: 6px; margin-bottom: 1.25rem;">
            <img src="<?php echo asset_url('images/logo-jisce.png'); ?>" alt="JIS College of Engineering" style="height: 42px; width: auto; display: block;">
          </div>
          <p style="font-size: 0.88rem; line-height: 1.6; color: #94a3b8;">
            <strong><?php echo CONF_SHORT_NAME; ?></strong> — <?php echo CONF_NAME; ?>. Organized by <?php echo CONF_INSTITUTION; ?>, Kalyani, West Bengal.
          </p>
          <div style="font-size: 0.82rem; color: #64748b; margin-top: 1rem;">
            <?php echo CONF_ACCREDITATION; ?>
          </div>
        </div>

        <div class="footer-col">
          <h4>Conference Links</h4>
          <ul class="footer-links">
            <li><a href="<?php echo base_url('index.php'); ?>">Home</a></li>
            <li><a href="<?php echo base_url('about.php'); ?>">About Conference &amp; JISCE</a></li>
            <li><a href="<?php echo base_url('call-for-papers.php'); ?>">Call for Papers (5 Tracks)</a></li>
            <li><a href="<?php echo base_url('dates.php'); ?>">Important Dates</a></li>
            <li><a href="<?php echo base_url('register.php'); ?>">Registration &amp; Tariff</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Authors &amp; Submissions</h4>
          <ul class="footer-links">
            <li><a href="<?php echo base_url('submit.php'); ?>">Submit Manuscript</a></li>
            <li><a href="<?php echo base_url('submission-status.php'); ?>">Track Paper Review Status</a></li>
            <li><a href="<?php echo base_url('programme.php'); ?>">Conference Schedule</a></li>
            <li><a href="<?php echo base_url('committee.php'); ?>">Organizing Committee</a></li>
            <li><a href="<?php echo base_url('downloads.php'); ?>">Brochure &amp; Templates</a></li>
            <li><a href="<?php echo base_url('admin/index.php'); ?>">🔒 Secretariat Admin Portal</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Secretariat &amp; Venue</h4>
          <p style="font-size: 0.88rem; color: #cbd5e1; margin-bottom: 0.5rem;">
            <strong><?php echo CONF_INSTITUTION; ?></strong><br>
            <?php echo CONF_VENUE; ?>
          </p>
          <p style="font-size: 0.85rem; color: #94a3b8;">
            Email: <a href="mailto:<?php echo CONF_EMAIL; ?>" style="color: var(--accent-gold-400);"><?php echo CONF_EMAIL; ?></a><br>
            Phone: <?php echo CONF_PHONE; ?>
          </p>
        </div>
      </div>

      <div class="footer-bottom">
        <div>
          © 2027 JIS College of Engineering. All Rights Reserved. Full-Stack Web Edition.
        </div>
        <div style="display: flex; gap: 1.5rem; align-items: center; flex-wrap: wrap;">
          <a href="https://www.jiscollege.ac.in/" target="_blank" rel="noopener noreferrer" style="color:#94a3b8;">Official College Portal</a>
          <a href="<?php echo base_url('venue-contact.php'); ?>" style="color:#94a3b8;">Privacy &amp; Terms</a>
          <a href="<?php echo base_url('downloads.php'); ?>" style="color:#94a3b8;">Author Kits</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="<?php echo asset_url('js/conference-data.js'); ?>"></script>
  <script src="<?php echo asset_url('js/main.js'); ?>"></script>
</body>
</html>
