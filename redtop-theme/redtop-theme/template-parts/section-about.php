<?php
$heading = redtop_get_mod('redtop_about_heading','Where Technology Meets Vision');
$text1   = redtop_get_mod('redtop_about_text1',  'Redtop Consultancy Ltd is a premier ICT and Business Solutions enterprise founded by passionate technology professionals. We bridge the gap between cutting-edge innovation and exceptional business outcomes — wherever you are in the world.');
$vision  = redtop_get_mod('redtop_about_vision',  'Be the solutions provider of choice globally.');
$mission = redtop_get_mod('redtop_about_mission', 'Champion customer-centric ICT & Business Development solutions.');
?>
<section id="about" class="about">
  <div class="container">
    <div class="about-grid">
      <div class="about-text fade-right">
        <div class="tag"><i class="fas fa-bolt" aria-hidden="true"></i> About Redtop</div>
        <h2 class="section-title"><?php echo esc_html($heading); ?></h2>
        <p><?php echo esc_html($text1); ?></p>
        <p>Our team of 15+ certified experts delivers comprehensive solutions including cloud services, cybersecurity, software development, digital marketing, and strategic operational services to SMEs, enterprises, and government institutions across <strong>Africa, Asia, the Americas, the Middle East, and Europe</strong>.</p>
        <p><strong>Vision:</strong> <?php echo esc_html($vision); ?><br>
           <strong>Mission:</strong> <?php echo esc_html($mission); ?></p>
        <div class="about-highlight">
          <i class="fas fa-award" aria-hidden="true"></i>
          <h4>Certified Excellence, Global Standards</h4>
          <p>Microsoft, Cisco, AWS &amp; Google Cloud Partner delivering enterprise-grade solutions with local expertise and international reach.</p>
        </div>
      </div>
      <div class="about-visual-wrap fade-left">
        <div class="about-card">
          <div class="about-card-grid">
            <div class="ac-stat"><h3>98%</h3><p>Client Satisfaction</p></div>
            <div class="ac-stat"><h3>52%</h3><p>Cost Reduction Avg.</p></div>
            <div class="ac-stat"><h3>35%</h3><p>Efficiency Gained</p></div>
            <div class="ac-stat"><h3>&lt;2.5%</h3><p>Staff Attrition</p></div>
          </div>
          <div class="ac-bottom"><p>Delivering measurable outcomes across 12+ countries with a team that blends deep local knowledge with global delivery standards.</p></div>
        </div>
        <div class="about-floating-badge">🌍 Innovation For Growth</div>
      </div>
    </div>
  </div>
</section>
