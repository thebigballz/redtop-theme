<?php
$address = redtop_get_mod('redtop_address','P.O Box 4568-20100, Nakuru, Kenya');
$phone   = redtop_get_mod('redtop_phone',  '+254 723 732 396');
$email   = redtop_get_mod('redtop_email',  'info@redtopconsultancy.co.ke');
?>
<section id="contact" class="contact">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info fade-right">
        <div class="tag"><i class="fas fa-paper-plane"></i> Get In Touch</div>
        <h2 class="section-title">Let's Build Something <span>Great Together</span></h2>
        <p>Whether you need enterprise ICT infrastructure, strategic operational services, or just a conversation — our consultants are ready to help.</p>
        <div class="contact-details">
          <div class="contact-item">
            <div class="ci-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div><strong>Address</strong><span><?php echo nl2br(esc_html($address)); ?></span></div>
          </div>
          <div class="contact-item">
            <div class="ci-icon"><i class="fas fa-phone"></i></div>
            <div><strong>Phone</strong><a href="tel:<?php echo esc_attr(str_replace(' ','',$phone)); ?>"><?php echo esc_html($phone); ?></a></div>
          </div>
          <div class="contact-item">
            <div class="ci-icon"><i class="fas fa-envelope"></i></div>
            <div><strong>Email</strong><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></div>
          </div>
          <div class="contact-item">
            <div class="ci-icon"><i class="fas fa-clock"></i></div>
            <div><strong>Availability</strong><span>24/7 Global Support</span></div>
          </div>
        </div>
        <div class="guarantee-badge">
          <i class="fas fa-shield-alt"></i>
          <div><strong>No Setup Fees · No Long-term Contracts</strong><span>Start small, scale fast with complete flexibility</span></div>
        </div>
      </div>
      <div class="contact-form fade-left">
        <div class="form-header">
          <h3>Request a Free Quote</h3>
          <p>Fill out the form and we'll respond within 24 hours.</p>
        </div>
        <form id="quoteForm" novalidate>
          <?php wp_nonce_field('redtop_nonce','redtop_contact_nonce'); ?>
          <div class="form-row">
            <div class="form-group"><label for="cf-fname">First Name *</label><input type="text" id="cf-fname" name="fname" required placeholder="Jane"></div>
            <div class="form-group"><label for="cf-lname">Last Name *</label><input type="text" id="cf-lname" name="lname" required placeholder="Doe"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label for="cf-email">Email *</label><input type="email" id="cf-email" name="email" required placeholder="jane@company.com"></div>
            <div class="form-group"><label for="cf-phone">Phone *</label><input type="tel" id="cf-phone" name="phone" required placeholder="+254 7XX XXX XXX"></div>
          </div>
          <div class="form-group"><label for="cf-company">Company</label><input type="text" id="cf-company" name="company" placeholder="Your Company Ltd"></div>
          <div class="form-group">
            <label for="cf-service">Service Interest *</label>
            <select id="cf-service" name="service" required>
              <option value="">Select a service...</option>
              <option>Cloud Solutions</option>
              <option>Cybersecurity</option>
              <option>Web / Software Development</option>
              <option>Networking &amp; Telecom</option>
              <option>Strategic Operations Support</option>
              <option>Digital Marketing</option>
              <option>IT Support &amp; Maintenance</option>
              <option>ICT Training &amp; Consulting</option>
              <option>Other</option>
            </select>
          </div>
          <div class="form-group"><label for="cf-message">Project Requirements</label><textarea id="cf-message" name="message" placeholder="Tell us about your project, requirements, timeline..."></textarea></div>
          <div class="form-submit"><button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Message</button></div>
          <p id="formMsg" style="font-size:0.85rem;margin-top:12px;text-align:center;display:none;"></p>
          <p style="font-size:0.8rem;color:#9A9ABB;margin-top:10px;text-align:center;"><i class="fas fa-lock"></i> Your information is secure and will never be shared.</p>
        </form>
      </div>
    </div>
  </div>
</section>
