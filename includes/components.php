<?php
/**
 * ACMESGA 2027 - Reusable Section Renderers
 * Keeps homepage and inner pages synchronized from config/conference.json
 */

function track_icon_svg($iconName) {
    $icons = [
        'signal' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>',
        'bolt' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
        'heart-pulse' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>',
        'cpu' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>',
        'sparkles' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3l1.8 5.4L19 10l-5.2 1.6L12 17l-1.8-5.4L5 10l5.2-1.6L12 3z"/></svg>',
    ];
    return $icons[$iconName] ?? $icons['sparkles'];
}

function render_tracks_interactive($conf, $expandByDefault = false) {
    $tracks = $conf['tracks'] ?? [];
    ?>
    <div class="tracks-toolbar">
      <div class="search-input-wrap">
        <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <label for="track-search" class="sr-only">Search technical tracks or keywords</label>
        <input id="track-search" type="search" class="search-input" placeholder="Search tracks or keywords (e.g. 5G, Smart Grid, ECG, Deep Learning, Blockchain)...">
        <button id="track-clear" type="button" class="search-clear-btn">Clear</button>
      </div>

      <div class="filter-chips" role="tablist" aria-label="Filter tracks by category">
        <button type="button" class="filter-chip track-filter-chip active" data-filter="all" role="tab" aria-selected="true">All Tracks (<?php echo count($tracks); ?>)</button>
        <?php foreach ($tracks as $t): ?>
          <button type="button" class="filter-chip track-filter-chip" data-filter="<?php echo e($t['slug']); ?>" role="tab" aria-selected="false">
            <?php echo e($t['categoryLabel']); ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div id="track-count" class="tracks-meta-row" aria-live="polite">
        Showing <?php echo count($tracks); ?> of <?php echo count($tracks); ?> official tracks
      </div>
    </div>

    <div class="grid-3">
      <?php foreach ($tracks as $t):
        $searchBlob = implode(' ', array_merge([$t['number'], $t['name'], $t['department'], $t['shortDesc']], $t['keywords'], $t['topics']));
      ?>
        <article id="<?php echo e($t['id']); ?>" class="track-card track-card-item" data-category="<?php echo e($t['slug']); ?>" data-search="<?php echo e($searchBlob); ?>">
          <div>
            <div class="track-card-top">
              <span class="track-badge">TRACK <?php echo e($t['number']); ?></span>
              <span class="track-icon"><?php echo track_icon_svg($t['icon'] ?? 'sparkles'); ?></span>
            </div>
            <h3 class="track-title"><?php echo e($t['name']); ?></h3>
            <div class="track-dept"><?php echo e($t['department']); ?></div>
            <p class="track-desc"><?php echo e($t['shortDesc']); ?></p>
            <div class="track-tags">
              <?php foreach ($t['keywords'] as $kw): ?>
                <span class="track-tag"><?php echo e($kw); ?></span>
              <?php endforeach; ?>
            </div>
          </div>

          <details class="track-topics-details" <?php echo $expandByDefault ? 'open' : ''; ?>>
            <summary>
              <span>View Subtopics (<?php echo count($t['topics']); ?>)</span>
              <span aria-hidden="true">▾</span>
            </summary>
            <ul class="track-topics-list">
              <?php foreach ($t['topics'] as $topic): ?>
                <li><?php echo e($topic); ?></li>
              <?php endforeach; ?>
            </ul>
          </details>
        </article>
      <?php endforeach; ?>
    </div>

    <div id="track-empty" class="notice-banner" style="margin-top: 1.5rem; text-align: center;" hidden>
      No matching conference tracks found for your search query. Try clearing the search filter or selecting <strong>All Tracks</strong>.
    </div>
    <?php
}

