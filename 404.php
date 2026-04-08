<?php
// 404.php
get_header(); ?>
<section style="text-align:center;padding:180px 5% 120px;background:var(--silver);">
  <div style="font-family:'Montserrat',sans-serif;font-size:120px;font-weight:900;color:var(--gold);line-height:1;opacity:0.3;">404</div>
  <h1 style="font-size:clamp(32px,5vw,52px);font-weight:800;color:var(--navy);margin:24px 0 16px;">Page Not Found</h1>
  <p style="color:var(--gray);font-size:18px;margin-bottom:40px;max-width:480px;margin-left:auto;margin-right:auto;">The page you're looking for doesn't exist, or may have been moved. Let's get you back on track.</p>
  <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-gold">Go Home</a>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-outline">Contact Us</a>
  </div>
</section>
<?php get_footer(); ?>
