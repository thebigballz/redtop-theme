<?php
$badge   = redtop_get_mod('redtop_hero_badge',   'Global ICT & Business Solutions');
$heading = redtop_get_mod('redtop_hero_heading',  'Transforming Businesses with Intelligence & Technology');
$subtext = redtop_get_mod('redtop_hero_subtext',  'From cloud infrastructure and cybersecurity to strategic operational services and digital transformation — we engineer outcomes that accelerate growth across every market, every timezone, everywhere.');
$btn1    = redtop_get_mod('redtop_hero_btn1',     'Explore Services');
$btn2    = redtop_get_mod('redtop_hero_btn2',     'Free Consultation');
$s1n     = redtop_get_mod('redtop_stat1_num',     '15+');
$s1l     = redtop_get_mod('redtop_stat1_label',   'Expert Professionals');
$s2n     = redtop_get_mod('redtop_stat2_num',     '50+');
$s2l     = redtop_get_mod('redtop_stat2_label',   'Global Clients');
$s3n     = redtop_get_mod('redtop_stat3_num',     '1M+');
$s3l     = redtop_get_mod('redtop_stat3_label',   'Social Reach');
?>
<section class="hero" aria-label="Hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>
  <div class="container">
    <div class="hero-container">
      <div class="hero-content">
        <div class="hero-badge"><div class="hero-badge-dot"></div><?php echo esc_html($badge); ?></div>
        <h1><?php echo esc_html($heading); ?></h1>
        <p><?php echo esc_html($subtext); ?></p>
        <div class="hero-buttons">
          <a href="#services" class="btn btn-primary"><i class="fas fa-rocket" aria-hidden="true"></i> <?php echo esc_html($btn1); ?></a>
          <a href="#contact"  class="btn btn-ghost"><i class="fas fa-calendar-check" aria-hidden="true"></i> <?php echo esc_html($btn2); ?></a>
        </div>
        <div class="hero-stats">
          <div class="stat-item"><h3><?php echo esc_html($s1n); ?></h3><p><?php echo esc_html($s1l); ?></p></div>
          <div class="stat-divider"></div>
          <div class="stat-item"><h3><?php echo esc_html($s2n); ?></h3><p><?php echo esc_html($s2l); ?></p></div>
          <div class="stat-divider"></div>
          <div class="stat-item"><h3><?php echo esc_html($s3n); ?></h3><p><?php echo esc_html($s3l); ?></p></div>
          <div class="stat-divider"></div>
          <div class="stat-item"><h3>24<span>/7</span></h3><p>Always On</p></div>
        </div>
      </div>
      <div class="hero-visual" aria-hidden="true">
        <div class="hero-card-main">
          <div class="hcm-header">
            <div class="hcm-icon"><i class="fas fa-chart-line"></i></div>
            <div class="hcm-status"><div class="hcm-status-dot"></div> Live Dashboard</div>
          </div>
          <div class="hcm-title">Performance Overview</div>
          <div class="hcm-sub">Global Operations</div>
          <div class="hcm-bars">
            <div class="hcm-bar"><div class="hcm-bar-label"><span>Cloud Uptime</span><span>99.9%</span></div><div class="hcm-bar-track"><div class="hcm-bar-fill" style="--w:99%"></div></div></div>
            <div class="hcm-bar"><div class="hcm-bar-label"><span>Client Satisfaction</span><span>98%</span></div><div class="hcm-bar-track"><div class="hcm-bar-fill" style="--w:98%"></div></div></div>
            <div class="hcm-bar"><div class="hcm-bar-label"><span>Cost Reduction</span><span>52%</span></div><div class="hcm-bar-track"><div class="hcm-bar-fill" style="--w:52%"></div></div></div>
          </div>
          <div class="hcm-chips"><span class="hcm-chip">AWS Certified</span><span class="hcm-chip">Cisco Partner</span><span class="hcm-chip">ISO-Ready</span></div>
        </div>
        <div class="hero-card-float hcf-1">
          <div class="hcf-icon"><i class="fas fa-check"></i></div>
          <div class="hcf-text"><div class="val">New Deal Closed</div><div class="lbl">Enterprise client onboarded</div></div>
        </div>
        <div class="hero-card-float hcf-2">
          <div class="hcf-icon"><i class="fas fa-globe"></i></div>
          <div class="hcf-text"><div class="val">+12 Countries</div><div class="lbl">Active this month</div></div>
        </div>
      </div>
    </div>
  </div>
</section>
