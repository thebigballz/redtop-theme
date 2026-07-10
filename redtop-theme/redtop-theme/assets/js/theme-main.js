/* Redtop Consultancy — Main Theme JS */
/* All AJAX calls use wp_localize_script vars via window.redtopData */

(function() {
"use strict";


  // Year
  document.getElementById('year').textContent = new Date().getFullYear();

  // Header scroll
  const header = document.getElementById('header');
  window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 60);
  });

  // Mobile nav
  document.getElementById('mobileToggle').addEventListener('click', () => {
    document.getElementById('navLinks').classList.toggle('active');
  });
  document.querySelectorAll('.nav-links a').forEach(a => {
    a.addEventListener('click', () => document.getElementById('navLinks').classList.remove('active'));
  });

  // Smooth scroll
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const t = document.querySelector(a.getAttribute('href'));
      if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
  });

  // Intersection Observer — fade animations
  const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('visible');
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.fade-in,.fade-left,.fade-right').forEach(el => io.observe(el));

  // Hero bar fill animation
  setTimeout(() => {
    document.querySelectorAll('.hcm-bar-fill').forEach(b => b.classList.add('animated'));
  }, 800);

  // Counter animation
  const countObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.querySelectorAll('[data-count]').forEach(el => {
          const target = parseFloat(el.dataset.count);
          const suffix = el.dataset.suffix || '';
          let start = 0;
          const step = () => {
            start += target / 60;
            el.textContent = (start >= target ? target : Math.floor(start)) + suffix;
            if (start < target) requestAnimationFrame(step);
          };
          requestAnimationFrame(step);
        });
        countObs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
  const metrics = document.querySelector('.metrics');
  if (metrics) countObs.observe(metrics);

  // Form submit
  document.getElementById('quoteForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('.btn');
    btn.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
    btn.style.background = '#16A34A';
    setTimeout(() => {
      btn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
      btn.style.background = '';
      this.reset();
    }, 3500);
  });

  // Ripple effect on buttons
  document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      const ripple = document.createElement('span');
      const rect = this.getBoundingClientRect();
      ripple.style.cssText = `position:absolute;border-radius:50%;background:rgba(255,255,255,0.35);width:20px;height:20px;top:${e.clientY - rect.top - 10}px;left:${e.clientX - rect.left - 10}px;animation:ripple 0.6s linear;pointer-events:none;`;
      this.appendChild(ripple);
      setTimeout(() => ripple.remove(), 600);
    });
  });

  // ── CHECKOUT MODAL ──
  const modal = document.getElementById('checkoutModal');
  const modalClose = document.getElementById('modalClose');
  const successClose = document.getElementById('successClose');

  function openModal(product, amount, currency) {
    document.getElementById('mpName').textContent = product;
    document.getElementById('mpPrice').textContent = currency + ' ' + parseInt(amount).toLocaleString();
    document.getElementById('checkoutFormWrap').style.display = 'block';
    document.getElementById('checkoutSuccess').style.display = 'none';
    document.getElementById('checkoutForm').reset();
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.style.display = 'none';
    document.body.style.overflow = '';
  }

  // Bind all Pay buttons
  document.querySelectorAll('.shop-pay-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      openModal(btn.dataset.product, btn.dataset.amount, btn.dataset.currency);
    });
  });

  modalClose.addEventListener('click', closeModal);
  if (successClose) successClose.addEventListener('click', closeModal);
  modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });

  // Form submit — in production replace this with your PesaPal IPN API call
  document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const name    = document.getElementById('chkName').value.trim();
    const email   = document.getElementById('chkEmail').value.trim();
    const phone   = document.getElementById('chkPhone').value.trim();
    const amount  = document.getElementById('chkAmount').value.trim();
    if (!name || !email || !phone || !amount) {
      alert('Please fill in all required fields including the agreed amount.');
      return;
    }
    // ── PesaPal integration point ──
    // Replace the console.log below with your server-side PesaPal v3 API call:
    //   POST https://pay.pesapal.com/v3/api/Transactions/SubmitOrderRequest
    //   Headers: Authorization: Bearer {token}
    //   Body: { id, currency:"KES", amount, description, callback_url, branch,
    //           billing_address:{ email_address, phone_number, first_name, last_name } }
    // Sandbox: https://cybqa.pesapal.com/pesapalv3
    // Docs:    https://developer.pesapal.com/how-to-integrate/e-commerce/api-30-json/getting-started
    const product = document.getElementById('mpName').textContent;
    console.log('PesaPal order payload:', { name, email, phone, amount: parseFloat(amount), currency:'KES', description: product });
    // Update the modal price display with what the user entered
    document.getElementById('mpPrice').textContent = 'KES ' + parseFloat(amount).toLocaleString();

    // Show success (replace with redirect to PesaPal iframe/URL when live)
    document.getElementById('checkoutFormWrap').style.display = 'none';
    document.getElementById('checkoutSuccess').style.display = 'block';
  });



