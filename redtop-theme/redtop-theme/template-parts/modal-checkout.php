<div id="checkoutModal" class="modal-overlay" style="display:none;" aria-modal="true" role="dialog" aria-labelledby="checkoutModalTitle">
  <div class="modal-box">
    <button class="modal-close" id="modalClose" aria-label="Close checkout"><i class="fas fa-times" aria-hidden="true"></i></button>
    <div id="checkoutFormWrap">
      <div class="modal-header">
        <div id="checkoutModalTitle" style="font-family:'Syne',sans-serif;font-weight:800;font-size:1.25rem;color:#1A1A2E;">RED<span style="color:#DC2626;">TOP</span> <span style="font-size:0.8rem;font-weight:500;color:#6A6A8A;">Consultancy</span></div>
        <div class="modal-secure"><i class="fas fa-lock" aria-hidden="true"></i> Secure Checkout</div>
      </div>
      <div class="modal-product">
        <strong id="mpName">Service Package</strong>
        <span class="mp-price" id="mpPrice">KES —</span>
      </div>
      <form id="checkoutForm" novalidate>
        <?php wp_nonce_field('redtop_nonce','redtop_checkout_nonce'); ?>
        <div class="modal-form-row">
          <div class="modal-group"><label for="chk-name">Full Name *</label><input type="text" id="chk-name" required placeholder="Jane Doe"></div>
          <div class="modal-group"><label for="chk-email">Email *</label><input type="email" id="chk-email" required placeholder="jane@company.com"></div>
        </div>
        <div class="modal-form-row">
          <div class="modal-group"><label for="chk-phone">Phone *</label><input type="tel" id="chk-phone" required placeholder="+254 7XX XXX XXX"></div>
          <div class="modal-group"><label for="chk-amount">Agreed Amount (KES) *</label><input type="number" id="chk-amount" required placeholder="e.g. 25000" min="1"></div>
        </div>
        <div class="modal-group"><label for="chk-company">Company (optional)</label><input type="text" id="chk-company" placeholder="Your Company Ltd"></div>
        <div class="modal-group"><label for="chk-notes">Reference / Notes</label><textarea id="chk-notes" rows="2" placeholder="Invoice number, project reference, or notes..."></textarea></div>
        <div class="modal-payment-methods">
          <p style="font-size:0.78rem;font-weight:700;color:#8A8AAA;letter-spacing:1px;text-transform:uppercase;margin-bottom:10px;">Payment powered by</p>
          <div class="pm-logos">
            <div class="pm-logo pesapal-badge"><i class="fas fa-shield-alt" style="color:#0070E0;"></i> PesaPal</div>
            <div class="pm-logo"><i class="fas fa-mobile-alt" style="color:#4CAF50;"></i> M-Pesa</div>
            <div class="pm-logo"><i class="fab fa-cc-visa" style="color:#1A1F71;font-size:1.1rem;"></i> Visa</div>
            <div class="pm-logo"><i class="fab fa-cc-mastercard" style="color:#EB001B;font-size:1.1rem;"></i> MC</div>
          </div>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:16px;font-size:1rem;">
          <i class="fas fa-lock" aria-hidden="true"></i> Proceed to Secure Payment
        </button>
        <p id="checkoutMsg" style="font-size:0.82rem;margin-top:10px;text-align:center;display:none;"></p>
        <p style="font-size:0.75rem;color:#9A9ABB;text-align:center;margin-top:10px;line-height:1.6;">
          By proceeding you agree to our <a href="#" class="policy-link" data-policy="refund" style="color:#DC2626;font-weight:600;">Refund &amp; Terms Policy</a>.
        </p>
      </form>
    </div>
    <div id="checkoutSuccess" style="display:none;text-align:center;padding:32px 0;">
      <div style="font-size:4rem;margin-bottom:16px;">✅</div>
      <h3 style="color:#1A1A2E;margin-bottom:10px;font-size:1.5rem;">Order Submitted!</h3>
      <p id="checkoutSuccessMsg" style="color:#5A5A7A;font-size:0.97rem;line-height:1.7;max-width:380px;margin:0 auto 8px;">Thank you! We will contact you within 24 hours to confirm payment and kick off your project.</p>
      <p id="checkoutRef" style="font-family:'Syne',sans-serif;font-size:0.85rem;color:#DC2626;font-weight:700;margin-bottom:20px;"></p>
      <button class="btn btn-primary" id="successClose">Done</button>
    </div>
  </div>
</div>
