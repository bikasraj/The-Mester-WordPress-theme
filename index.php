<?php
// index.php - fallback template
get_header(); ?>

<section class="page-header">
  <div class="page-header-content">
    <span class="eyebrow"><?php echo is_archive() ? 'Archive' : (is_search() ? 'Search Results' : 'Blog'); ?></span>
    <h1 class="section-title"><?php
      if (is_archive())      echo get_the_archive_title();
      elseif (is_search())   echo 'Results for: <em>' . esc_html(get_search_query()) . '</em>';
      else                   bloginfo('name');
    ?></h1>
  </div>
</section>

<section>
  <div class="max-w">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article style="background:var(--silver-light);padding:32px;border-radius:8px;margin-bottom:24px;">
      <h2 style="font-size:22px;font-weight:800;color:var(--navy);margin-bottom:12px;">
        <a href="<?php the_permalink(); ?>" style="color:var(--navy);text-decoration:none;"><?php the_title(); ?></a>
      </h2>
      <?php the_excerpt(); ?>
      <a href="<?php the_permalink(); ?>" class="btn btn-outline" style="margin-top:16px;display:inline-flex;">Read More</a>
    </article>
    <?php endwhile;
    the_posts_pagination();
    else: ?>
    <p style="color:var(--gray);text-align:center;padding:60px 0;">No content found.</p>
    <?php endif; ?>
  </div>
</section>

<?php get_footer();
