<div class="divider"></div>
<footer id="site-footer">
  <div class="footer-grid">
    <div>
      <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo">
        <?php
        if (has_custom_logo()) {
            $logo_id  = get_theme_mod('custom_logo');
            $logo_img = wp_get_attachment_image_src($logo_id, 'full');
            echo '<img src="' . esc_url($logo_img[0]) . '" alt="' . esc_attr(get_bloginfo('name')) . '" style="width:150px;height:150px;object-fit:contain;">';
        } else {
            echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/logo.png') . '" alt="' . esc_attr(get_bloginfo('name')) . '" style="width:150px;height:150px;object-fit:contain;">';
        }
        ?>
      </a>
      <p style="margin-top:16px;"><?php echo esc_html(get_bloginfo('description') ?: 'Premium aluminium, ACP and glass fabricators and suppliers serving residential and commercial clients across Ontario.'); ?></p>
      <?php echo mester_social_icons(); ?>
    </div>
    <div>
      <h4>Services</h4>
      <ul class="footer-links">
        <li><a href="<?php echo esc_url(home_url('/railings/')); ?>">Railings, Fences &amp; Columns</a></li>
        <li><a href="<?php echo esc_url(home_url('/glass/')); ?>">Glass Enclosures</a></li>
        <li><a href="<?php echo esc_url(home_url('/services/')); ?>">Sunrooms &amp; Awnings</a></li>
        <li><a href="<?php echo esc_url(home_url('/services/')); ?>">ACP Cladding</a></li>
        <li><a href="<?php echo esc_url(home_url('/services/')); ?>">Doors &amp; Windows</a></li>
        <li><a href="<?php echo esc_url(home_url('/services/')); ?>">Window Wells</a></li>
        <li><a href="<?php echo esc_url(home_url('/services/')); ?>">Custom Elevations</a></li>
      </ul>
    </div>
    <div>
      <h4>Company</h4>
      <ul class="footer-links">
        <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About Us</a></li>
        <li><a href="<?php echo esc_url(home_url('/portfolio/')); ?>">Portfolio</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Request a Quote</a></li>
      </ul>
    </div>
    <div>
      <h4>Contact</h4>
      <div class="contact-item">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8 19.79 19.79 0 01.15 1.18 2 2 0 012.12 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg>
        <span><?php echo esc_html(mester_get_option('mester_phone', '+1 (437) 955-7770')); ?></span>
      </div>
      <div class="contact-item">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        <span><?php echo esc_html(mester_get_option('mester_email', 'info@themester.ca')); ?></span>
      </div>
      <div class="contact-item">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
        <span><?php echo esc_html(mester_get_option('mester_address', 'Ontario, Canada')); ?></span>
      </div>
      <h4 style="margin-top:28px;">Newsletter</h4>
      <form class="newsletter-form" id="newsletter-form">
        <input type="email" placeholder="Your email" required>
        <button type="submit">Subscribe</button>
      </form>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
    <p><a href="<?php echo esc_url('https://' . mester_get_option('mester_website', 'www.themester.ca')); ?>" target="_blank" rel="noopener"><?php echo esc_html(mester_get_option('mester_website', 'www.themester.ca')); ?></a></p>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
