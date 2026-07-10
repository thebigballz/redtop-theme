<section class="testimonials">
  <div class="container">
    <div class="section-header fade-in">
      <div class="tag"><i class="fas fa-quote-left"></i> Testimonials</div>
      <h2 class="section-title">Trusted by <span>Industry Leaders</span></h2>
      <p class="section-sub">Businesses across the globe share their Redtop story.</p>
    </div>
    <?php
    $t_query = new WP_Query(['post_type'=>'redtop_testimonial','posts_per_page'=>3]);
    if($t_query->have_posts()):
        echo '<div class="testimonials-grid">';
        $i=1;
        while($t_query->have_posts()):$t_query->the_post();
            $author  = get_post_meta(get_the_ID(),'_redtop_author',true);
            $role    = get_post_meta(get_the_ID(),'_redtop_role',true);
            $company = get_post_meta(get_the_ID(),'_redtop_company',true);
            $rating  = intval(get_post_meta(get_the_ID(),'_redtop_rating',true) ?: 5);
            $initials= strtoupper(substr($author,0,1).(strpos($author,' ')?substr($author,strpos($author,' ')+1,1):''));
            echo '<div class="testimonial-card fade-in stagger-'.min($i,3).'">';
            echo '<div class="stars">'.str_repeat('<i class="fas fa-star"></i>',$rating).'</div>';
            echo '<p class="testimonial-text">'.get_the_content().'</p>';
            echo '<div class="testimonial-author"><div class="author-avatar">'.esc_html($initials).'</div>';
            echo '<div class="author-info"><h4>'.esc_html($author).'</h4><p>'.esc_html($role).', '.esc_html($company).'</p></div></div></div>';
            $i++;
        endwhile;
        echo '</div>';
        wp_reset_postdata();
    else: ?>
    <div class="testimonials-grid">
      <div class="testimonial-card fade-in stagger-1"><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="testimonial-text">Redtop transformed our customer support operations. Their team seamlessly integrated with our brand and delivered exceptional service from day one. Customer satisfaction scores increased by 40% within the first quarter.</p><div class="testimonial-author"><div class="author-avatar">PM</div><div class="author-info"><h4>Patrick Mwangi</h4><p>Operations Director, Prime Bank</p></div></div></div>
      <div class="testimonial-card fade-in stagger-2"><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="testimonial-text">The ICT and operational services from Redtop have been invaluable. Their 24/7 support handles high volumes with impressive quality, ensuring timely resolutions every time.</p><div class="testimonial-author"><div class="author-avatar">SK</div><div class="author-info"><h4>Sarah Kimani</h4><p>CEO, Sakina International School</p></div></div></div>
      <div class="testimonial-card fade-in stagger-3"><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="testimonial-text">Working with Redtop's international team has been exceptional. They understand global business standards while delivering cost-effective solutions that genuinely move the needle.</p><div class="testimonial-author"><div class="author-avatar">JT</div><div class="author-info"><h4>James Thompson</h4><p>Managing Director, Zuru Africa Ltd</p></div></div></div>
    </div>
    <?php endif; ?>
  </div>
</section>
