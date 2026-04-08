<?php get_header(); ?>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg">
    <?php
    $hero_img_id = mester_get_option('mester_hero_bg');
    if ($hero_img_id) {
        echo wp_get_attachment_image($hero_img_id, 'hero-bg', false, ['alt' => 'Modern architecture with glass and aluminium']);
    } else { ?>
      <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=1920&q=80" alt="Modern architecture with glass and aluminium">
    <?php } ?>
  </div>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
      <?php echo esc_html(mester_get_option('mester_hero_eyebrow', "Ontario's Premium Fabricators")); ?>
    </div>
    <h1><?php echo esc_html(mester_get_option('mester_hero_title1', 'Aluminium, ACP')); ?>
      <em><?php echo esc_html(mester_get_option('mester_hero_title2', '& Glass Solutions.')); ?></em>
    </h1>
    <p><?php echo esc_html(mester_get_option('mester_hero_desc', 'Commercial and residential fabricators and suppliers delivering precision-built structures that elevate every space.')); ?></p>
    <div class="hero-actions">
      <?php
      $portfolio_page = get_page_by_path('portfolio');
      $portfolio_url  = $portfolio_page ? get_permalink($portfolio_page->ID) : home_url('/portfolio/');
      $contact_page   = get_page_by_path('contact');
      $contact_url    = $contact_page ? get_permalink($contact_page->ID) : home_url('/contact/');
      ?>
      <a href="<?php echo esc_url($contact_url); ?>" class="btn btn-gold">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h7"/></svg>
        <?php echo esc_html(mester_get_option('mester_hero_btn1', 'Get a Quote')); ?>
      </a>
      <a href="<?php echo esc_url($portfolio_url); ?>" class="btn btn-outline">
        <?php echo esc_html(mester_get_option('mester_hero_btn2', 'View Our Products')); ?>
      </a>
    </div>
  </div>
  <div class="hero-stats">
    <div class="stat">
      <div class="stat-number"><?php echo esc_html(mester_get_option('mester_stat1_num', '500+')); ?></div>
      <div class="stat-label"><?php echo esc_html(mester_get_option('mester_stat1_label', 'Projects Completed')); ?></div>
    </div>
    <div class="stat">
      <div class="stat-number"><?php echo esc_html(mester_get_option('mester_stat2_num', '15+')); ?></div>
      <div class="stat-label"><?php echo esc_html(mester_get_option('mester_stat2_label', 'Years Experience')); ?></div>
    </div>
    <div class="stat">
      <div class="stat-number"><?php echo esc_html(mester_get_option('mester_stat3_num', '100%')); ?></div>
      <div class="stat-label"><?php echo esc_html(mester_get_option('mester_stat3_label', 'Code Compliant')); ?></div>
    </div>
  </div>
</section>

