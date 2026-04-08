<?php get_header(); ?>

<div class="page-header-img">
  <div class="ph-bg">
    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1920&q=80" alt="Modern glass building">
  </div>
  <div class="ph-overlay"></div>
  <div class="page-header-content">
    <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> Services</div>
    <span class="eyebrow" style="color:var(--gold-light);">What We Do</span>
    <h1>Complete <em>Fabrication &amp; Supply</em> Services</h1>
    <p>From raw material to finished product — aluminium, ACP and glass solutions fabricated and installed to your exact specifications.</p>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-gold">Request a Free Measurement</a>
  </div>
</div>

<!-- SERVICES GRID -->
<section>
  <div class="max-w">
    <div class="reveal">
      <span class="section-label">Our Expertise</span>
      <h2 class="section-title">Everything We <em>Fabricate & Supply</em></h2>
      <div class="gold-line"></div>
    </div>
    <div class="services-full-grid">
      <?php
      $services_list = [
        ['railings', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&q=80', 'Railings', 'Railings, Fences &amp; Columns', 'Aluminium and glass railing systems, privacy fences, pool fences and structural columns — rust-free and built to last.', 'Explore Railings', '01', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="4" y1="6" x2="4" y2="18"/><line x1="8" y1="6" x2="8" y2="18"/><line x1="12" y1="6" x2="12" y2="18"/><line x1="16" y1="6" x2="16" y2="18"/><line x1="20" y1="6" x2="20" y2="18"/><line x1="2" y1="6" x2="22" y2="6"/><line x1="2" y1="18" x2="22" y2="18"/></svg>'],
        ['glass', 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=600&q=80', 'Glass', 'Glass Enclosures', 'Framed and frameless glass systems for railings, showers, offices and architectural features. Tempered safety glass for strength and clarity.', 'Explore Glass', '02', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M3 9h18M9 21V9"/></svg>'],
        ['services', 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&q=80', 'Sunrooms', 'Sunrooms', 'Fully enclosed glass and aluminium sunrooms that bring the outdoors in — year-round comfort with modern design.', 'View All Services', '03', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 20h18M5 20V10l7-7 7 7v10"/><path d="M9 20v-5h6v5"/></svg>'],
        ['services', 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=600&q=80', 'Awnings', 'Awnings &amp; Covers', 'Retractable and fixed awnings plus porch covers in a range of colours, sizes and configurations for residential and commercial properties.', 'View All Services', '04', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8l10-5 10 5v2H2V8z"/><path d="M4 10v10M20 10v10M4 20h16"/></svg>'],
        ['services', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&q=80', 'Doors and windows', 'Doors &amp; Windows', 'Premium aluminium door and window systems — durable, low-maintenance and designed for both residential and commercial applications.', 'View All Services', '05', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="2" width="18" height="20"/><line x1="12" y1="2" x2="12" y2="22"/><line x1="3" y1="12" x2="21" y2="12"/><circle cx="16" cy="12" r="1" fill="currentColor"/></svg>'],
        ['services', 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=600&q=80', 'ACP cladding', 'ACP Cladding', 'Aluminium Composite Panel cladding systems for facades and custom elevations — modern appearance, weather resistant and low maintenance.', 'View All Services', '06', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="18" rx="1"/><line x1="2" y1="9" x2="22" y2="9"/><line x1="2" y1="15" x2="22" y2="15"/><line x1="8" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="16" y2="21"/></svg>'],
        ['services', 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&q=80', 'Window wells', 'Window Wells', 'Custom aluminium window well systems that protect basement windows, improve drainage and add natural light to lower levels.', 'View All Services', '07', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M3 9h18M9 3v18M15 3v18"/></svg>'],
        ['services', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&q=80', 'Custom elevations', 'Custom Elevations', 'Full-building aluminium and glass facade systems for commercial and high-rise construction — engineered for precision and performance.', 'View All Services', '08', '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 2 7 2 17 12 22 22 17 22 7"/><line x1="12" y1="2" x2="12" y2="22"/><line x1="2" y1="7" x2="22" y2="7"/></svg>'],
      ];
      $di = 0;
      foreach ($services_list as $svc) :
        $svc_page = get_page_by_path($svc[0]);
        $svc_url  = $svc_page ? get_permalink($svc_page->ID) : home_url('/' . $svc[0] . '/');
        $dc = $di % 2 > 0 ? ' reveal-delay-1' : '';
      ?>
      <a href="<?php echo esc_url($svc_url); ?>" class="service-full-card reveal<?php echo $dc; ?>">
        <div class="sfc-img-wrap"><img class="sfc-img" src="<?php echo esc_url($svc[1]); ?>" alt="<?php echo esc_attr($svc[2]); ?>"></div>
        <div class="service-num"><?php echo esc_html($svc[6]); ?></div>
        <div class="sfc-body">
          <div class="service-icon"><?php echo $svc[7]; ?></div>
          <h3><?php echo $svc[3]; ?></h3>
          <p><?php echo esc_html($svc[4]); ?></p>
          <span class="service-link"><?php echo esc_html($svc[5]); ?></span>
        </div>
      </a>
      <?php $di++; endforeach; ?>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section style="background:var(--silver-dark);">
  <div class="max-w">
    <div class="reveal text-center">
      <span class="section-label">How We Work</span>
      <h2 class="section-title">Our Simple <em>Process</em></h2>
      <div class="gold-line" style="margin:24px auto;"></div>
    </div>
    <div class="process-steps">
      <div class="process-step reveal">
        <div class="step-num">01</div>
        <h3>Consultation</h3>
        <p>We visit your site, discuss your vision, and take precise measurements to understand exactly what you need.</p>
      </div>
      <div class="process-step reveal reveal-delay-1">
        <div class="step-num">02</div>
        <h3>Design &amp; Quote</h3>
        <p>We prepare detailed drawings and a transparent, fixed-price quote. No hidden costs, no surprises.</p>
      </div>
      <div class="process-step reveal reveal-delay-2">
        <div class="step-num">03</div>
        <h3>Fabrication</h3>
        <p>Our in-house team fabricates every component to exact spec using premium materials in our Ontario facility.</p>
      </div>
      <div class="process-step reveal reveal-delay-3">
        <div class="step-num">04</div>
        <h3>Installation</h3>
        <p>Our certified installers complete the job cleanly and efficiently. We do a full walkthrough before we leave.</p>
      </div>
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
      <h2>Ready to get started?</h2>
      <p>Request a free site visit and quote today.</p>
    </div>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-gold">Request a Free Quote</a>
  </div>
</section>

<?php get_footer(); ?>
