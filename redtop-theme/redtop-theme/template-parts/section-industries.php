<section id="industries" class="industries">
  <div class="container">
    <div class="section-header fade-in">
      <div class="tag"><i class="fas fa-th"></i> Industries We Serve</div>
      <h2 class="section-title">Specialised Solutions <span>Across Sectors</span></h2>
      <p class="section-sub">Deep expertise across diverse industries — from Nairobi to New York, Singapore to São Paulo.</p>
    </div>
    <?php
    $ind_query = new WP_Query(['post_type'=>'redtop_industry','posts_per_page'=>8,'orderby'=>'menu_order','order'=>'ASC']);
    if ( $ind_query->have_posts() ) :
        echo '<div class="industries-grid">';
        $i=1;
        while($ind_query->have_posts()):$ind_query->the_post();
            $icon = get_post_meta(get_the_ID(),'_redtop_icon',true) ?: 'fas fa-briefcase';
            $desc = get_post_meta(get_the_ID(),'_redtop_short_desc',true);
            echo '<div class="industry-card fade-in stagger-'.min($i,4).'">';
            echo '<i class="'.esc_attr($icon).'" aria-hidden="true"></i>';
            echo '<h4>'.get_the_title().'</h4>';
            echo '<p>'.esc_html($desc).'</p>';
            echo '</div>';
            $i++;
        endwhile;
        echo '</div>';
        wp_reset_postdata();
    else: ?>
    <div class="industries-grid">
      <div class="industry-card fade-in stagger-1"><i class="fas fa-hospital"></i><h4>Healthcare</h4><p>Patient support &amp; medical billing</p></div>
      <div class="industry-card fade-in stagger-2"><i class="fas fa-university"></i><h4>Banking &amp; Finance</h4><p>Customer service &amp; compliance</p></div>
      <div class="industry-card fade-in stagger-3"><i class="fas fa-shopping-cart"></i><h4>E-commerce</h4><p>Order management &amp; support</p></div>
      <div class="industry-card fade-in stagger-4"><i class="fas fa-hotel"></i><h4>Hospitality</h4><p>Reservations &amp; guest services</p></div>
      <div class="industry-card fade-in stagger-1"><i class="fas fa-graduation-cap"></i><h4>Education</h4><p>Student support &amp; administration</p></div>
      <div class="industry-card fade-in stagger-2"><i class="fas fa-truck"></i><h4>Logistics</h4><p>Tracking &amp; customer coordination</p></div>
      <div class="industry-card fade-in stagger-3"><i class="fas fa-bolt"></i><h4>Energy</h4><p>Customer service &amp; data management</p></div>
      <div class="industry-card fade-in stagger-4"><i class="fas fa-briefcase"></i><h4>Professional Services</h4><p>Back office &amp; admin support</p></div>
    </div>
    <?php endif; ?>
  </div>
</section>