// ── Policy content store ──
const policies = {
  refund: {
    icon: 'fas fa-undo-alt',
    title: 'Refund &amp; Cancellation Policy',
    body: `
      <p>Clients may request a <strong>full refund within 48 hours</strong> of payment, provided no work has commenced. Once a project has been initiated, a partial refund proportional to uncompleted work may be considered at Redtop Consultancy's sole discretion.</p>
      <p>Monthly retainer services (e.g. Operations Support) may be cancelled with <strong>14 days' written notice</strong> before the next billing cycle. No refunds are issued for completed service months.</p>
      <p>To request a refund, email <a href="mailto:info@redtopconsultancy.co.ke" style="color:#DC2626;font-weight:600;">info@redtopconsultancy.co.ke</a> quoting your PesaPal transaction reference and reason for the request. Refunds, where approved, will be processed within 7 business days to the original payment method.</p>
    `
  },
  delivery: {
    icon: 'fas fa-shipping-fast',
    title: 'Delivery Policy',
    body: `
      <p>All Redtop Consultancy services are delivered digitally and/or on-site as agreed in writing. Upon successful payment confirmation, a member of our team will contact you <strong>within 24 hours on business days</strong> (Mon–Fri, 08:00–18:00 EAT) to initiate your engagement.</p>
      <p>Indicative delivery timelines:</p>
      <ul style="margin:12px 0 12px 20px;color:#5A5A7A;font-size:0.92rem;line-height:1.9;">
        <li>ICT Audits &amp; Consulting — within 5 business days of kickoff</li>
        <li>Website Development — within 10 business days (standard scope)</li>
        <li>Cloud Migrations — per agreed project plan confirmed in writing</li>
        <li>Operations Support — commences within 48 hours of onboarding completion</li>
      </ul>
      <p>All delivery timelines are confirmed in the engagement letter before work begins. Delays caused by the client (e.g. delayed access, content, or approvals) will extend timelines accordingly.</p>
    `
  },
  privacy: {
    icon: 'fas fa-user-shield',
    title: 'Privacy Policy',
    body: `
      <p>Redtop Consultancy Ltd ("we", "us") collects only the personal information necessary to deliver your purchased services. This includes your name, email address, phone number, and company details provided during checkout or consultation.</p>
      <p>Your personal and payment details are <strong>never sold, rented, or shared</strong> with third parties, except:</p>
      <ul style="margin:12px 0 12px 20px;color:#5A5A7A;font-size:0.92rem;line-height:1.9;">
        <li>As required by Kenyan law or regulatory authority</li>
        <li>To process your transaction securely via PesaPal's payment gateway</li>
        <li>To deliver contracted services (e.g. cloud providers, sub-contractors under NDA)</li>
      </ul>
      <p>We comply with Kenya's <strong>Data Protection Act 2019</strong> and GDPR principles. You have the right to request access to, correction of, or deletion of your personal data at any time.</p>
      <p>For data enquiries, contact <a href="mailto:info@redtopconsultancy.co.ke" style="color:#DC2626;font-weight:600;">info@redtopconsultancy.co.ke</a>.</p>
    `
  },
  terms: {
    icon: 'fas fa-gavel',
    title: 'Terms of Service',
    body: `
      <p>By purchasing any service from Redtop Consultancy Ltd you agree to engage our team on the stated scope and to these Terms. Services are provided by certified professionals operating from our registered business address: <strong>P.O Box 4568-20100, Nakuru, Kenya</strong>.</p>
      <p><strong>Payment:</strong> Full or milestone payment is required as agreed before work commences on each phase. All prices are quoted in KES unless otherwise agreed in writing.</p>
      <p><strong>Intellectual Property:</strong> Upon full payment, all deliverables created specifically for you become your property. Redtop Consultancy retains rights to any pre-existing tools, frameworks, or methodologies used in delivery.</p>
      <p><strong>Confidentiality:</strong> Both parties agree to keep confidential all proprietary information shared during the engagement. NDAs are available on request.</p>
      <p><strong>Limitation of Liability:</strong> Redtop Consultancy's total liability shall not exceed the amount paid for the specific service giving rise to the claim.</p>
      <p><strong>Disputes:</strong> Disputes shall first be resolved through direct negotiation. If unresolved within 30 days, disputes shall be referred to mediation under <strong>Kenyan law</strong> in Nakuru County.</p>
      <p>For the full Terms document, contact <a href="mailto:info@redtopconsultancy.co.ke" style="color:#DC2626;font-weight:600;">info@redtopconsultancy.co.ke</a>.</p>
    `
  }
};

