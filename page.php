<?php
// page.php - generic page template
get_header(); ?>

<div class="page-header">
  <div class="page-header-content">
    <?php
    $parent = wp_get_post_parent_id(get_the_ID());
    if ($parent) {
        echo '<div class="breadcrumb"><a href="' . esc_url(home_url('/')) . '">Home</a> <span>/</span> ' . esc_html(get_the_title()) . '</div>';
    }
    ?>
    <span class="eyebrow">Page</span>
    <h1><?php the_title(); ?></h1>
  </div>
</div>

<section>
  <div class="max-w" style="max-width:860px;">
    <?php while (have_posts()) : the_post(); ?>
    <div class="entry-content" style="color:var(--gray);font-size:16px;line-height:1.9;">
      <?php the_content(); ?>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<?php get_footer(); ?>