<!-- SERVICES RIBBON -->
<div class="services-ribbon">
  <p>Our Services</p>
  <div class="services-grid">
    <?php
    $services = [
      ['railings', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=400&q=75', 'Glass railings', 'Railings', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="4" y1="6" x2="4" y2="18"/><line x1="8" y1="6" x2="8" y2="18"/><line x1="12" y1="6" x2="12" y2="18"/><line x1="16" y1="6" x2="16" y2="18"/><line x1="20" y1="6" x2="20" y2="18"/><line x1="2" y1="6" x2="22" y2="6"/><line x1="2" y1="18" x2="22" y2="18"/></svg>'],
      ['fencing', 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=600&q=80', 'Fencing', 'Fences', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="7" width="3" height="14"/><rect x="9.5" y="7" width="3" height="14"/><rect x="17" y="7" width="3" height="14"/><line x1="2" y1="10" x2="20" y2="10"/></svg>'],
      ['glass', 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&q=75', 'Glass enclosures', 'Glass Enclosures', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M3 9h18M9 21V9"/></svg>'],
      ['services', 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400&q=75', 'Sunrooms', 'Sunrooms', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 20h18M5 20V10l7-7 7 7v10"/><path d="M9 20v-5h6v5"/></svg>'],
      ['services', 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=400&q=75', 'Awnings', 'Awnings & Covers', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8l10-5 10 5v2H2V8z"/><path d="M4 10v10M20 10v10M4 20h16"/></svg>'],
      ['services', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=400&q=75', 'Window Wells', 'Window Wells', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M3 9h18M9 3v18M15 3v18"/></svg>'],
      ['services', 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=400&q=75', 'ACP Cladding', 'ACP Cladding', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="18" rx="1"/><line x1="2" y1="9" x2="22" y2="9"/><line x1="2" y1="15" x2="22" y2="15"/><line x1="8" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="16" y2="21"/></svg>'],
      ['services', 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=600&q=80', 'Doors and windows', 'Doors &amp; Windows', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="2" width="18" height="20"/><line x1="12" y1="2" x2="12" y2="22"/><line x1="3" y1="12" x2="21" y2="12"/><circle cx="16" cy="12" r="1" fill="currentColor"/></svg>'],
      ['services', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=400&q=75', 'Custom elevations', 'Custom Elevations', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 2 7 2 17 12 22 22 17 22 7"/><line x1="12" y1="2" x2="12" y2="22"/><line x1="2" y1="7" x2="22" y2="7"/></svg>'],
    ];
    foreach ($services as $svc) :
        $svc_page = get_page_by_path($svc[0]);
        $svc_url  = $svc_page ? get_permalink($svc_page->ID) : home_url('/' . $svc[0] . '/');
    ?>
    <a href="<?php echo esc_url($svc_url); ?>" class="service-icon-card">
      <img class="svc-img" src="<?php echo esc_url($svc[1]); ?>" alt="<?php echo esc_attr($svc[2]); ?>">
      <span class="svc-icon"><?php echo $svc[4]; ?></span>
      <div class="svc-name"><?php echo $svc[3]; ?></div>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<!-- WHY CHOOSE -->
<section style="background: var(--silver);">
  <div class="max-w">
    <div class="why-section">
      <div class="why-image reveal">
        <div class="why-image-main">
          <?php
          $why_img_id = mester_get_option('mester_why_image');
          if ($why_img_id) {
              echo wp_get_attachment_image($why_img_id, 'large', false, ['alt' => 'Premium aluminium fabrication workshop']);
          } else { ?>
            <img src="https://images.unsplash.com/photo-1600607687644-c7171b42498f?w=800&q=80" alt="Premium aluminium fabrication workshop">
          <?php } ?>
        </div>
        <div class="why-badge">
          <span><?php echo esc_html(mester_get_option('mester_why_badge_num', '30+')); ?></span>
          <span><?php echo esc_html(mester_get_option('mester_why_badge_label', 'Year Lifespan')); ?></span>
        </div>
      </div>
      <div class="reveal reveal-delay-2">
        <span class="section-label">Why Choose The Mester?</span>
        <h2 class="section-title"><?php echo esc_html(mester_get_option('mester_why_title1', 'Built to Last.')); ?><em><?php echo esc_html(mester_get_option('mester_why_title2', ' Built to Impress.')); ?></em></h2>
        <div class="gold-line"></div>
        <p class="section-sub"><?php echo esc_html(mester_get_option('mester_why_desc', "Every structure we fabricate is engineered for the Canadian climate and designed to exceed your expectations — without ever needing a coat of paint.")); ?></p>
        <div class="why-features">
          <div class="why-feature">
            <div class="why-feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/></svg></div>
            <div><h4>Precision Fabrication</h4><p>Every component built to exact specifications in our facility, ensuring a perfect fit every time.</p></div>
          </div>
          <div class="why-feature">
            <div class="why-feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
            <div><h4>Safety Certified</h4><p>Fully compliant with Ontario Building Codes and engineered for structural integrity.</p></div>
          </div>
          <div class="why-feature">
            <div class="why-feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
            <div><h4>End-to-End Service</h4><p>From supply to expert installation — one team, one vision, one flawless result.</p></div>
          </div>
        </div>
        <div style="margin-top:36px;">
          <?php
          $about_page = get_page_by_path('about');
          $about_url  = $about_page ? get_permalink($about_page->ID) : home_url('/about/');
          ?>
          <a href="<?php echo esc_url($about_url); ?>" class="btn btn-outline">Learn More About Us</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PORTFOLIO PREVIEW -->
