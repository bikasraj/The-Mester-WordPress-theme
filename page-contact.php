<?php get_header(); ?>

<div class="page-header-img">
  <div class="ph-bg">
    <img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1920&q=80" alt="Contact us">
  </div>
  <div class="ph-overlay"></div>
  <div class="page-header-content">
    <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> Contact</div>
    <span class="eyebrow" style="color:var(--gold-light);">Get in Touch</span>
    <h1>Request a <em>Free Quote</em></h1>
    <p>Ready to start your project? Fill out the form and we'll get back to you within one business day with a free measurement visit.</p>
  </div>
</div>

<section>
  <div class="max-w">
    <div class="contact-layout">
      <!-- Contact Info -->
      <div class="reveal">
        <span class="section-label">Contact Details</span>
        <h2 class="section-title" style="font-size:clamp(28px,3vw,40px);">Let's Build<em> Something Great</em></h2>
        <div class="gold-line"></div>
        <div class="contact-info">
          <div class="contact-info-item">
            <div class="ci-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8 19.79 19.79 0 01.15 1.18 2 2 0 012.12 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg>
            </div>
            <div class="ci-text">
              <h4>Phone</h4>
              <a href="tel:<?php echo esc_attr(mester_get_option('mester_phone', '+14379557770')); ?>"><?php echo esc_html(mester_get_option('mester_phone', '+1 (437) 955-7770')); ?></a>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="ci-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div class="ci-text">
              <h4>Email</h4>
              <a href="mailto:<?php echo esc_attr(mester_get_option('mester_email', 'info@themester.ca')); ?>"><?php echo esc_html(mester_get_option('mester_email', 'info@themester.ca')); ?></a>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="ci-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div class="ci-text">
              <h4>Location</h4>
              <p><?php echo esc_html(mester_get_option('mester_address', 'Ontario, Canada')); ?></p>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="ci-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="ci-text">
              <h4>Business Hours</h4>
              <p>Mon – Fri: 8:00 AM – 6:00 PM<br>Sat: 9:00 AM – 2:00 PM</p>
            </div>
          </div>
        </div>
        <?php echo mester_social_icons(); ?>
      </div>

      <!-- Contact Form -->
      <div class="reveal reveal-delay-2">
        <div style="background:var(--silver-light);padding:48px;border-radius:12px;box-shadow:var(--shadow-sm);">
          <h3 style="font-size:20px;font-weight:800;color:var(--navy);margin-bottom:8px;letter-spacing:1px;text-transform:uppercase;">Request a Quote</h3>
          <p style="color:var(--gray);font-size:14px;margin-bottom:32px;">We'll respond within 1 business day.</p>
          <form class="contact-form" id="contact-form" method="post">
            <?php wp_nonce_field('mester_contact_form', 'mester_nonce'); ?>
            <div class="form-row">
              <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" placeholder="John Smith" required>
              </div>
              <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" placeholder="john@example.com" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="+1 (437) 000-0000">
              </div>
              <div class="form-group">
                <label for="service">Service Needed</label>
                <select id="service" name="service">
                  <option value="">Select a service...</option>
                  <option value="Railings & Balustrades">Railings &amp; Balustrades</option>
                  <option value="Fences & Privacy">Fences &amp; Privacy Screens</option>
                  <option value="Glass Enclosures">Glass Enclosures</option>
                  <option value="Sunrooms">Sunrooms</option>
                  <option value="Awnings">Awnings</option>
                  <option value="Porch Covers">Porch Covers</option>
                  <option value="Doors & Windows">Doors &amp; Windows</option>
                  <option value="Custom Elevations">Custom Elevations</option>
                  <option value="Other">Other</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label for="project_type">Project Type</label>
              <select id="project_type" name="project_type">
                <option value="">Residential or Commercial?</option>
                <option value="Residential">Residential</option>
                <option value="Commercial">Commercial</option>
                <option value="Industrial">Industrial</option>
              </select>
            </div>
            <div class="form-group">
              <label for="message">Project Details *</label>
              <textarea id="message" name="message" placeholder="Describe your project — dimensions, materials, timeline, or any questions you have..." required></textarea>
            </div>
            <div id="form-status" style="display:none;padding:14px 18px;border-radius:6px;font-size:14px;font-weight:600;margin-bottom:20px;"></div>
            <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
              Send Message
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
