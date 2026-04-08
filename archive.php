<?php get_header(); ?>

<div class="page-header">
  <div class="page-header-content">
    <span class="eyebrow">Archive</span>
    <h1 class="section-title"><?php echo get_the_archive_title(); ?></h1>
    <?php if (get_the_archive_description()): ?>
    <p><?php echo get_the_archive_description(); ?></p>
    <?php endif; ?>
  </div>
</div>

<section>
  <div class="max-w">
    <?php if (get_post_type() === 'portfolio'): ?>
    <div class="portfolio-full-grid">
      <?php while (have_posts()) : the_post();
        $category = get_post_meta(get_the_ID(), '_project_category', true) ?: 'Commercial';
      ?>
      <a href="<?php the_permalink(); ?>" class="portfolio-full-item">
        <?php if (has_post_thumbnail()): the_post_thumbnail('portfolio-thumb', ['alt' => get_the_title()]); else: ?>
        <img src="<?php echo esc_url(get_post_meta(get_the_ID(), '_featured_image_url', true) ?: 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&q=80'); ?>" alt="<?php the_title_attribute(); ?>">
        <?php endif; ?>
        <div class="portfolio-full-overlay">
          <div class="pfo-info">
            <span><?php echo esc_html($category); ?></span>
            <h4><?php the_title(); ?></h4>
          </div>
        </div>
      </a>
      <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div>
      <?php while (have_posts()) : the_post(); ?>
      <article style="background:var(--silver-light);padding:32px;border-radius:8px;margin-bottom:24px;">
        <h2 style="font-size:22px;font-weight:800;color:var(--navy);margin-bottom:8px;">
          <a href="<?php the_permalink(); ?>" style="color:var(--navy);text-decoration:none;"><?php the_title(); ?></a>
        </h2>
        <p style="color:var(--gray-light);font-size:13px;margin-bottom:12px;"><?php echo get_the_date(); ?></p>
        <?php the_excerpt(); ?>
        <a href="<?php the_permalink(); ?>" class="btn btn-outline" style="margin-top:16px;display:inline-flex;">Read More</a>
      </article>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
    <div style="margin-top:40px;"><?php the_posts_pagination(['mid_size' => 2]); ?></div>
  </div>
</section>

<?php get_footer(); ?>