// Open policy modal
function openPolicy(key) {
  const p = policies[key];
  if (!p) return;
  document.getElementById('policyContent').innerHTML = \`
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;padding-bottom:18px;border-bottom:1.5px solid #E2E2EE;">
      <div style="width:46px;height:46px;background:rgba(220,38,38,0.08);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#DC2626;font-size:1.2rem;flex-shrink:0;"><i class="\${p.icon}"></i></div>
      <h3 style="font-family:'Syne',sans-serif;font-size:1.3rem;color:#1A1A2E;">\${p.title}</h3>
    </div>
    <div style="color:#5A5A7A;font-size:0.93rem;line-height:1.9;">\${p.body}</div>
    <p style="font-size:0.8rem;color:#9A9ABB;margin-top:20px;padding-top:16px;border-top:1px solid #E2E2EE;">Redtop Consultancy Ltd · P.O Box 4568-20100, Nakuru, Kenya · info@redtopconsultancy.co.ke</p>
  \`;
  const modal = document.getElementById('policyModal');
  modal.style.display = 'flex';
  document.body.style.overflow = 'hidden';
}

document.getElementById('policyModalClose').addEventListener('click', () => {
  document.getElementById('policyModal').style.display = 'none';
  document.body.style.overflow = '';
});
document.getElementById('policyModal').addEventListener('click', e => {
  if (e.target === document.getElementById('policyModal')) {
    document.getElementById('policyModal').style.display = 'none';
    document.body.style.overflow = '';
  }
});

document.querySelectorAll('.policy-link').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    openPolicy(link.dataset.policy);
  });
});


})();

/* ══════════════════════════════════════════
   WORDPRESS AJAX — Contact Form
══════════════════════════════════════════ */
(function() {
  const form = document.getElementById('quoteForm');
  if (!form) return;
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('.btn');
    const msg = document.getElementById('formMsg');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    btn.disabled = true;
    const data = new FormData();
    data.append('action',  'redtop_contact');
    data.append('nonce',   (window.redtopData || {}).nonce || '');
    data.append('name',    (document.getElementById('cf-fname')?.value || '') + ' ' + (document.getElementById('cf-lname')?.value || ''));
    data.append('email',   document.getElementById('cf-email')?.value   || '');
    data.append('phone',   document.getElementById('cf-phone')?.value   || '');
    data.append('service', document.getElementById('cf-service')?.value || '');
    data.append('message', document.getElementById('cf-message')?.value || '');
    const ajaxUrl = (window.redtopData || {}).ajaxUrl || '/wp-admin/admin-ajax.php';
    fetch(ajaxUrl, { method: 'POST', body: data })
      .then(r => r.json())
      .then(res => {
        if (res.success) {
          btn.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
          btn.style.background = '#16A34A';
          if (msg) { msg.textContent = res.data.message; msg.style.color='#16A34A'; msg.style.display='block'; }
          form.reset();
          setTimeout(() => { btn.innerHTML='<i class="fas fa-paper-plane"></i> Send Message'; btn.style.background=''; btn.disabled=false; if(msg)msg.style.display='none'; }, 4000);
        } else {
          btn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
          btn.disabled = false;
          if (msg) { msg.textContent = (res.data||{}).message || 'Error. Please try again.'; msg.style.color='#DC2626'; msg.style.display='block'; }
        }
      })
      .catch(() => { btn.innerHTML='<i class="fas fa-paper-plane"></i> Send Message'; btn.disabled=false; });
  });
})();

/* ══════════════════════════════════════════
   WORDPRESS AJAX — Checkout / PesaPal
══════════════════════════════════════════ */
(function() {
  const modal    = document.getElementById('checkoutModal');
  if (!modal) return;
  const closeBtn = document.getElementById('modalClose');
  const succBtn  = document.getElementById('successClose');

  function openModal(product, currency) {
    document.getElementById('mpName').textContent  = product;
    document.getElementById('mpPrice').textContent = currency + ' —';
    document.getElementById('checkoutFormWrap').style.display = 'block';
    document.getElementById('checkoutSuccess').style.display  = 'none';
    document.getElementById('checkoutForm').reset();
    document.getElementById('checkoutMsg').style.display = 'none';
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }
  function closeModal() {
    modal.style.display = 'none';
    document.body.style.overflow = '';
  }

  document.querySelectorAll('.shop-pay-btn').forEach(btn => {
    btn.addEventListener('click', () => openModal(btn.dataset.product, btn.dataset.currency || 'KES'));
  });

  closeBtn.addEventListener('click', closeModal);
  if (succBtn) succBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });

  document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const submitBtn = this.querySelector('button[type="submit"]');
    const msgEl = document.getElementById('checkoutMsg');
    const name    = document.getElementById('chk-name')?.value.trim();
    const email   = document.getElementById('chk-email')?.value.trim();
    const phone   = document.getElementById('chk-phone')?.value.trim();
    const amount  = document.getElementById('chk-amount')?.value.trim();
    const product = document.getElementById('mpName')?.textContent;
    const company = document.getElementById('chk-company')?.value.trim();
    const notes   = document.getElementById('chk-notes')?.value.trim();
    if (!name || !email || !phone || !amount) {
      if (msgEl) { msgEl.textContent='Please fill in all required fields including the agreed amount.'; msgEl.style.color='#DC2626'; msgEl.style.display='block'; }
      return;
    }
    document.getElementById('mpPrice').textContent = 'KES ' + parseFloat(amount).toLocaleString();
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    submitBtn.disabled = true;
    const fd = new FormData();
    fd.append('action',  'redtop_checkout');
    fd.append('nonce',   (window.redtopData||{}).nonce||'');
    fd.append('name',    name);
    fd.append('email',   email);
    fd.append('phone',   phone);
    fd.append('amount',  amount);
    fd.append('product', product);
    fd.append('company', company);
    fd.append('notes',   notes);
    const ajaxUrl = (window.redtopData||{}).ajaxUrl||'/wp-admin/admin-ajax.php';
    fetch(ajaxUrl, {method:'POST', body:fd})
      .then(r => r.json())
      .then(res => {
        if (res.success) {
          // If PesaPal returns a redirect_url, go there instead:
          if (res.data && res.data.redirect_url) {
            window.location.href = res.data.redirect_url;
            return;
          }
          document.getElementById('checkoutFormWrap').style.display = 'none';
          document.getElementById('checkoutSuccess').style.display = 'block';
          if (res.data.reference) {
            const refEl = document.getElementById('checkoutRef');
            if (refEl) refEl.textContent = 'Reference: ' + res.data.reference;
          }
        } else {
          submitBtn.innerHTML = '<i class="fas fa-lock"></i> Proceed to Secure Payment';
          submitBtn.disabled = false;
          if (msgEl) { msgEl.textContent=(res.data||{}).message||'Error. Please try again.'; msgEl.style.color='#DC2626'; msgEl.style.display='block'; }
        }
      })
      .catch(() => { submitBtn.innerHTML='<i class="fas fa-lock"></i> Proceed to Secure Payment'; submitBtn.disabled=false; });
  });
})();