<section style="background: var(--silver-dark);">
  <div class="max-w">
    <div class="reveal" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;">
      <div>
        <span class="section-label">Featured Work</span>
        <h2 class="section-title">Our <em>Portfolio</em></h2>
      </div>
      <?php $portfolio_page = get_page_by_path('portfolio'); $portfolio_url = $portfolio_page ? get_permalink($portfolio_page->ID) : home_url('/portfolio/'); ?>
      <a href="<?php echo esc_url($portfolio_url); ?>" class="btn btn-outline">View All Projects</a>
    </div>
    <div class="portfolio-grid reveal reveal-delay-1">
      <?php
      $portfolio_query = new WP_Query([
        'post_type'      => 'portfolio',
        'posts_per_page' => 4,
        'orderby'        => 'date',
        'order'          => 'DESC',
      ]);
      $fallback_portfolio = [
        ['https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&q=80', 'Railings & Fence', 'Glass Railing System'],
        ['https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&q=80', 'ACP Cladding', 'Custom ACP Facade'],
        ['https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=600&q=80', 'Sunrooms', 'Enclosed Glass Sunroom'],
        ['https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&q=80', 'Custom Elevations', 'Commercial Entrance'],
      ];
      if ($portfolio_query->have_posts()) :
        while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
          $category = get_post_meta(get_the_ID(), '_project_category', true) ?: 'Commercial';
      ?>
      <a href="<?php echo esc_url(get_permalink()); ?>" class="portfolio-item">
        <div class="portfolio-thumb">
          <?php if (has_post_thumbnail()): the_post_thumbnail('portfolio-thumb', ['alt' => get_the_title()]); else: ?>
          <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&q=80" alt="<?php the_title_attribute(); ?>">
          <?php endif; ?>
        </div>
        <div class="portfolio-overlay">
          <div class="portfolio-info">
            <span><?php echo esc_html($category); ?></span>
            <h4><?php the_title(); ?></h4>
          </div>
        </div>
      </a>
      <?php endwhile; wp_reset_postdata();
      else:
        foreach ($fallback_portfolio as $item) { ?>
        <a href="<?php echo esc_url($portfolio_url); ?>" class="portfolio-item">
          <div class="portfolio-thumb"><img src="<?php echo esc_url($item[0]); ?>" alt="<?php echo esc_attr($item[2]); ?>"></div>
          <div class="portfolio-overlay"><div class="portfolio-info"><span><?php echo esc_html($item[1]); ?></span><h4><?php echo esc_html($item[2]); ?></h4></div></div>
        </a>
      <?php } endif; ?>
    </div>
  </div>
</section>

