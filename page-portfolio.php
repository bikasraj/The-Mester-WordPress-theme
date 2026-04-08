<?php get_header(); ?>

<div class="page-header-img">
  <div class="ph-bg">
    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1920&q=80" alt="Portfolio">
  </div>
  <div class="ph-overlay"></div>
  <div class="page-header-content">
    <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> Portfolio</div>
    <span class="eyebrow" style="color:var(--gold-light);">Our Work</span>
    <h1>Project <em>Portfolio</em></h1>
    <p>500+ completed projects across Ontario — from custom glass railings to full commercial façades. Browse our work below.</p>
  </div>
</div>

<section>
  <div class="max-w">
    <!-- Filter Buttons -->
    <div class="portfolio-filter reveal" id="portfolio-filter">
      <button class="filter-btn active" data-filter="all">All Projects</button>
      <button class="filter-btn" data-filter="commercial">Commercial</button>
      <button class="filter-btn" data-filter="residential">Residential</button>
      <button class="filter-btn" data-filter="railings">Railings</button>
      <button class="filter-btn" data-filter="fencing">Fencing</button>
      <button class="filter-btn" data-filter="glass">Glass</button>
    </div>

    <div class="portfolio-full-grid reveal" id="portfolio-grid">
      <?php
      $portfolio_query = new WP_Query([
        'post_type'      => 'portfolio',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
      ]);
      $fallback_items = [
        ['https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&q=80', 'Glass Railing System', 'commercial,railings'],
        ['https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&q=80', 'Privacy Fence', 'residential,fencing'],
        ['https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=600&q=80', 'Custom Sunroom', 'residential'],
        ['https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&q=80', 'Entrance Awning', 'commercial'],
        ['https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=600&q=80', 'Glass Partition', 'commercial,glass'],
        ['https://images.unsplash.com/photo-1600607687644-c7171b42498f?w=600&q=80', 'Balcony Railing', 'residential,railings'],
        ['https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=600&q=80', 'Aluminium Fence', 'residential,fencing'],
        ['https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=600&q=80', 'Commercial Façade', 'commercial'],
        ['https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=600&q=80', 'Porch Cover', 'residential'],
      ];
      if ($portfolio_query->have_posts()) :
        while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
          $category = get_post_meta(get_the_ID(), '_project_category', true) ?: 'commercial';
          $tag      = sanitize_title(get_post_meta(get_the_ID(), '_project_tag', true) ?: $category);
      ?>
      <a href="<?php echo esc_url(get_permalink()); ?>" class="portfolio-full-item" data-category="<?php echo esc_attr($tag); ?>">
        <?php if (has_post_thumbnail()): the_post_thumbnail('portfolio-thumb', ['alt' => get_the_title()]); else: ?>
        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&q=80" alt="<?php the_title_attribute(); ?>">
        <?php endif; ?>
        <div class="portfolio-full-overlay">
          <div class="pfo-info">
            <span><?php echo esc_html(ucfirst($category)); ?></span>
            <h4><?php the_title(); ?></h4>
          </div>
        </div>
      </a>
      <?php endwhile; wp_reset_postdata();
      else:
        foreach ($fallback_items as $item) : ?>
        <div class="portfolio-full-item" data-category="<?php echo esc_attr($item[2]); ?>">
          <img src="<?php echo esc_url($item[0]); ?>" alt="<?php echo esc_attr($item[1]); ?>">
          <div class="portfolio-full-overlay">
            <div class="pfo-info">
              <span><?php echo esc_html(ucfirst(explode(',', $item[2])[0])); ?></span>
              <h4><?php echo esc_html($item[1]); ?></h4>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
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
      <h2>Ready to add your project to our portfolio?</h2>
      <p>Get a free consultation and quote today.</p>
    </div>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-gold">Get a Free Quote</a>
  </div>
</section>

<?php get_footer(); ?>
