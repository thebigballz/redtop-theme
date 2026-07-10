<section id="services" class="services">
  <div class="container">
    <div class="section-header fade-in">
      <div class="tag"><i class="fas fa-cubes" aria-hidden="true"></i> Our Services</div>
      <h2 class="section-title">Comprehensive <span>ICT &amp; Business</span> Solutions</h2>
      <p class="section-sub">End-to-end technology and operational services engineered for performance, security, and global scalability.</p>
    </div>
    <?php
    // Try to load from CPT first, fall back to static
    $services_query = new WP_Query(['post_type'=>'redtop_service','posts_per_page'=>9,'orderby'=>'menu_order','order'=>'ASC']);
    if ( $services_query->have_posts() ) :
        echo '<div class="services-grid">';
        $i = 1;
        while ( $services_query->have_posts() ) : $services_query->the_post();
            $icon = get_post_meta(get_the_ID(),'_redtop_icon',true) ?: 'fas fa-cog';
            echo '<div class="service-card fade-in stagger-' . min($i,6) . '">';
            echo '<div class="service-icon"><i class="' . esc_attr($icon) . '" aria-hidden="true"></i></div>';
            echo '<h3>' . get_the_title() . '</h3>';
            echo '<p>' . get_the_excerpt() . '</p>';
            echo '</div>';
            $i++;
        endwhile;
        echo '</div>';
        wp_reset_postdata();
    else :
    ?>
    <div class="services-grid">
      <div class="service-card fade-in stagger-1"><div class="service-icon"><i class="fas fa-cloud"></i></div><h3>Cloud Solutions</h3><p>Secure cloud migration, management, and optimization on AWS, Google Cloud &amp; Azure with enterprise-grade security protocols.</p></div>
      <div class="service-card fade-in stagger-2"><div class="service-icon"><i class="fas fa-shield-alt"></i></div><h3>Cybersecurity &amp; Forensics</h3><p>Comprehensive security including CCTV, access control, cyber defence, data backup, and digital forensics services.</p></div>
      <div class="service-card fade-in stagger-3"><div class="service-icon"><i class="fas fa-code"></i></div><h3>Web &amp; Software Development</h3><p>Custom applications, e-commerce platforms, responsive websites, and enterprise system integration using cutting-edge technologies.</p></div>
      <div class="service-card fade-in stagger-4"><div class="service-icon"><i class="fas fa-headset"></i></div><h3>Strategic Operations Support</h3><p>24/7 multilingual support, back-office services, data processing, and technical helpdesk solutions that power global businesses.</p></div>
      <div class="service-card fade-in stagger-5"><div class="service-icon"><i class="fas fa-bullhorn"></i></div><h3>Digital Marketing</h3><p>SEO, PPC, social media management, content marketing, and analytics-driven campaigns delivering measurable ROI.</p></div>
      <div class="service-card fade-in stagger-6"><div class="service-icon"><i class="fas fa-network-wired"></i></div><h3>Networking &amp; Telecom</h3><p>Cisco configurations, LAN/WAN design, VoIP implementation, and enterprise connectivity for seamless operations.</p></div>
      <div class="service-card fade-in stagger-1"><div class="service-icon"><i class="fas fa-tools"></i></div><h3>IT Support &amp; Maintenance</h3><p>Hardware &amp; software installation, network management, troubleshooting, and proactive system optimization.</p></div>
      <div class="service-card fade-in stagger-2"><div class="service-icon"><i class="fas fa-database"></i></div><h3>Data Management</h3><p>Data recovery, backup, storage solutions, and database administration ensuring integrity and security at scale.</p></div>
      <div class="service-card fade-in stagger-3"><div class="service-icon"><i class="fas fa-chalkboard-teacher"></i></div><h3>ICT Training &amp; Consulting</h3><p>Hands-on capacity building, technology audits, digital transformation roadmaps, and strategic ICT advisory.</p></div>
    </div>
    <?php endif; ?>
  </div>
</section>
