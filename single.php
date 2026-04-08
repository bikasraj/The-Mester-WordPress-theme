<?php
// single.php - for blog posts and custom post type singles
get_header();

if (get_post_type() === 'portfolio') :
    $category = get_post_meta(get_the_ID(), '_project_category', true) ?: 'Commercial';
    $img_url  = get_post_meta(get_the_ID(), '_featured_image_url', true);
?>

<div class="page-header-img">
  <div class="ph-bg">
    <?php if (has_post_thumbnail()): the_post_thumbnail('hero-bg', ['alt' => get_the_title()]);
    elseif ($img_url): ?>
    <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title_attribute(); ?>">
    <?php else: ?>
    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1920&q=80" alt="<?php the_title_attribute(); ?>">
    <?php endif; ?>
  </div>
  <div class="ph-overlay"></div>
  <div class="page-header-content">
    <div class="breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span>
      <a href="<?php echo esc_url(home_url('/portfolio/')); ?>">Portfolio</a> <span>/</span>
      <?php the_title(); ?>
    </div>
    <span class="eyebrow" style="color:var(--gold-light);"><?php echo esc_html($category); ?></span>
    <h1><?php the_title(); ?></h1>
  </div>
</div>

<section>
  <div class="max-w" style="max-width:860px;">
    <div style="background:var(--silver-light);padding:48px;border-radius:12px;margin-bottom:40px;">
      <span class="section-label">Project Details</span>
      <div class="gold-line"></div>
      <div style="color:var(--gray);font-size:16px;line-height:1.9;"><?php the_content(); ?></div>
    </div>
    <div style="display:flex;gap:16px;flex-wrap:wrap;">
      <a href="<?php echo esc_url(home_url('/portfolio/')); ?>" class="btn btn-outline">&larr; Back to Portfolio</a>
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-gold">Request Similar Project</a>
    </div>
  </div>
</section>

<?php elseif (get_post_type() === 'testimonial') :
    the_content();
else : ?>

<div class="page-header">
  <div class="page-header-content">
    <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> <?php the_title(); ?></div>
    <span class="eyebrow">Article</span>
    <h1><?php the_title(); ?></h1>
    <p style="color:var(--gray);font-size:15px;"><?php echo esc_html(get_the_date()); ?> &bull; <?php esc_html(get_the_author()); ?></p>
  </div>
</div>
<section>
  <div class="max-w" style="max-width:860px;">
    <?php if (has_post_thumbnail()): ?>
    <div style="border-radius:12px;overflow:hidden;margin-bottom:40px;box-shadow:var(--shadow-md);"><?php the_post_thumbnail('large', ['style' => 'width:100%;height:auto;display:block;']); ?></div>
    <?php endif; ?>
    <div class="entry-content" style="color:var(--gray);font-size:17px;line-height:1.9;"><?php the_content(); ?></div>
  </div>
</section>

<?php endif; ?>

<?php get_footer(); ?>
