<?php
$page_title = "Registration & Tariff | ACMESGA 2K27 | JIS College of Engineering";
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$prefill_code = sanitize($_GET['code'] ?? '');
$success_code = sanitize($_GET['success'] ?? '');
?>

<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo base_url('index.php'); ?>">Home</a>
      <span>/</span>
      <span>Registration</span>
    </div>
    <h1 class="page-title">Conference Registration &amp; Fee Payment</h1>
    <p class="page-description">
      Complete your author or delegate registration for ACMESGA 2K27. Verify tariff categories, submit transaction proof, and receive confirmation credentials.
    </p>
  </div>
</div>

<main id="main-content">
  <section class="section">
    <div class="container">
      <?php if (!empty($success_code)): ?>
        <div class="card" style="border: 2px solid var(--tech-emerald-600); background: #ecfdf5; margin-bottom: 2.5rem; text-align: center; padding: 2.5rem;">
          <div style="font-size: 3rem; margin-bottom: 0.5rem;">🎉</div>
          <h2 style="color: var(--tech-emerald-700); margin-bottom: 0.5rem;">Registration Received!</h2>
          <p style="font-size: 1.1rem; color: var(--text-main);">
            Your official Registration Reference Code is: <strong style="font-family: var(--font-mono); font-size: 1.3rem; color: var(--primary-900);"><?php echo htmlspecialchars($success_code); ?></strong>
          </p>
          <p style="color: var(--text-muted); max-width: 650px; margin: 0 auto 1.5rem auto;">
            Our finance secretariat will verify your bank transaction UTR against institutional records and dispatch your formal Delegate Kit Pass and tax invoice within 2 working days.
          </p>
          <button onclick="window.print()" class="btn btn-outline btn-sm">🖨️ Print Registration Acknowledgement</button>
        </div>
      <?php endif; ?>

      <!-- Tariff Table & Calculator Strip -->
      <div class="cards-grid-2" style="align-items: flex-start; margin-bottom: 3rem;">
        <!-- Domestic Rates -->
        <div>
          <span class="section-subtitle">Tariff Breakdown</span>
          <h2>Indian Authors &amp; Delegates (INR)</h2>
          <div class="fee-table-container" style="margin-top: 1rem;">
            <table class="fee-table">
              <thead>
                <tr>
                  <th>Category</th>
                  <th>Tariff</th>
                  <th>Scope</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><strong>Faculty &amp; Academicians</strong></td>
                  <td><span class="fee-price">₹8,000</span></td>
                  <td>1 Paper, Presentation, Kit, Gala Dinner.</td>
                </tr>
                <tr>
                  <td><strong>Research Scholars / Students</strong></td>
                  <td><span class="fee-price">₹7,000</span></td>
                  <td>Valid student verification required.</td>
                </tr>
                <tr>
                  <td><strong>Industry Delegates</strong></td>
                  <td><span class="fee-price">₹10,000</span></td>
                  <td>Full access to technical &amp; panel tracks.</td>
                </tr>
                <tr>
                  <td><strong>Attendee / Listener</strong></td>
                  <td><span class="fee-price">₹2,500</span></td>
                  <td>Full attendance pass with Certificate.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- International Rates & Bank Wire -->
        <div>
          <span class="section-subtitle">Overseas &amp; Bank Details</span>
          <h2>Foreign Delegates ($ USD)</h2>
          <div class="fee-table-container" style="margin-top: 1rem;">
            <table class="fee-table">
              <thead>
                <tr>
                  <th>Category</th>
                  <th>Tariff</th>
                  <th>Mode</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><strong>Foreign Authors (All Types)</strong></td>
                  <td><span class="fee-price">$100 USD</span></td>
                  <td>Hybrid (In-person or Virtual)</td>
                </tr>
                <tr>
                  <td><strong>Foreign Student Authors</strong></td>
                  <td><span class="fee-price">$80 USD</span></td>
                  <td>Student ID verification</td>
                </tr>
                <tr>
                  <td><strong>Foreign Non-Author Listener</strong></td>
                  <td><span class="fee-price">$50 USD</span></td>
                  <td>Virtual stream pass</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Official Bank Details Card -->
          <div class="card" style="border-left: 4px solid var(--primary-700); background: #ffffff;">
            <h3 style="color: var(--primary-900); font-size: 1.1rem; margin-bottom: 0.5rem;">Official Bank Wire Details</h3>
            <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
              <tr><td style="padding: 3px 0; font-weight: 700;">Account:</td><td>JIS College of Engineering</td></tr>
              <tr><td style="padding: 3px 0; font-weight: 700;">Bank:</td><td>Punjab National Bank</td></tr>
              <tr><td style="padding: 3px 0; font-weight: 700;">A/C Number:</td><td style="font-family: var(--font-mono); font-weight: 700; color: var(--primary-800);">6619000100037177</td></tr>
              <tr><td style="padding: 3px 0; font-weight: 700;">IFSC Code:</td><td style="font-family: var(--font-mono); font-weight: 700; color: var(--primary-800);">PUNB0661900</td></tr>
              <tr><td style="padding: 3px 0; font-weight: 700;">Branch:</td><td>Kanchrapara, Nadia, West Bengal</td></tr>
            </table>
          </div>
        </div>
      </div>

      <!-- Registration Form -->
      <div class="card" style="border-top: 4px solid var(--accent-gold-600); max-width: 900px; margin: 0 auto;">
        <div style="margin-bottom: 1.5rem;">
          <span class="section-subtitle">Author &amp; Delegate Portal</span>
          <h2 style="font-size: 1.7rem; color: var(--primary-900);">Submit Delegate Registration</h2>
          <p style="font-size: 0.92rem; color: var(--text-muted); margin-bottom: 0;">
            Please ensure you have completed the bank wire or electronic transfer prior to submitting this form. Retain your UTR reference code.
          </p>
        </div>

        <form action="<?php echo base_url('api/register_delegate.php'); ?>" method="POST" enctype="multipart/form-data">
          <div class="cards-grid-2" style="gap: 1.25rem; margin-bottom: 1.25rem;">
            <!-- Category -->
            <div class="form-group">
              <label for="category">Registration Category *</label>
              <select id="category" name="category" class="form-select" required onchange="updateTariffAmount(this)">
                <option value="Faculty & Academicians (INR 8,000)" data-amount="8000" data-currency="INR">Faculty &amp; Academicians — ₹8,000 INR</option>
                <option value="Research Scholars & Students (INR 7,000)" data-amount="7000" data-currency="INR">Research Scholars / Students — ₹7,000 INR</option>
                <option value="Industry Professional (INR 10,000)" data-amount="10000" data-currency="INR">Industry Professional — ₹10,000 INR</option>
                <option value="Non-Author Attendee (INR 2,500)" data-amount="2500" data-currency="INR">Attendee / Listener Pass — ₹2,500 INR</option>
                <option value="Foreign Author (USD 100)" data-amount="100" data-currency="USD">Foreign Author — $100 USD</option>
                <option value="Foreign Student (USD 80)" data-amount="80" data-currency="USD">Foreign Student Author — $80 USD</option>
                <option value="Foreign Attendee (USD 50)" data-amount="50" data-currency="USD">Foreign Attendee Pass — $50 USD</option>
              </select>
            </div>

            <!-- Paper Code -->
            <div class="form-group">
              <label for="submission_code">Accepted Paper Code (Optional for Attendees)</label>
              <input type="text" id="submission_code" name="submission_code" class="form-input" placeholder="e.g. ACMESGA27-P104" value="<?php echo htmlspecialchars($prefill_code); ?>">
            </div>
          </div>

          <div class="cards-grid-2" style="gap: 1.25rem; margin-bottom: 1.25rem;">
            <!-- Name -->
            <div class="form-group">
              <label for="delegate_name">Delegate Full Name *</label>
              <input type="text" id="delegate_name" name="delegate_name" class="form-input" placeholder="e.g. Dr. Alok Srivastav" required>
            </div>

            <!-- Email -->
            <div class="form-group">
              <label for="reg_email">Email Address *</label>
              <input type="email" id="reg_email" name="email" class="form-input" placeholder="e.g. delegate@university.edu" required>
            </div>
          </div>

          <div class="cards-grid-2" style="gap: 1.25rem; margin-bottom: 1.25rem;">
            <!-- Phone -->
            <div class="form-group">
              <label for="phone">Phone / WhatsApp Number *</label>
              <input type="tel" id="phone" name="phone" class="form-input" placeholder="e.g. +91 98765 43210" required>
            </div>

            <!-- Affiliation -->
            <div class="form-group">
              <label for="reg_affiliation">Institution / Organization *</label>
              <input type="text" id="reg_affiliation" name="affiliation" class="form-input" placeholder="e.g. JIS College of Engineering, Kalyani" required>
            </div>
          </div>

          <!-- Payment Details Box -->
          <div style="background: var(--surface-alt); padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--surface-border); margin-bottom: 1.5rem;">
            <h4 style="color: var(--primary-900); font-size: 1.05rem; margin-bottom: 1rem;">Bank Payment Remittance Details</h4>
            
            <div class="cards-grid-3" style="gap: 1rem; margin-bottom: 1rem;">
              <div class="form-group">
                <label for="payment_mode">Remittance Mode *</label>
                <select id="payment_mode" name="payment_mode" class="form-select">
                  <option value="NEFT/RTGS">NEFT / RTGS</option>
                  <option value="IMPS/UPI">IMPS / UPI</option>
                  <option value="SWIFT Wire">SWIFT International Wire</option>
                  <option value="Bank Challan">Direct Bank Challan</option>
                </select>
              </div>

              <div class="form-group">
                <label for="transaction_utr">Transaction Reference / UTR Number *</label>
                <input type="text" id="transaction_utr" name="transaction_utr" class="form-input" placeholder="e.g. PUNBN27012345678" required>
              </div>

              <div class="form-group">
                <label for="amount">Calculated Amount</label>
                <input type="text" id="amount_display" class="form-input" value="₹8,000 INR" readonly style="font-weight: 700; background: #e2e8f0;">
                <input type="hidden" id="amount" name="amount" value="8000">
                <input type="hidden" id="currency" name="currency" value="INR">
              </div>
            </div>

            <div class="form-group">
              <label for="receipt">Upload Payment Receipt Screenshot or PDF</label>
              <input type="file" id="receipt" name="receipt" accept=".jpg,.jpeg,.png,.pdf">
              <p style="font-size: 0.8rem; color: var(--text-subtle); margin-top: 0.35rem; margin-bottom: 0;">Upload screenshot showing sender account, amount, and UTR timestamp (Max 10 MB).</p>
            </div>
          </div>

          <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 1.05rem;">
            Submit Conference Registration &amp; Generate Acknowledgment →
          </button>
        </form>
      </div>
    </div>
  </section>
</main>

<script>
function updateTariffAmount(select) {
  var selected = select.options[select.selectedIndex];
  var amt = selected.getAttribute('data-amount') || '8000';
  var cur = selected.getAttribute('data-currency') || 'INR';
  document.getElementById('amount').value = amt;
  document.getElementById('currency').value = cur;
  var symbol = cur === 'INR' ? '₹' : '$';
  document.getElementById('amount_display').value = symbol + Number(amt).toLocaleString() + ' ' + cur;
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
