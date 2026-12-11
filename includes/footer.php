<?php
$conf = get_conference_data();
$meta = $conf['meta'] ?? [];
$linkedinUrl = $meta['linkedinUrl'] ?? '';
?>
  <!-- Site Footer -->
  <footer class="site-footer" role="contentinfo">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
            <span class="brand-badge" style="width: 42px; height: 42px;">
              <img src="<?php echo e(asset_url('logos/jisce-crest.png')); ?>" alt="JIS College of Engineering Crest">
            </span>
            <div>
              <div class="brand-title" style="font-size: 1.05rem;">ACMESGA <span>2027</span></div>
              <div style="font-size: 0.76rem; color: var(--text-secondary);">JIS College of Engineering, Kalyani</div>
            </div>
          </div>
          <p style="font-size: 0.86rem; line-height: 1.65; margin: 0 0 1rem 0;">
            <?php echo e($meta['officialName']); ?>. Organized by <?php echo e($meta['organizersShort']); ?>.
          </p>
          <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
            <span class="hero-logo-pill" style="padding: 0.3rem 0.7rem; min-height: 36px;">
              <img src="<?php echo e(asset_url('logos/atlantis-springer.svg')); ?>" alt="Atlantis Press, part of Springer Nature" style="height: 24px;">
            </span>
          </div>
        </div>

        <div>
          <h3 class="footer-heading">Conference</h3>
          <ul class="footer-links">
            <li><a href="<?php echo e(base_url('about.php')); ?>">About Conference</a></li>
            <li><a href="<?php echo e(base_url('call-for-papers.php')); ?>">Technical Tracks (1–5)</a></li>
            <li><a href="<?php echo e(base_url('dates.php')); ?>">Important Dates</a></li>
            <li><a href="<?php echo e(base_url('speakers.php')); ?>">Keynote Speakers</a></li>
            <li><a href="<?php echo e(base_url('committee.php')); ?>">Committees</a></li>
          </ul>
        </div>

        <div>
          <h3 class="footer-heading">Authors &amp; Delegates</h3>
          <ul class="footer-links">
            <li><a href="<?php echo e(base_url('submit.php')); ?>">Submit Paper (CMT)</a></li>
            <li><a href="<?php echo e(base_url('register.php')); ?>">Registration &amp; Fees</a></li>
            <li><a href="<?php echo e(base_url('participants.php')); ?>">Participants Guide</a></li>
            <li><a href="<?php echo e(base_url('downloads.php')); ?>">Poster &amp; Downloads</a></li>
            <li><a href="<?php echo e($meta['reviewerFormUrl']); ?>" target="_blank" rel="noopener noreferrer">Apply as a Reviewer ↗</a></li>
            <li><a href="<?php echo e(base_url('archive.php')); ?>">Previous Editions</a></li>
          </ul>
        </div>

        <div>
          <h3 class="footer-heading">Venue &amp; Contact</h3>
          <p style="font-size: 0.85rem; margin: 0 0 0.65rem 0; line-height: 1.6;">
            <strong style="color: var(--text-primary);"><?php echo e($meta['institution']); ?></strong><br>
            <?php echo e($meta['venueAddress']); ?>
          </p>
          <p style="font-size: 0.85rem; margin: 0 0 0.85rem 0;">
            Email: <a href="mailto:<?php echo e($meta['email']); ?>"><?php echo e($meta['email']); ?></a><br>
            Phone: <?php echo e($meta['phone']); ?>
          </p>
          <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; font-size: 0.82rem;">
            <a href="<?php echo e($meta['jiscePortalUrl']); ?>" target="_blank" rel="noopener noreferrer">jiscollege.ac.in ↗</a>
            <a href="<?php echo e($meta['jisGroupUrl']); ?>" target="_blank" rel="noopener noreferrer">jisgroup.org ↗</a>
          </div>
        </div>
      </div>

      <div class="footer-bottom-links">
        <div style="display: flex; gap: 1.25rem; flex-wrap: wrap;">
          <a href="<?php echo e($meta['officialWebsiteUrl']); ?>" target="_blank" rel="noopener noreferrer">Official Poster Portal URL ↗</a>
          <a href="<?php echo e(base_url('venue-contact.php#contact')); ?>">Contact Secretariat</a>
          <a href="<?php echo e(base_url('index.php#faq')); ?>">FAQ</a>
        </div>
        <button id="back-to-top" type="button" class="btn btn-outline btn-sm">Back to Top ↑</button>
      </div>

      <div class="footer-maintenance">
        <span>Maintained by</span>
        <?php if ($linkedinUrl !== ''): ?>
          <a href="<?php echo e($linkedinUrl); ?>" target="_blank" rel="noopener noreferrer" class="maintenance-link" aria-label="Saptarshi Majumder LinkedIn profile (opens in new tab)">
            <span>Saptarshi Majumder</span>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
          </a>
        <?php else: ?>
          <span>Saptarshi Majumder</span>
        <?php endif; ?>
      </div>
    </div>
  </footer>

  <!-- Official Poster Lightbox Modal -->
  <dialog id="poster-dialog" class="poster-dialog" aria-labelledby="poster-dialog-title">
    <div class="dialog-toolbar">
      <strong id="poster-dialog-title">ACMESGA 2027 Official Call for Papers Poster</strong>
      <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <button id="poster-zoom-btn" type="button" class="btn btn-outline btn-sm">Zoom In (150%)</button>
        <a href="<?php echo e(asset_url('downloads/ACMESGA_2027_Official_Poster.pdf')); ?>" class="btn btn-primary btn-sm" download>Download PDF</a>
        <button id="poster-close-btn" type="button" class="btn btn-outline btn-sm" aria-label="Close poster preview">Close ✕</button>
      </div>
    </div>
    <div class="dialog-img-wrap">
      <img id="poster-modal-img" src="<?php echo e(asset_url('images/acmesga-official-poster.png')); ?>" alt="Official ACMESGA 2027 Call for Papers Poster showing tracks 1-5, dates, Atlantis Press, and Microsoft CMT QR code">
    </div>
  </dialog>

  <div id="toast-notification" class="toast-notification" role="status" aria-live="polite"></div>

  <script src="<?php echo e(asset_url('js/conference-data.js')); ?>"></script>
  <script src="<?php echo e(asset_url('js/main.js')); ?>"></script>
</body>
</html>
