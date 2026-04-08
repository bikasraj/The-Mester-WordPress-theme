<?php
/**
 * Mester Setup Wizard
 * One-click demo import: creates all pages, menus, portfolio items,
 * testimonials, services, and configures WordPress settings.
 */

if (!defined('ABSPATH')) exit;

// =============================================
// REGISTER ADMIN PAGE
// =============================================
function mester_wizard_menu() {
    add_theme_page(
        'Setup Wizard',
        '🚀 Setup Wizard',
        'manage_options',
        'mester-setup-wizard',
        'mester_wizard_page'
    );
}
add_action('admin_menu', 'mester_wizard_menu');

// Show admin notice after theme activation
function mester_wizard_notice() {
    if (get_option('mester_setup_done')) return;
    $wizard_url = admin_url('themes.php?page=mester-setup-wizard');
    echo '<div class="notice notice-info is-dismissible" style="padding:16px 20px;">
        <h3 style="margin:0 0 8px;">🏗️ Welcome to The Mester Build Fab Theme!</h3>
        <p style="margin:0 0 12px;">Run the <strong>Setup Wizard</strong> to instantly import all pages, content, portfolio items, testimonials, and configure your site — exactly like the demo.</p>
        <a href="' . esc_url($wizard_url) . '" class="button button-primary button-large">🚀 Run Setup Wizard</a>
    </div>';
}
add_action('admin_notices', 'mester_wizard_notice');