<!-- VISIT OUR OFFICE -->
<section class="office-section">
  <!-- Stats Bar -->
  <div class="office-stats-bar">
    <div class="max-w">
      <div class="office-stats-row">
        <div class="office-stat-item">
          <span class="office-stat-num">500+</span>
          <span class="office-stat-lbl">Projects Completed</span>
        </div>
        <div class="office-stat-divider"></div>
        <div class="office-stat-item">
          <span class="office-stat-num">10+</span>
          <span class="office-stat-lbl">Years in Business</span>
        </div>
        <div class="office-stat-divider"></div>
        <div class="office-stat-item">
          <span class="office-stat-num">100%</span>
          <span class="office-stat-lbl">In-House Fabrication</span>
        </div>
        <div class="office-stat-divider"></div>
        <div class="office-stat-item">
          <span class="office-stat-num">24hr</span>
          <span class="office-stat-lbl">Quote Response Time</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="office-main">
    <div class="max-w">
      <div class="office-grid">

        <!-- Left: Info -->
        <div class="office-info reveal">
          <span class="section-label">Our Location</span>
          <h2 class="section-title">Visit Our <em>Office &amp; Showroom</em></h2>
          <div class="gold-line"></div>
          <p class="office-desc">Experience our work firsthand. Our showroom features live samples of railing systems, glass enclosures, ACP cladding, fence panels and more — so you can see, touch and decide with confidence.</p>

          <!-- Contact Cards -->
          <div class="office-contact-cards">
            <a href="https://maps.google.com/?q=<?php echo urlencode(mester_get_option('mester_address','Ontario, Canada')); ?>" target="_blank" rel="noopener" class="occ-card">
              <div class="occ-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
              </div>
              <div class="occ-body">
                <span class="occ-label">Address</span>
                <span class="occ-value"><?php echo esc_html(mester_get_option('mester_address', 'Ontario, Canada')); ?></span>
              </div>
              <svg class="occ-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
            </a>

            <a href="tel:<?php echo esc_attr(mester_get_option('mester_phone','+14379557770')); ?>" class="occ-card">
              <div class="occ-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8 19.79 19.79 0 01.15 1.18 2 2 0 012.12 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg>
              </div>
              <div class="occ-body">
                <span class="occ-label">Phone</span>
                <span class="occ-value"><?php echo esc_html(mester_get_option('mester_phone', '+1 (437) 955-7770')); ?></span>
              </div>
              <svg class="occ-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
            </a>

            <a href="mailto:<?php echo esc_attr(mester_get_option('mester_email','info@themester.ca')); ?>" class="occ-card">
              <div class="occ-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </div>
              <div class="occ-body">
                <span class="occ-label">Email</span>
                <span class="occ-value"><?php echo esc_html(mester_get_option('mester_email', 'info@themester.ca')); ?></span>
              </div>
              <svg class="occ-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
            </a>
          </div>

          <?php $contact_page = get_page_by_path('contact'); $contact_url = $contact_page ? get_permalink($contact_page->ID) : home_url('/contact/'); ?>
          <div style="margin-top:40px;display:flex;gap:14px;flex-wrap:wrap;">
            <a href="<?php echo esc_url($contact_url); ?>" class="btn btn-gold">Get a Free Quote</a>
            <a href="<?php echo esc_url($contact_url); ?>" class="btn btn-outline">Contact Us</a>
          </div>
        </div>

        <!-- Right: Map + Hours -->
        <div class="office-right reveal reveal-delay-2">
          <!-- Map Embed -->
          <div class="office-map-wrap">
            <iframe
              class="office-map-iframe"
              loading="lazy"
              allowfullscreen
              referrerpolicy="no-referrer-when-downgrade"
              src="https://www.google.com/maps/embed/v1/place?key=AIzaSyD-9tSrke72PouQMnMX-a7eZSW0jkFMBWY&q=<?php echo urlencode(mester_get_option('mester_address','Ontario,Canada')); ?>"
            ></iframe>
            <div class="office-map-pin-badge">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
              We're Here
            </div>
          </div>

          <!-- Hours Card -->
          <div class="office-hours-card">
            <div class="ohc-header">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              <span>Showroom Hours</span>
              <span class="ohc-open-badge">Open Now</span>
            </div>
            <div class="ohc-rows">
              <div class="ohc-row">
                <span class="ohc-day">Mon – Fri</span>
                <div class="ohc-bar"><div class="ohc-bar-fill" style="width:100%"></div></div>
                <span class="ohc-time">8:00 AM – 5:00 PM</span>
              </div>
              <div class="ohc-row">
                <span class="ohc-day">Saturday</span>
                <div class="ohc-bar"><div class="ohc-bar-fill" style="width:62%"></div></div>
                <span class="ohc-time">9:00 AM – 2:00 PM</span>
              </div>
              <div class="ohc-row ohc-closed">
                <span class="ohc-day">Sunday</span>
                <div class="ohc-bar"><div class="ohc-bar-fill" style="width:0%"></div></div>
                <span class="ohc-time">Closed</span>
              </div>
            </div>
          </div>
        </div>

      </div><!-- /office-grid -->
    </div><!-- /max-w -->
  </div><!-- /office-main -->
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section">
  <div class="max-w">
    <div class="reveal text-center">
      <span class="section-label">Client Reviews</span>
      <h2 class="section-title">What Our <em>Clients Say</em></h2>
      <div class="gold-line" style="margin:24px auto;"></div>
    </div>
    <div class="testimonial-grid">
      <?php
      $testi_query = new WP_Query(['post_type' => 'testimonial', 'posts_per_page' => 3]);
      $fallback_testi = [
        ['Michael Chen', 'Homeowner, Toronto', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=75', 'The Mester team installed glass railings on our balcony and the result is stunning. Professional from start to finish — highly recommended!'],
        ['Sarah Williams', 'Property Manager, Mississauga', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=75', 'We contracted The Mester for our office building\'s curtain wall system. Outstanding quality and they delivered on time. Will use again for future projects.'],
        ['David Park', 'Homeowner, Oakville', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&q=75', 'The wood-grain aluminium fence they installed looks incredible — our neighbors think it\'s real cedar! Zero maintenance and it still looks brand new.'],
      ];
      if ($testi_query->have_posts()) :
        $delay = 0;
        while ($testi_query->have_posts()) : $testi_query->the_post();
          $author_name = get_post_meta(get_the_ID(), '_author_name', true) ?: get_the_title();
          $author_role = get_post_meta(get_the_ID(), '_author_role', true) ?: '';
          $author_img  = get_post_meta(get_the_ID(), '_author_image_url', true) ?: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=75';
          $delay_class = $delay > 0 ? ' reveal-delay-' . $delay : '';
      ?>
      <div class="testimonial-card reveal<?php echo $delay_class; ?>">
        <?php echo mester_star_rating(); ?>
        <p class="testimonial-text">"<?php the_content(); ?>"</p>
        <div class="testimonial-author">
          <img class="testimonial-avatar" src="<?php echo esc_url($author_img); ?>" alt="<?php echo esc_attr($author_name); ?>">
          <div>
            <div class="testimonial-name"><?php echo esc_html($author_name); ?></div>
            <div class="testimonial-role"><?php echo esc_html($author_role); ?></div>
          </div>
        </div>
      </div>
      <?php $delay++; endwhile; wp_reset_postdata();
      else:
        $delay = 0;
        foreach ($fallback_testi as $t) :
          $delay_class = $delay > 0 ? ' reveal-delay-' . $delay : '';
      ?>
      <div class="testimonial-card reveal<?php echo $delay_class; ?>">
        <?php echo mester_star_rating(); ?>
        <p class="testimonial-text">"<?php echo esc_html($t[3]); ?>"</p>
        <div class="testimonial-author">
          <img class="testimonial-avatar" src="<?php echo esc_url($t[2]); ?>" alt="<?php echo esc_attr($t[0]); ?>">
          <div>
            <div class="testimonial-name"><?php echo esc_html($t[0]); ?></div>
            <div class="testimonial-role"><?php echo esc_html($t[1]); ?></div>
          </div>
        </div>
      </div>
      <?php $delay++; endforeach; endif; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="cta-bg">
    <img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1920&q=80" alt="Modern building">
  </div>
  <div class="cta-content">
    <div>
      <h2><?php echo esc_html(mester_get_option('mester_cta_title', 'Ready to start your project?')); ?></h2>
      <p><?php echo esc_html(mester_get_option('mester_cta_sub', 'Request a free measurement and consultation today.')); ?></p>
    </div>
    <?php $contact_page = get_page_by_path('contact'); $contact_url = $contact_page ? get_permalink($contact_page->ID) : home_url('/contact/'); ?>
    <a href="<?php echo esc_url($contact_url); ?>" class="btn btn-gold"><?php echo esc_html(mester_get_option('mester_cta_btn', 'Request a Free Quote')); ?></a>
  </div>
</section>

<?php get_footer(); ?>