function render_dates_grid($conf) {
    $dates = $conf['importantDates'] ?? [];
    ?>
    <div class="grid-4">
      <?php foreach ($dates as $d): ?>
        <div class="date-card card-hover <?php echo !empty($d['featured']) ? 'featured' : ''; ?>">
          <span class="date-pill"><?php echo e($d['badge']); ?></span>
          <div class="date-milestone"><?php echo e($d['milestone']); ?></div>
          <div class="date-value"><?php echo e($d['date']); ?></div>
          <p class="date-desc"><?php echo e($d['description']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <?php
}

function render_fee_table_and_calculator($conf) {
    $reg = $conf['registrationFees'] ?? [];
    $cats = $reg['categories'] ?? [];
    ?>
    <div class="notice-banner" style="margin-bottom: 1.75rem;">
      <strong>Official Fee Policy Notice:</strong> <?php echo e($reg['statusNotice'] ?? ''); ?>
    </div>

    <div class="table-scroll-wrap" style="margin-bottom: 2.25rem;">
      <table class="fee-table" aria-label="ACMESGA 2027 Official Registration Fees">
        <thead>
          <tr>
            <th rowspan="2">Participant Type</th>
            <th colspan="2" style="text-align: center;">Early Bird</th>
            <th colspan="2" style="text-align: center;">Late</th>
          </tr>
          <tr class="sub-head">
            <th>Indian (INR)</th>
            <th>Other Countries (USD)</th>
            <th>Indian (INR)</th>
            <th>Other Countries (USD)</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cats as $c):
            $ebIn = $c['fees']['earlyBird']['india']['formatted'];
            $ebOut = $c['fees']['earlyBird']['other']['formatted'];
            $ltIn = $c['fees']['late']['india']['formatted'];
            $ltOut = $c['fees']['late']['other']['formatted'];
          ?>
            <tr>
              <td>
                <strong style="color: var(--text-primary);"><?php echo e($c['label']); ?></strong><br>
                <span style="font-size: 0.78rem; color: var(--text-secondary);"><?php echo e($c['description']); ?></span>
              </td>
              <td><span class="fee-amount"><?php echo e($ebIn); ?></span></td>
              <td><span class="fee-amount"><?php echo e($ebOut); ?></span></td>
              <td><span class="fee-amount"><?php echo e($ltIn); ?></span></td>
              <td><span class="fee-amount"><?php echo e($ltOut); ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Interactive 12-Combination Fee Calculator -->
    <div class="card">
      <div style="margin-bottom: 1.25rem;">
        <span class="section-tag">Interactive Tool</span>
        <h3 style="margin: 0 0 0.35rem 0; font-size: 1.3rem;">Registration Fee Calculator</h3>
        <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">
          Select your participant type, region, and registration tier below to view the exact applicable fee.
        </p>
      </div>

      <div class="calc-grid">
        <div class="form-group">
          <label for="calc-type" class="form-label">Participant Type</label>
          <select id="calc-type" class="form-select">
            <?php foreach ($cats as $c): ?>
              <option value="<?php echo e($c['id']); ?>"><?php echo e($c['label']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="calc-region" class="form-label">Participant Region</label>
          <select id="calc-region" class="form-select">
            <option value="india">India (INR)</option>
            <option value="other">Other Countries (USD)</option>
          </select>
        </div>

        <div class="form-group">
          <label for="calc-period" class="form-label">Registration Period</label>
          <select id="calc-period" class="form-select">
            <option value="earlyBird">Early Bird</option>
            <option value="late">Late</option>
          </select>
        </div>
      </div>

      <div class="calc-result-box" aria-live="polite">
        <div>
          <div style="font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-secondary); font-weight: 700;">Applicable Registration Fee</div>
          <div id="calc-summary" style="font-size: 0.92rem; color: var(--text-primary); margin-top: 0.25rem;">Industry (Author) • Indian Participant (INR) • Early Bird Rate</div>
        </div>
        <div id="calc-price" class="calc-result-price">₹12,000 INR</div>
      </div>
    </div>
    <?php
}

function member_initials($name) {
    $clean = preg_replace('/^(Prof\.|Dr\.|Mr\.|Ms\.|Sardar|\(Dr\.\))\s*/i', '', trim($name));
    $parts = preg_split('/\s+/', $clean);
    $ini = '';
    foreach (array_slice($parts, 0, 2) as $p) {
        if ($p !== '') $ini .= strtoupper(substr($p, 0, 1));
    }
    return $ini ?: 'AC';
}

function render_committee_card($m, $group, $featured = false) {
    $photo = trim($m['photo'] ?? '');
    $initials = member_initials($m['name']);
    $role = $m['role'] ?? ($m['designation'] ?? '');
    $sub = $m['designation'] ?? '';
    $aff = $m['affiliation'] ?? '';
    $bio = trim($m['bio'] ?? '');
    $expertise = trim($m['expertise'] ?? '');
    ?>
    <article class="committee-card committee-member-card <?php echo $featured ? 'featured' : ''; ?>" data-group="<?php echo e($group); ?>">
      <?php if ($photo !== ''): ?>
        <img src="<?php echo e(base_url($photo)); ?>" alt="<?php echo e($m['name']); ?>" class="member-avatar" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';">
        <span class="member-avatar-fallback" style="display: none;" aria-hidden="true"><?php echo e($initials); ?></span>
      <?php else: ?>
        <span class="member-avatar-fallback" aria-hidden="true"><?php echo e($initials); ?></span>
      <?php endif; ?>
      <div>
        <?php if ($role !== ''): ?>
          <div class="member-role"><?php echo e($role); ?></div>
        <?php endif; ?>
        <h4 class="member-name"><?php echo e($m['name']); ?></h4>
        <?php if ($sub !== '' && $sub !== $role): ?>
          <p class="member-meta"><?php echo e($sub); ?></p>
        <?php endif; ?>
        <?php if ($aff !== ''): ?>
          <p class="member-meta" style="color: var(--text-muted);"><?php echo e($aff); ?></p>
        <?php endif; ?>
        <?php if ($expertise !== ''): ?>
          <p class="member-meta" style="margin-top: 0.3rem; color: var(--text-secondary);"><strong>Expertise:</strong> <?php echo e($expertise); ?></p>
        <?php endif; ?>
        <?php if ($bio !== ''): ?>
          <p class="member-meta" style="margin-top: 0.35rem; line-height: 1.55;"><?php echo e($bio); ?></p>
        <?php endif; ?>
        <?php if (!empty($m['email'])): ?>
          <p class="member-meta" style="margin-top: 0.2rem;"><a href="mailto:<?php echo e($m['email']); ?>"><?php echo e($m['email']); ?></a></p>
        <?php endif; ?>
      </div>
    </article>
    <?php
}
