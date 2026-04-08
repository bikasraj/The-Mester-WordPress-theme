<?php get_header(); ?>

<div class="page-header-img">
  <div class="ph-bg">
    <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1920&q=80" alt="Construction team at work">
  </div>
  <div class="ph-overlay"></div>
  <div class="page-header-content">
    <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> About Us</div>
    <span class="eyebrow" style="color:var(--gold-light);">Our Story</span>
    <h1>Built on<em> Precision &amp; Pride</em></h1>
    <p>For over 15 years, The Mester Build Fab has been Ontario's trusted name for premium aluminium, ACP and glass fabrication — delivering craftsmanship that stands the test of time.</p>
  </div>
</div>

<!-- ABOUT INTRO -->
<section>
  <div class="max-w">
    <div class="about-intro">
      <div class="about-visual reveal">
        <div class="av-main">
          <img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800&q=80" alt="Fabrication workshop">
        </div>
        <div class="av-accent">
          <span>15+</span>
          <span>Years in Business</span>
        </div>
      </div>
      <div class="reveal reveal-delay-2">
        <span class="section-label">Who We Are</span>
        <h2 class="section-title">Ontario's Premium<em> Fabricators</em></h2>
        <div class="gold-line"></div>
        <p style="color:var(--gray);font-size:15px;line-height:1.9;margin-bottom:20px;">The Mester Build Fab was founded with a single mission: to deliver fabrication work that others simply can't match. We specialize in premium aluminium, ACP and glass solutions for residential and commercial clients across Ontario.</p>
        <p style="color:var(--gray);font-size:15px;line-height:1.9;margin-bottom:32px;">Every project is handled by our in-house team — from the initial site measurement through fabrication to final installation. We don't subcontract. We don't cut corners. We build structures that outlast the competition by decades.</p>
        <div style="display:flex;gap:16px;flex-wrap:wrap;">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-gold">Get a Quote</a>
          <a href="<?php echo esc_url(home_url('/portfolio/')); ?>" class="btn btn-outline">View Our Work</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section style="background: var(--silver-dark); padding: 80px 5%;">
  <div class="max-w">
    <div class="stats-row reveal">
      <div class="stat-block"><div class="n">500+</div><div class="l">Projects Completed</div></div>
      <div class="stat-block"><div class="n">15+</div><div class="l">Years Experience</div></div>
      <div class="stat-block"><div class="n">30+</div><div class="l">Year Material Lifespan</div></div>
      <div class="stat-block"><div class="n">100%</div><div class="l">Ontario Building Code Compliant</div></div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section>
  <div class="max-w">
    <div class="reveal text-center">
      <span class="section-label">Our Team</span>
      <h2 class="section-title">Meet the <em>Experts</em></h2>
      <div class="gold-line" style="margin:24px auto;"></div>
    </div>
    <div class="team-grid">
      <div class="team-card reveal">
        <img class="team-img" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=500&q=80" alt="James Robertson">
        <div class="team-info"><h3>James Robertson</h3><p>Founder &amp; Lead Fabricator</p></div>
      </div>
      <div class="team-card reveal reveal-delay-1">
        <img class="team-img" src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&q=80" alt="Lisa Nguyen">
        <div class="team-info"><h3>Lisa Nguyen</h3><p>Project Manager</p></div>
      </div>
      <div class="team-card reveal reveal-delay-2">
        <img class="team-img" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&q=80" alt="Ahmed Hassan">
        <div class="team-info"><h3>Ahmed Hassan</h3><p>Installation Lead</p></div>
      </div>
    </div>
  </div>
</section>

<!-- VALUES -->
<section style="background:var(--silver-dark);">
  <div class="max-w">
    <div class="reveal text-center">
      <span class="section-label">Our Values</span>
      <h2 class="section-title">What Drives<em> Our Craft</em></h2>
      <div class="gold-line" style="margin:24px auto;"></div>
    </div>
    <div class="values-grid">
      <?php
      $values = [
        ['Precision Fabrication', 'Every component is cut, bent, and finished to exact specification. We invest in precision tooling so your installation fits perfectly — every single time.', '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/></svg>'],
        ['Uncompromising Quality', "We source only premium-grade aluminium, high-performance powder coatings, and certified safety glass. If it doesn't meet our standard, it doesn't leave our shop.", '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>'],
        ['Client-First Approach', 'From your first call to the final walkthrough, we keep you informed and involved. Your satisfaction isn\'t a metric — it\'s our standard.', '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>'],
        ['End-to-End Delivery', 'One team handles everything — measurement, design, fabrication, and installation. No handoffs, no miscommunication, no surprises.', '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>'],
        ['Local Expertise', 'We know the Ontario climate, local building codes, and the architectural character of our communities. We build to last in the Canadian environment.', '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>'],
        ['Sustainable Materials', '100% recyclable aluminium, UV-resistant coatings that reduce replacement waste, and long-life engineering that keeps materials out of landfill.', '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg>'],
      ];
      $di = 0;
      foreach ($values as $v) :
        $dc = $di % 3 > 0 ? ' reveal-delay-' . ($di % 3) : '';
      ?>
      <div class="value-card reveal<?php echo $dc; ?>">
        <div class="value-icon"><?php echo $v[2]; ?></div>
        <h3><?php echo esc_html($v[0]); ?></h3>
        <p><?php echo esc_html($v[1]); ?></p>
      </div>
      <?php $di++; endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-img-section">
  <div class="cta-bg">
    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1920&q=80" alt="Modern glass installation">
  </div>
  <div class="max-w" style="position:relative;z-index:2;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:32px;">
    <div>
      <h2 style="font-family:'Montserrat',sans-serif;font-size:clamp(28px,4vw,48px);font-weight:700;color:#fff;line-height:1.2;">Let's build something great together.</h2>
      <p style="color:rgba(255,255,255,0.7);margin-top:8px;font-size:15px;">Contact us today for a free site visit and consultation.</p>
    </div>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-gold">Contact Us</a>
  </div>
</section>

<?php get_footer(); ?>