// =============================================
// WIZARD PAGE UI
// =============================================
function mester_wizard_page() {
    $setup_done = get_option('mester_setup_done');
    ?>
    <style>
    .mester-wizard { max-width: 860px; margin: 40px auto; font-family: -apple-system, sans-serif; }
    .mester-wizard-header { background: #0D1B2A; border-radius: 12px 12px 0 0; padding: 36px 48px; display: flex; align-items: center; gap: 24px; }
    .mester-wizard-header img { width: 80px; height: 80px; object-fit: contain; }
    .mester-wizard-header h1 { color: #C9A84C; font-size: 28px; margin: 0 0 6px; }
    .mester-wizard-header p { color: rgba(255,255,255,0.7); margin: 0; font-size: 15px; }
    .mester-wizard-body { background: #fff; border: 1px solid #e2e8f0; border-top: none; border-radius: 0 0 12px 12px; padding: 48px; }
    .wizard-steps { display: flex; gap: 0; margin-bottom: 48px; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
    .wizard-step { flex: 1; padding: 16px 8px; text-align: center; background: #f8f9fa; border-right: 1px solid #e2e8f0; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #718096; }
    .wizard-step:last-child { border-right: none; }
    .wizard-step.active { background: #0D1B2A; color: #C9A84C; }
    .wizard-step.done { background: #dcfce7; color: #166534; }
    .wizard-step .step-num { font-size: 20px; font-weight: 900; display: block; margin-bottom: 4px; }
    .import-item { display: flex; align-items: center; gap: 14px; padding: 16px 20px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 12px; background: #f8fafc; }
    .import-item input[type=checkbox] { width: 18px; height: 18px; accent-color: #C9A84C; }
    .import-item label { font-size: 15px; font-weight: 600; color: #0D1B2A; cursor: pointer; flex: 1; }
    .import-item small { color: #718096; font-size: 13px; display: block; font-weight: 400; }
    .import-item .item-icon { font-size: 24px; }
    .btn-wizard { background: #C9A84C; color: #0D1B2A; border: none; padding: 14px 36px; font-size: 15px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; border-radius: 6px; cursor: pointer; transition: all 0.3s; }
    .btn-wizard:hover { background: #DAB856; transform: translateY(-2px); }
    .btn-wizard:disabled { background: #ccc; cursor: not-allowed; transform: none; }
    .progress-wrap { margin: 32px 0; display: none; }
    .progress-bar-track { background: #e2e8f0; border-radius: 999px; height: 8px; overflow: hidden; }
    .progress-bar-fill { height: 100%; background: linear-gradient(90deg, #C9A84C, #DAB856); border-radius: 999px; transition: width 0.4s; width: 0%; }
    .log-output { background: #0D1B2A; color: #9AA3B2; border-radius: 8px; padding: 20px; font-family: monospace; font-size: 13px; line-height: 1.8; max-height: 320px; overflow-y: auto; display: none; margin-top: 20px; }
    .log-output .log-success { color: #4ade80; }
    .log-output .log-error { color: #f87171; }
    .log-output .log-info { color: #C9A84C; }
    .success-box { background: #dcfce7; border: 1px solid #86efac; border-radius: 12px; padding: 32px; text-align: center; display: none; }
    .success-box h2 { color: #166534; font-size: 24px; margin: 0 0 12px; }
    .success-box p { color: #166534; margin: 0 0 20px; }
    .warning-box { background: #fef3c7; border: 1px solid #fcd34d; border-radius: 8px; padding: 16px 20px; margin-bottom: 24px; }
    .warning-box p { margin: 0; color: #92400e; font-size: 14px; }
    </style>

    <div class="mester-wizard">
      <div class="mester-wizard-header">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>" alt="Logo">
        <div>
          <h1>🚀 The Mester Build Fab — Setup Wizard</h1>
          <p>One-click import: instantly create all pages, content, portfolio items, and configure your site exactly like the demo. Nothing will change after the wizard runs.</p>
        </div>
      </div>
      <div class="mester-wizard-body">

        <?php if ($setup_done): ?>
        <div class="success-box" style="display:block;">
          <div style="font-size:56px;margin-bottom:16px;">✅</div>
          <h2>Setup Already Complete!</h2>
          <p>Your site was set up on <?php echo esc_html(get_option('mester_setup_date', 'a previous date')); ?>. All pages and content are already imported.</p>
          <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="button button-primary button-large" target="_blank">View Site</a>
            <a href="<?php echo esc_url(admin_url('edit.php?post_type=portfolio')); ?>" class="button button-large">Manage Portfolio</a>
            <a href="<?php echo esc_url(admin_url('edit.php?post_type=testimonial')); ?>" class="button button-large">Manage Testimonials</a>
          </div>
          <p style="margin-top:20px;font-size:13px;color:#6b7280;">Want to re-run the import? <a href="?page=mester-setup-wizard&reset=1" onclick="return confirm('This will re-create all pages. Continue?')">Click here to reset and re-run.</a></p>
        </div>
        <?php else: ?>

        <div class="wizard-steps">
          <div class="wizard-step active"><span class="step-num">1</span>Choose</div>
          <div class="wizard-step" id="step-2-tab"><span class="step-num">2</span>Import</div>
          <div class="wizard-step" id="step-3-tab"><span class="step-num">3</span>Done</div>
        </div>

        <?php if (!class_exists('WP_Http')): ?>
        <div class="warning-box"><p>⚠️ Your WordPress installation may have limited external HTTP access. The wizard will still work — external images will fall back to placeholder URLs.</p></div>
        <?php endif; ?>

        <h2 style="font-size:20px;font-weight:800;color:#0D1B2A;margin:0 0 8px;">Select What to Import</h2>
        <p style="color:#718096;margin:0 0 28px;">All items are selected by default. Uncheck anything you want to skip.</p>

        <form id="wizard-form">
          <?php wp_nonce_field('mester_wizard_import', 'wizard_nonce'); ?>

          <div class="import-item">
            <input type="checkbox" id="imp_pages" name="import[]" value="pages" checked>
            <span class="item-icon">📄</span>
            <label for="imp_pages">
              All Pages
              <small>Home, About, Services, Portfolio, Contact, Railings, Fencing, Glass — with full content</small>
            </label>
          </div>

          <div class="import-item">
            <input type="checkbox" id="imp_portfolio" name="import[]" value="portfolio" checked>
            <span class="item-icon">🖼️</span>
            <label for="imp_portfolio">
              Portfolio Items (9 Projects)
              <small>Glass railings, privacy fences, sunrooms, awnings, and more</small>
            </label>
          </div>

          <div class="import-item">
            <input type="checkbox" id="imp_testimonials" name="import[]" value="testimonials" checked>
            <span class="item-icon">⭐</span>
            <label for="imp_testimonials">
              Testimonials (3 Reviews)
              <small>Five-star client reviews ready for the homepage</small>
            </label>
          </div>

          <div class="import-item">
            <input type="checkbox" id="imp_menus" name="import[]" value="menus" checked>
            <span class="item-icon">🗂️</span>
            <label for="imp_menus">
              Navigation Menus
              <small>Primary nav (Home, Services, Portfolio, About, Get a Quote) and Footer menu</small>
            </label>
          </div>

          <div class="import-item">
            <input type="checkbox" id="imp_settings" name="import[]" value="settings" checked>
            <span class="item-icon">⚙️</span>
            <label for="imp_settings">
              Site Settings
              <small>Set homepage, permalinks, tagline, and theme customizer defaults</small>
            </label>
          </div>

          <div style="margin-top:36px;">
            <button type="button" class="btn-wizard" id="start-import" onclick="mesterRunImport()">
              🚀 &nbsp;Start Import
            </button>
            <span style="margin-left:16px;color:#718096;font-size:13px;">Takes about 5–10 seconds</span>
          </div>
        </form>

        <div class="progress-wrap" id="progress-wrap">
          <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
            <span style="font-weight:700;color:#0D1B2A;" id="progress-label">Starting import...</span>
            <span style="font-weight:700;color:#C9A84C;" id="progress-pct">0%</span>
          </div>
          <div class="progress-bar-track"><div class="progress-bar-fill" id="progress-fill"></div></div>
        </div>

        <div class="log-output" id="log-output"></div>

        <div class="success-box" id="success-box">
          <div style="font-size:56px;margin-bottom:16px;">🎉</div>
          <h2>Import Complete! Your Site Is Ready.</h2>
          <p>All pages, content, menus, and settings have been imported successfully. Visit your site to see the results.</p>
          <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="button button-primary button-large" target="_blank">👁️ View Site</a>
            <a href="<?php echo esc_url(admin_url('customize.php')); ?>" class="button button-large" target="_blank">🎨 Customize</a>
            <a href="<?php echo esc_url(admin_url('upload.php')); ?>" class="button button-large">📷 Upload Images</a>
            <a href="<?php echo esc_url(admin_url('nav-menus.php')); ?>" class="button button-large">🗂️ Edit Menus</a>
          </div>
          <div style="margin-top:24px;padding:16px;background:rgba(22,101,52,0.1);border-radius:8px;text-align:left;">
            <p style="margin:0;font-size:13px;color:#166534;"><strong>Next Steps:</strong></p>
            <ul style="margin:8px 0 0 20px;color:#166534;font-size:13px;">
              <li>Go to <strong>Appearance → Customize</strong> to update company info, phone, email, and social links</li>
              <li>Go to <strong>Portfolio</strong> to add your own project photos</li>
              <li>Go to <strong>Testimonials</strong> to update client reviews</li>
              <li>Upload your logo at <strong>Appearance → Customize → Site Identity</strong></li>
            </ul>
          </div>
        </div>

        <?php endif; ?>
      </div>
    </div>

    <script>
    function mesterLog(msg, type = 'info') {
      const log = document.getElementById('log-output');
      log.style.display = 'block';
      const line = document.createElement('div');
      line.className = 'log-' + type;
      const ts = new Date().toLocaleTimeString();
      line.textContent = '[' + ts + '] ' + msg;
      log.appendChild(line);
      log.scrollTop = log.scrollHeight;
    }

    function mesterSetProgress(pct, label) {
      document.getElementById('progress-fill').style.width = pct + '%';
      document.getElementById('progress-pct').textContent = pct + '%';
      if (label) document.getElementById('progress-label').textContent = label;
    }

    function mesterRunImport() {
      const checkboxes = document.querySelectorAll('input[name="import[]"]:checked');
      const items = Array.from(checkboxes).map(c => c.value);
      if (!items.length) { alert('Please select at least one item to import.'); return; }

      const btn = document.getElementById('start-import');
      btn.disabled = true;
      btn.textContent = '⏳ Importing...';
      document.getElementById('progress-wrap').style.display = 'block';
      document.getElementById('step-2-tab').className = 'wizard-step active';

      mesterLog('Starting Mester setup wizard...', 'info');
      mesterLog('Items to import: ' + items.join(', '), 'info');
      mesterSetProgress(5, 'Preparing import...');

      const nonce = document.querySelector('#wizard_nonce').value;
      const formData = new FormData();
      formData.append('action', 'mester_run_wizard');
      formData.append('nonce', nonce);
      items.forEach(item => formData.append('import[]', item));

      // Stream progress via polling approach
      let pollCount = 0;
      const steps = [
        [10, 'Creating pages...'],
        [25, 'Setting up homepage...'],
        [40, 'Creating portfolio items...'],
        [55, 'Adding testimonials...'],
        [70, 'Building navigation menus...'],
        [82, 'Configuring site settings...'],
        [90, 'Flushing rewrite rules...'],
        [95, 'Finalizing...'],
      ];
      let si = 0;
      const prog = setInterval(function() {
        if (si < steps.length) {
          mesterSetProgress(steps[si][0], steps[si][1]);
          si++;
        }
      }, 600);

      fetch(ajaxurl, { method: 'POST', body: formData })
      .then(r => r.json())
      .then(data => {
        clearInterval(prog);
        mesterSetProgress(100, 'Complete!');
        document.getElementById('step-2-tab').className = 'wizard-step done';
        document.getElementById('step-3-tab').className = 'wizard-step active';
        if (data.success) {
          data.data.log.forEach(entry => {
            mesterLog(entry.msg, entry.type);
          });
          setTimeout(() => {
            document.getElementById('success-box').style.display = 'block';
            document.getElementById('wizard-form').style.display = 'none';
            document.getElementById('progress-wrap').style.display = 'none';
          }, 1200);
        } else {
          mesterLog('Import failed: ' + (data.data?.error || 'Unknown error'), 'error');
          btn.disabled = false;
          btn.textContent = '🔄 Retry Import';
        }
      })
      .catch(err => {
        clearInterval(prog);
        mesterLog('Network error: ' + err.message, 'error');
        btn.disabled = false;
        btn.textContent = '🔄 Retry Import';
      });
    }
    </script>
    <?php
}

// =============================================
// AJAX IMPORT HANDLER
// =============================================
function mester_run_wizard() {
    check_ajax_referer('mester_wizard_import', 'nonce');
    if (!current_user_can('manage_options')) wp_send_json_error(['error' => 'Permission denied']);

    $items = isset($_POST['import']) ? array_map('sanitize_text_field', (array)$_POST['import']) : [];
    $log   = [];

    $L = function($msg, $type = 'success') use (&$log) {
        $log[] = ['msg' => $msg, 'type' => $type];
    };

    // ---- PAGES ----
    if (in_array('pages', $items)) {
        $pages = mester_get_page_data();
        $created_ids = [];
        foreach ($pages as $slug => $data) {
            $existing = get_page_by_path($slug);
            if ($existing) {
                $L("Page already exists: {$data['title']} — skipping", 'info');
                $created_ids[$slug] = $existing->ID;
                continue;
            }
            $page_id = wp_insert_post([
                'post_title'   => $data['title'],
                'post_name'    => $slug,
                'post_content' => $data['content'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_excerpt' => $data['excerpt'] ?? '',
            ]);
            if (!is_wp_error($page_id)) {
                $created_ids[$slug] = $page_id;
                // Set page template
                if (!empty($data['template'])) {
                    update_post_meta($page_id, '_wp_page_template', $data['template']);
                }
                $L("Created page: {$data['title']}");
            } else {
                $L("Failed to create page: {$data['title']} — " . $page_id->get_error_message(), 'error');
            }
        }
        $L('Pages import complete (' . count($created_ids) . ' pages)');
    }

    // ---- PORTFOLIO ----
    if (in_array('portfolio', $items)) {
        $projects = mester_get_portfolio_data();
        $count = 0;
        foreach ($projects as $project) {
            $existing = get_posts(['post_type' => 'portfolio', 'name' => sanitize_title($project['title']), 'posts_per_page' => 1]);
            if ($existing) { $L("Portfolio item already exists: {$project['title']} — skipping", 'info'); continue; }
            $pid = wp_insert_post([
                'post_title'   => $project['title'],
                'post_content' => $project['description'],
                'post_status'  => 'publish',
                'post_type'    => 'portfolio',
            ]);
            if (!is_wp_error($pid)) {
                update_post_meta($pid, '_project_category', $project['category']);
                update_post_meta($pid, '_project_tag', sanitize_title($project['tag']));
                update_post_meta($pid, '_project_image_url', $project['image']);
                update_post_meta($pid, '_featured_image_url', $project['image']);

                // Set featured image from URL
                $thumb = mester_sideload_image($project['image'], $pid, $project['title']);
                if ($thumb) {
                    set_post_thumbnail($pid, $thumb);
                    $L("Created portfolio: {$project['title']} (with image)");
                } else {
                    $L("Created portfolio: {$project['title']} (external image URL saved)");
                }

                // Set taxonomy
                if (!empty($project['tag'])) {
                    wp_set_object_terms($pid, [$project['tag'], $project['category']], 'portfolio_category', true);
                }
                $count++;
            }
        }
        $L("Portfolio import complete ($count projects)");
    }

    // ---- TESTIMONIALS ----
    if (in_array('testimonials', $items)) {
        $testimonials = [
            [
                'title'    => 'Michael Chen',
                'content'  => 'The Mester team installed glass railings on our balcony and the result is stunning. Professional from start to finish — highly recommended!',
                'role'     => 'Homeowner, Toronto',
                'img_url'  => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=75',
            ],
            [
                'title'    => 'Sarah Williams',
                'content'  => "We contracted The Mester for our office building's curtain wall system. Outstanding quality and they delivered on time. Will use again for future projects.",
                'role'     => 'Property Manager, Mississauga',
                'img_url'  => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=75',
            ],
            [
                'title'    => 'David Park',
                'content'  => "The wood-grain aluminium fence they installed looks incredible — our neighbors think it's real cedar! Zero maintenance and it still looks brand new.",
                'role'     => 'Homeowner, Oakville',
                'img_url'  => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&q=75',
            ],
        ];
        $count = 0;
        foreach ($testimonials as $t) {
            $existing = get_posts(['post_type' => 'testimonial', 'title' => $t['title'], 'posts_per_page' => 1]);
            if ($existing) { $L("Testimonial already exists: {$t['title']} — skipping", 'info'); continue; }
            $tid = wp_insert_post([
                'post_title'   => $t['title'],
                'post_content' => $t['content'],
                'post_status'  => 'publish',
                'post_type'    => 'testimonial',
            ]);
            if (!is_wp_error($tid)) {
                update_post_meta($tid, '_author_name', $t['title']);
                update_post_meta($tid, '_author_role', $t['role']);
                update_post_meta($tid, '_author_image_url', $t['img_url']);
                $count++;
                $L("Created testimonial: {$t['title']}");
            }
        }
        $L("Testimonials import complete ($count reviews)");
    }

    // ---- MENUS ----
    if (in_array('menus', $items)) {
        // Primary Menu
        $primary_menu_id = wp_create_nav_menu('Primary Navigation');
        if (!is_wp_error($primary_menu_id)) {
            $menu_pages = [
                ['Home', home_url('/'), 0],
                ['Services', home_url('/services/'), 0],
                ['Portfolio', home_url('/portfolio/'), 0],
                ['About Us', home_url('/about/'), 0],
                ['Get a Quote', home_url('/contact/'), 'nav-cta'],
            ];
            foreach ($menu_pages as $mp) {
                $item_id = wp_update_nav_menu_item($primary_menu_id, 0, [
                    'menu-item-title'  => $mp[0],
                    'menu-item-url'    => $mp[1],
                    'menu-item-status' => 'publish',
                    'menu-item-type'   => 'custom',
                ]);
                if (!is_wp_error($item_id) && !empty($mp[2])) {
                    update_post_meta($item_id, '_menu_item_classes', [$mp[2]]);
                }
            }
            // Assign to location
            $locations = get_theme_mod('nav_menu_locations', []);
            $locations['primary'] = $primary_menu_id;
            set_theme_mod('nav_menu_locations', $locations);
            $L('Created primary navigation menu');
        }
    }

    // ---- SETTINGS ----
    if (in_array('settings', $items)) {
        // Set homepage
        $home_page = get_page_by_path('home');
        if (!$home_page) {
            // Try to find any page to use as homepage
            $pages = get_posts(['post_type' => 'page', 'posts_per_page' => 1, 'post_name__in' => ['home', 'homepage', 'front-page']]);
            $home_page = $pages[0] ?? null;
        }
        if ($home_page) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $home_page->ID);
            $L('Set static homepage: ' . $home_page->post_title);
        } else {
            // Create a home page if none exists
            $home_id = wp_insert_post([
                'post_title'  => 'Home',
                'post_name'   => 'home',
                'post_status' => 'publish',
                'post_type'   => 'page',
            ]);
            if (!is_wp_error($home_id)) {
                update_option('show_on_front', 'page');
                update_option('page_on_front', $home_id);
                $L('Created and set homepage');
            }
        }

        // Permalink structure
        global $wp_rewrite;
        $wp_rewrite->set_permalink_structure('/%postname%/');
        $wp_rewrite->flush_rules(true);
        $L('Set pretty permalinks');

        // Tagline
        update_option('blogdescription', 'Premium Aluminium, ACP & Glass Solutions — Ontario, Canada');
        $L('Updated site tagline');

        // Theme Mods / Customizer defaults
        $defaults = [
            'mester_phone'           => '+1 (437) 955-7770',
            'mester_email'           => 'info@themester.ca',
            'mester_address'         => 'Ontario, Canada',
            'mester_website'         => 'www.themester.ca',
            'mester_facebook'        => '#',
            'mester_instagram'       => '#',
            'mester_linkedin'        => '#',
            'mester_hero_eyebrow'    => "Ontario's Premium Fabricators",
            'mester_hero_title1'     => 'Aluminium, ACP',
            'mester_hero_title2'     => '& Glass Solutions.',
            'mester_hero_desc'       => 'Commercial and residential fabricators and suppliers delivering precision-built structures that elevate every space.',
            'mester_hero_btn1'       => 'View Our Projects',
            'mester_hero_btn2'       => 'Contact Us',
            'mester_stat1_num'       => '500+',
            'mester_stat1_label'     => 'Projects Completed',
            'mester_stat2_num'       => '15+',
            'mester_stat2_label'     => 'Years Experience',
            'mester_stat3_num'       => '100%',
            'mester_stat3_label'     => 'Code Compliant',
            'mester_why_badge_num'   => '30+',
            'mester_why_badge_label' => 'Year Lifespan',
            'mester_why_title1'      => 'Built to Last.',
            'mester_why_title2'      => ' Built to Impress.',
            'mester_why_desc'        => "Every structure we fabricate is engineered for the Canadian climate and designed to exceed your expectations — without ever needing a coat of paint.",
            'mester_cta_title'       => 'Ready to start your project?',
            'mester_cta_sub'         => 'Request a free measurement and consultation today.',
            'mester_cta_btn'         => 'Request a Free Quote',
        ];
        foreach ($defaults as $key => $val) {
            if (!get_theme_mod($key)) set_theme_mod($key, $val);
        }
        $L('Applied customizer defaults');

        // Flush rewrite rules
        flush_rewrite_rules();
        $L('Rewrite rules flushed');
    }

    // Mark setup done
    update_option('mester_setup_done', true);
    update_option('mester_setup_date', date('F j, Y \a\t g:i a'));

    wp_send_json_success(['log' => $log]);
}
add_action('wp_ajax_mester_run_wizard', 'mester_run_wizard');

// =============================================
// HELPER: SIDELOAD IMAGE
// =============================================
function mester_sideload_image($url, $post_id, $title = '') {
    if (!function_exists('media_handle_sideload')) {
        require_once ABSPATH . 'wp-admin/includes/image.php';
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
    }
    // Only try if external URLs are accessible
    $response = wp_remote_head($url, ['timeout' => 5]);
    if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
        return false;
    }
    $tmp = download_url($url, 30);
    if (is_wp_error($tmp)) return false;
    $file_array = [
        'name'     => sanitize_title($title) . '-' . time() . '.jpg',
        'tmp_name' => $tmp,
    ];
    $id = media_handle_sideload($file_array, $post_id, $title);
    @unlink($tmp);
    return is_wp_error($id) ? false : $id;
}

// =============================================
// PAGE CONTENT DATA
// =============================================
function mester_get_page_data() {
    return [
        'home' => [
            'title'    => 'Home',
            'template' => 'front-page.php',
            'content'  => '',
            'excerpt'  => 'Ontario\'s Premium Aluminium, ACP & Glass Fabricators',
        ],
        'about' => [
            'title'    => 'About Us',
            'template' => 'page-about.php',
            'content'  => '',
            'excerpt'  => 'For over 15 years, The Mester Build Fab has been Ontario\'s trusted name for premium aluminium, ACP and glass fabrication.',
        ],
        'services' => [
            'title'    => 'Services',
            'template' => 'page-services.php',
            'content'  => '',
            'excerpt'  => 'Complete aluminium, ACP and glass fabrication services from measurement to installation.',
        ],
        'portfolio' => [
            'title'    => 'Portfolio',
            'template' => 'page-portfolio.php',
            'content'  => '',
            'excerpt'  => '500+ completed projects across Ontario.',
        ],
        'contact' => [
            'title'    => 'Contact',
            'template' => 'page-contact.php',
            'content'  => '',
            'excerpt'  => 'Get a free quote for your aluminium, ACP, or glass project.',
        ],
        'railings' => [
            'title'    => 'Railings',
            'template' => 'page-service-detail.php',
            'content'  => 'Glass, picket, and privacy railing systems engineered for safety and designed for elegance. We design, fabricate, and install railing systems for decks, balconies, staircases, and commercial properties across Ontario.',
            'excerpt'  => 'Premium glass and aluminium railing systems for residential and commercial properties.',
        ],
        'fencing' => [
            'title'    => 'Fencing',
            'template' => 'page-service-detail.php',
            'content'  => 'Architectural aluminium fencing that\'s more than a boundary — it\'s a statement. Our fencing solutions are engineered for the Ontario climate and designed to look great for decades without painting or staining.',
            'excerpt'  => 'Premium aluminium fencing and privacy screens for residential and commercial properties.',
        ],
        'glass' => [
            'title'    => 'Glass Enclosures',
            'template' => 'page-service-detail.php',
            'content'  => 'Custom glass systems for showers, offices, railings, and architectural features. We supply and install tempered and laminated safety glass systems for residential and commercial applications.',
            'excerpt'  => 'Custom glass enclosures, partitions, and shower systems.',
        ],
    ];
}

// =============================================
// PORTFOLIO DATA
// =============================================
function mester_get_portfolio_data() {
    return [
        [
            'title'       => 'Glass Railing System — Commercial Complex',
            'description' => 'Full-length glass balustrade system installed across four floors of a commercial office complex in Toronto. Tempered 12mm panels with stainless steel spigots.',
            'category'    => 'Commercial',
            'tag'         => 'railings',
            'image'       => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&q=80',
        ],
        [
            'title'       => 'Privacy Fence — Residential Estate',
            'description' => 'Full-perimeter aluminium privacy fence with wood-grain finish. Looks like cedar, requires zero maintenance. Oakville, Ontario.',
            'category'    => 'Residential',
            'tag'         => 'fencing',
            'image'       => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&q=80',
        ],
        [
            'title'       => 'Custom Sunroom — Family Home',
            'description' => 'Fully enclosed glass and aluminium sunroom addition. Triple-track sliding system with integrated screens and drainage.',
            'category'    => 'Residential',
            'tag'         => 'residential',
            'image'       => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=600&q=80',
        ],
        [
            'title'       => 'Entrance Awning — Retail Strip',
            'description' => 'Custom aluminium entrance canopy spanning 24 metres across a multi-unit retail strip. Powder-coated matte black with concealed LED strip lighting.',
            'category'    => 'Commercial',
            'tag'         => 'commercial',
            'image'       => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&q=80',
        ],
        [
            'title'       => 'Glass Partition System — Office Renovation',
            'description' => 'Floor-to-ceiling frameless glass partition system creating private offices within an open-plan commercial space. Magnetic privacy film included.',
            'category'    => 'Commercial',
            'tag'         => 'glass',
            'image'       => 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=600&q=80',
        ],
        [
            'title'       => 'Balcony Railing — Condo Building',
            'description' => 'Aluminium picket railings installed across 48 balconies on a 12-storey condominium in Mississauga. Powder-coated matte black with horizontal bar design.',
            'category'    => 'Residential',
            'tag'         => 'railings',
            'image'       => 'https://images.unsplash.com/photo-1600607687644-c7171b42498f?w=600&q=80',
        ],
        [
            'title'       => 'Aluminium Privacy Screen — Backyard',
            'description' => 'Custom aluminium laser-cut privacy screen installed between two semi-detached homes. Geometric pattern, powder-coated charcoal.',
            'category'    => 'Residential',
            'tag'         => 'fencing',
            'image'       => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=600&q=80',
        ],
        [
            'title'       => 'Commercial Façade — Industrial Building',
            'description' => 'Full aluminium composite cladding system for a 20,000 sq ft industrial facility. Fire-rated panels with hidden fastener system.',
            'category'    => 'Commercial',
            'tag'         => 'commercial',
            'image'       => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=600&q=80',
        ],
        [
            'title'       => 'Porch Cover — Residential Bungalow',
            'description' => 'Insulated aluminium porch cover with concealed gutters and downspouts. Polycarbonate roof panels allow natural light while blocking UV.',
            'category'    => 'Residential',
            'tag'         => 'residential',
            'image'       => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=600&q=80',
        ],
    ];
}
