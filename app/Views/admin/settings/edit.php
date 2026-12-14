<?php require dirname(dirname(__DIR__)) . '/partials/errors.php'; ?>

<?php
$settingsTabs = [
    'general' => ['label' => 'General', 'icon' => 'fa-solid fa-gear'],
    'appearance' => ['label' => 'Appearance', 'icon' => 'fa-solid fa-palette'],
    'homepage' => ['label' => 'Homepage', 'icon' => 'fa-solid fa-house'],
    'banners' => ['label' => 'Page Banners', 'icon' => 'fa-regular fa-image'],
    'jobs' => ['label' => 'Jobs', 'icon' => 'fa-solid fa-briefcase'],
    'give_back' => ['label' => 'Give Back', 'icon' => 'fa-solid fa-hand-holding-heart'],
];
?>

<form method="POST" action="<?= e(url('admin/settings')) ?>" enctype="multipart/form-data" class="max-w-3xl">
  <?= csrf_field() ?>

  <div class="card p-4 flex items-center gap-3 !bg-sky-50 !border-sky-100 mb-6">
    <i class="fa-solid fa-circle-info text-sky-500"></i>
    <p class="text-xs text-sky-700">Email theme, delivery rate, broadcast BCC, the outbound queue, and the SMTP connection now live on the <a href="<?= e(url('admin/emails')) ?>" class="font-semibold underline">Emails</a> page.</p>
  </div>

  <div class="card !rounded-xl !p-2 flex flex-nowrap items-center gap-1 overflow-x-auto overflow-y-hidden mb-6">
    <?php foreach ($settingsTabs as $key => $meta): ?>
      <button type="button" class="settings-tab-link flex items-center gap-2 px-4 py-3 text-sm font-semibold whitespace-nowrap border-b-2 -mb-px <?= $key === 'general' ? 'text-gold border-gold' : 'text-slate-600 border-transparent hover:text-primary-navy' ?>" data-tab="<?= e($key) ?>">
        <i class="<?= e($meta['icon']) ?>"></i> <?= e($meta['label']) ?>
      </button>
    <?php endforeach; ?>
  </div>

  <div class="settings-tab-panel space-y-8" data-panel="general">
  <div class="card p-6">
    <h3 class="section-title text-xs mb-4">General</h3>
    <div class="space-y-4">
      <div>
        <label class="form-label" for="site_name">Site Name</label>
        <input type="text" id="site_name" name="site_name" class="form-input" value="<?= e($settings['site_name'] ?? '') ?>">
      </div>
      <div>
        <label class="form-label" for="giving_contact_email">Giving / Donations Contact Email</label>
        <input type="email" id="giving_contact_email" name="giving_contact_email" class="form-input" value="<?= e($settings['giving_contact_email'] ?? '') ?>">
      </div>
      <div>
        <label class="form-label">Site Logo</label>
        <img src="<?= e($settings['site_logo'] ?? asset('uploads/branding/rbs-logo.png')) ?>" alt="" class="w-9 h-9 object-contain rounded border border-slate-200 mb-2 bg-white p-1">
        <input type="file" name="site_logo" accept=".png,.jpg,.jpeg,.webp" class="text-sm block">
        <p class="text-xs text-slate-400 mt-1">Shown next to the site name in the header, on both desktop and mobile. Square image works best.</p>
      </div>
      <div>
        <label class="form-label">Favicon</label>
        <?php if (!empty($settings['site_favicon'])): ?>
          <img src="<?= e($settings['site_favicon']) ?>" alt="" class="w-8 h-8 object-contain rounded border border-slate-200 mb-2 bg-white p-1">
        <?php endif; ?>
        <input type="file" name="favicon" accept=".png,.jpg,.jpeg,.webp" class="text-sm block">
        <p class="text-xs text-slate-400 mt-1">Small square image (e.g. 32&times;32 or 64&times;64 PNG) shown in the browser tab.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="form-label" for="header_height">Navigation Bar Height (px)</label>
          <input type="number" id="header_height" name="header_height" min="48" max="120" step="1" class="form-input" value="<?= e($settings['header_height'] ?? '64') ?>">
          <p class="text-xs text-slate-400 mt-1">Height of the top navigation bar. Default 64px.</p>
        </div>
        <div>
          <label class="form-label" for="dropdown_offset">Dropdown Menu Vertical Offset (px)</label>
          <input type="number" id="dropdown_offset" name="dropdown_offset" min="-20" max="40" step="1" class="form-input" value="<?= e($settings['dropdown_offset'] ?? '4') ?>">
          <p class="text-xs text-slate-400 mt-1">Gap between the nav bar and its dropdown menus. Use a negative value to pull dropdowns upward, closer to the bar.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Terminology</h3>
    <p class="text-xs text-slate-400 mb-4">What this site calls its members. Used throughout the menus, buttons, and pages wherever the site refers to them (e.g. "Alumni Network", "Register Alumni"). Display text only &mdash; it does not change any URL, role, or stored data.</p>
    <div class="mb-4">
      <label class="form-label" for="portal_name">Portal Brand Name</label>
      <input type="text" id="portal_name" name="portal_name" class="form-input" placeholder="Alumni Portal" value="<?= e($settings['portal_name'] ?? 'Alumni Portal') ?>">
      <p class="text-xs text-slate-400 mt-1">The portal's own name, e.g. shown under the logo and on the admin sign-in page. Change it to "Career Service Portal" or anything else &mdash; display text only, same as the terms below.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="form-label" for="member_term_singular">Singular Term</label>
        <input type="text" id="member_term_singular" name="member_term_singular" class="form-input" placeholder="Alumnus" value="<?= e($settings['member_term_singular'] ?? 'Alumnus') ?>">
        <p class="text-xs text-slate-400 mt-1">E.g. "Student" &mdash; used in phrases like "this alumnus".</p>
      </div>
      <div>
        <label class="form-label" for="member_term_plural">Plural Term</label>
        <input type="text" id="member_term_plural" name="member_term_plural" class="form-input" placeholder="Alumni" value="<?= e($settings['member_term_plural'] ?? 'Alumni') ?>">
        <p class="text-xs text-slate-400 mt-1">E.g. "Students" &mdash; used in phrases like "Register Alumni", "Alumni Network".</p>
      </div>
    </div>
    <div class="mt-4 pt-4 border-t border-slate-100">
      <label class="form-label" for="register_heading">Registration Page Heading</label>
      <input type="text" id="register_heading" name="register_heading" class="form-input" placeholder="Join the <?= e(term_plural()) ?> Network" value="<?= e($settings['register_heading'] ?? '') ?>">
      <p class="text-xs text-slate-400 mt-1">Shown at the top of the sign-up page. Leave blank to use "Join the <?= e(term_plural()) ?> Network" automatically (based on the Plural Term above).</p>
    </div>
  </div>

  </div>

  <?php $themeMode = ($settings['theme_mode'] ?? 'unified') === 'custom' ? 'custom' : 'unified'; ?>
  <div class="settings-tab-panel space-y-8 hidden" data-panel="appearance">
  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Theme Colors</h3>
    <p class="text-xs text-slate-400 mb-4">Controls the brand accent color used for the navigation menu, buttons &amp; links, and the alumni map.</p>

    <div class="space-y-2 mb-5">
      <label class="flex items-start gap-2">
        <input type="radio" name="theme_mode" value="unified" id="theme_mode_unified" <?= $themeMode === 'unified' ? 'checked' : '' ?> class="mt-1 text-gold focus:ring-gold" data-theme-mode-toggle>
        <span>
          <span class="block text-sm font-semibold text-primary-navy">One color for everything (recommended)</span>
          <span class="block text-xs text-slate-500">A single accent color drives the menu, buttons, links and the map.</span>
        </span>
      </label>
      <label class="flex items-start gap-2">
        <input type="radio" name="theme_mode" value="custom" id="theme_mode_custom" <?= $themeMode === 'custom' ? 'checked' : '' ?> class="mt-1 text-gold focus:ring-gold" data-theme-mode-toggle>
        <span>
          <span class="block text-sm font-semibold text-primary-navy">Customize each area separately</span>
          <span class="block text-xs text-slate-500">Pick a different color for the menu, buttons &amp; links, and the map.</span>
        </span>
      </label>
    </div>

    <div id="theme-unified-fields" class="<?= $themeMode === 'custom' ? 'hidden' : '' ?>">
      <label class="form-label" for="theme_accent_color">Accent Color</label>
      <div class="flex items-center gap-3">
        <input type="color" id="theme_accent_color" name="theme_accent_color" class="w-14 h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['theme_accent_color'] ?? '#d49326') ?>">
        <span class="text-xs text-slate-400">Used everywhere: menu badges &amp; hovers, buttons, links, active states and the alumni map.</span>
      </div>
    </div>

    <div id="theme-custom-fields" class="space-y-4 <?= $themeMode === 'custom' ? '' : 'hidden' ?>">
      <div>
        <label class="form-label" for="theme_button_color">Buttons &amp; Links Color</label>
        <div class="flex items-center gap-3">
          <input type="color" id="theme_button_color" name="theme_button_color" class="w-14 h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['theme_button_color'] ?? '#d49326') ?>">
          <span class="text-xs text-slate-400">Buttons, CTAs, badges, active-page underlines and hover highlights.</span>
        </div>
      </div>
      <div>
        <label class="form-label" for="menu_accent_color">Navigation Menu Accent Color</label>
        <div class="flex items-center gap-3">
          <input type="color" id="menu_accent_color" name="menu_accent_color" class="w-14 h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['menu_accent_color'] ?? '#d49326') ?>">
          <span class="text-xs text-slate-400">Icon badges and hover states across the mega-menus.</span>
        </div>
      </div>
      <div>
        <label class="form-label" for="theme_map_color">Alumni Map Color</label>
        <div class="flex items-center gap-3">
          <input type="color" id="theme_map_color" name="theme_map_color" class="w-14 h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['theme_map_color'] ?? '#d49326') ?>">
          <span class="text-xs text-slate-400">The "By Country" directory world map.</span>
        </div>
      </div>
    </div>

    <script>
      (function () {
        var unifiedFields = document.getElementById('theme-unified-fields');
        var customFields = document.getElementById('theme-custom-fields');
        document.querySelectorAll('[data-theme-mode-toggle]').forEach(function (radio) {
          radio.addEventListener('change', function () {
            var isCustom = document.getElementById('theme_mode_custom').checked;
            unifiedFields.classList.toggle('hidden', isCustom);
            customFields.classList.toggle('hidden', !isCustom);
          });
        });
      })();
    </script>
  </div>

  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Typography</h3>
    <p class="text-xs text-slate-400 mb-4">Font and base text size, set separately for desktop and mobile.</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-wide mb-3">Desktop</h4>
        <div class="space-y-3">
          <div>
            <label class="form-label" for="font_family_desktop">Font</label>
            <select id="font_family_desktop" name="font_family_desktop" class="form-input">
              <?php foreach ($availableFonts as $font): ?>
                <option value="<?= e($font) ?>" <?= ($settings['font_family_desktop'] ?? 'Inter') === $font ? 'selected' : '' ?>><?= e($font) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="form-label" for="font_size_desktop">Base Font Size (px)</label>
            <input type="number" id="font_size_desktop" name="font_size_desktop" min="12" max="20" class="form-input" value="<?= e($settings['font_size_desktop'] ?? '16') ?>">
          </div>
        </div>
      </div>
      <div>
        <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-wide mb-3">Mobile</h4>
        <div class="space-y-3">
          <div>
            <label class="form-label" for="font_family_mobile">Font</label>
            <select id="font_family_mobile" name="font_family_mobile" class="form-input">
              <?php foreach ($availableFonts as $font): ?>
                <option value="<?= e($font) ?>" <?= ($settings['font_family_mobile'] ?? 'Inter') === $font ? 'selected' : '' ?>><?= e($font) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="form-label" for="font_size_mobile">Base Font Size (px)</label>
            <input type="number" id="font_size_mobile" name="font_size_mobile" min="12" max="20" class="form-input" value="<?= e($settings['font_size_mobile'] ?? '15') ?>">
          </div>
        </div>
      </div>
    </div>
    <p class="text-xs text-slate-400 mt-4">Applies below the 1024px breakpoint (mobile) vs at/above it (desktop) — the same breakpoint where the layout itself switches to the mobile menu.</p>
  </div>

  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Header Bar Colors</h3>
    <p class="text-xs text-slate-400 mb-4">Background and text color of the top navigation bar, set separately for desktop and mobile.</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-wide mb-3">Desktop</h4>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label" for="header_bg_desktop">Background</label>
            <input type="color" id="header_bg_desktop" name="header_bg_desktop" class="w-full h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['header_bg_desktop'] ?? '#091a2e') ?>">
          </div>
          <div>
            <label class="form-label" for="header_text_desktop">Text</label>
            <input type="color" id="header_text_desktop" name="header_text_desktop" class="w-full h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['header_text_desktop'] ?? '#ffffff') ?>">
          </div>
        </div>
      </div>
      <div>
        <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-wide mb-3">Mobile</h4>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label" for="header_bg_mobile">Background</label>
            <input type="color" id="header_bg_mobile" name="header_bg_mobile" class="w-full h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['header_bg_mobile'] ?? '#ffffff') ?>">
          </div>
          <div>
            <label class="form-label" for="header_text_mobile">Text</label>
            <input type="color" id="header_text_mobile" name="header_text_mobile" class="w-full h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['header_text_mobile'] ?? '#091a2e') ?>">
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Menu Colors</h3>
    <p class="text-xs text-slate-400 mb-4">Background and item text color of the desktop dropdown menus and the mobile menu drawer.</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-wide mb-3">Desktop (dropdown menus)</h4>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label" for="menu_panel_bg_desktop">Background</label>
            <input type="color" id="menu_panel_bg_desktop" name="menu_panel_bg_desktop" class="w-full h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['menu_panel_bg_desktop'] ?? '#ffffff') ?>">
          </div>
          <div>
            <label class="form-label" for="menu_item_text_desktop">Item Text</label>
            <input type="color" id="menu_item_text_desktop" name="menu_item_text_desktop" class="w-full h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['menu_item_text_desktop'] ?? '#091a2e') ?>">
          </div>
        </div>
      </div>
      <div>
        <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-wide mb-3">Mobile (menu drawer)</h4>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label" for="menu_panel_bg_mobile">Background</label>
            <input type="color" id="menu_panel_bg_mobile" name="menu_panel_bg_mobile" class="w-full h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['menu_panel_bg_mobile'] ?? '#091a2e') ?>">
          </div>
          <div>
            <label class="form-label" for="menu_item_text_mobile">Item Text</label>
            <input type="color" id="menu_item_text_mobile" name="menu_item_text_mobile" class="w-full h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['menu_item_text_mobile'] ?? '#ffffff') ?>">
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>

  <div class="settings-tab-panel space-y-8 hidden" data-panel="jobs">
  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Alumni Job Postings</h3>
    <p class="text-xs text-slate-400 mb-4">Controls what happens when an alumnus submits a job through "Post a Job" on the public site.</p>
    <div class="space-y-2">
      <label class="flex items-start gap-2">
        <input type="radio" name="job_posting_mode" value="approval" <?= ($settings['job_posting_mode'] ?? 'approval') === 'approval' ? 'checked' : '' ?> class="mt-1 text-gold focus:ring-gold">
        <span>
          <span class="block text-sm font-semibold text-primary-navy">Require admin approval (recommended)</span>
          <span class="block text-xs text-slate-500">Alumni-submitted jobs are held for review and only go live once an admin approves them.</span>
        </span>
      </label>
      <label class="flex items-start gap-2">
        <input type="radio" name="job_posting_mode" value="direct" <?= ($settings['job_posting_mode'] ?? '') === 'direct' ? 'checked' : '' ?> class="mt-1 text-gold focus:ring-gold">
        <span>
          <span class="block text-sm font-semibold text-primary-navy">Publish immediately</span>
          <span class="block text-xs text-slate-500">Alumni-submitted jobs go live right away without review.</span>
        </span>
      </label>
    </div>
    <div class="mt-4 pt-4 border-t border-slate-100">
      <label class="form-label">Company Logo Size</label>
      <p class="text-xs text-slate-400 mb-2">The exact pixel dimensions required for a company logo uploaded on a job post. Shown to posters on the upload area, and enforced instantly &mdash; an image of any other size is rejected.</p>
      <div class="flex items-end gap-3 max-w-xs">
        <div>
          <label class="form-label" for="company_logo_width">Width (px)</label>
          <input type="number" id="company_logo_width" name="company_logo_width" min="50" max="1000" step="1" class="form-input" value="<?= e($settings['company_logo_width'] ?? '200') ?>">
        </div>
        <span class="text-slate-400 pb-2.5">&times;</span>
        <div>
          <label class="form-label" for="company_logo_height">Height (px)</label>
          <input type="number" id="company_logo_height" name="company_logo_height" min="50" max="1000" step="1" class="form-input" value="<?= e($settings['company_logo_height'] ?? '200') ?>">
        </div>
      </div>
    </div>
    <div class="mt-4 pt-4 border-t border-slate-100">
      <label class="form-label">Job Board Banner Image</label>
      <p class="text-xs text-slate-400 mb-2">Background photo behind the "Job Board" hero on the Careers page. Upload a file or paste an image URL — uploading a file takes priority.</p>
      <?php if (!empty($settings['jobs_banner_image'])): ?>
        <img src="<?= e($settings['jobs_banner_image']) ?>" alt="" class="w-full max-w-xs h-24 object-cover rounded border border-slate-200 mb-2">
      <?php endif; ?>
      <input type="file" name="jobs_banner_image" accept=".jpg,.jpeg,.png,.webp" class="text-sm block mb-2">
      <input type="url" name="jobs_banner_image_url" placeholder="...or paste an image URL" class="form-input">
      <div class="mt-3 max-w-[160px]">
        <label class="form-label" for="jobs_banner_height">Banner Height (px)</label>
        <input type="number" id="jobs_banner_height" name="jobs_banner_height" min="120" max="500" step="10" class="form-input" value="<?= e($settings['jobs_banner_height'] ?? '220') ?>">
      </div>
    </div>
    <div class="mt-4 pt-4 border-t border-slate-100">
      <label class="form-label">"Explore Career Opportunities" Sidebar Image</label>
      <p class="text-xs text-slate-400 mb-2">Background photo for the "Explore Career Opportunities" card in the Job Board sidebar. Upload a file or paste an image URL — uploading a file takes priority.</p>
      <?php if (!empty($settings['jobs_explore_image'])): ?>
        <img src="<?= e($settings['jobs_explore_image']) ?>" alt="" class="w-full max-w-xs h-24 object-cover rounded border border-slate-200 mb-2">
      <?php endif; ?>
      <input type="file" name="jobs_explore_image" accept=".jpg,.jpeg,.png,.webp" class="text-sm block mb-2">
      <input type="url" name="jobs_explore_image_url" placeholder="...or paste an image URL" class="form-input">
    </div>
  </div>
  </div>

  <div class="settings-tab-panel space-y-8 hidden" data-panel="banners">
  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Alumni Profile Banner</h3>
    <p class="text-xs text-slate-400 mb-4">Background photo shown behind the header on each alumni's profile page.</p>
    <div>
      <label class="form-label">Profile Page Banner Image</label>
      <p class="text-xs text-slate-400 mb-2">Upload a file or paste an image URL — uploading a file takes priority. Leave blank to use the default plain background.</p>
      <?php if (!empty($settings['profile_hero_background'])): ?>
        <img src="<?= e($settings['profile_hero_background']) ?>" alt="" class="w-full max-w-xs h-24 object-cover rounded border border-slate-200 mb-2">
      <?php endif; ?>
      <input type="file" name="profile_hero_background" accept=".jpg,.jpeg,.png,.webp" class="text-sm block mb-2">
      <input type="url" name="profile_hero_background_url" placeholder="...or paste an image URL" class="form-input">
      <div class="mt-3 max-w-[160px]">
        <label class="form-label" for="profile_hero_height">Banner Height (px)</label>
        <input type="number" id="profile_hero_height" name="profile_hero_height" min="120" max="500" step="10" class="form-input" value="<?= e($settings['profile_hero_height'] ?? '200') ?>">
      </div>
    </div>

    <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label class="form-label" for="profile_hero_gradient_color">Overlay Color</label>
        <input type="color" id="profile_hero_gradient_color" name="profile_hero_gradient_color" class="w-full h-10 rounded border border-slate-300 cursor-pointer" value="<?= e($settings['profile_hero_gradient_color'] ?? '#ffffff') ?>">
      </div>
      <div>
        <label class="form-label" for="profile_hero_gradient_transparent_zone">Gradient Movement <span id="profile_hero_gradient_transparent_zone_out" class="text-slate-400 font-normal"></span></label>
        <input type="range" id="profile_hero_gradient_transparent_zone" name="profile_hero_gradient_transparent_zone" min="0" max="100" step="5" value="<?= e($settings['profile_hero_gradient_transparent_zone'] ?? '0') ?>" class="w-full accent-gold" oninput="document.getElementById('profile_hero_gradient_transparent_zone_out').textContent = this.value + '%'">
        <p class="text-[0.68rem] text-slate-400 mt-1">Percentage of the banner, from the left, left fully transparent (pure photo) before the overlay starts. E.g. 10% = the left 10% stays untouched.</p>
      </div>
      <div>
        <label class="form-label" for="profile_hero_gradient_intensity">Gradient Strength <span id="profile_hero_gradient_intensity_out" class="text-slate-400 font-normal"></span></label>
        <input type="range" id="profile_hero_gradient_intensity" name="profile_hero_gradient_intensity" min="0" max="100" step="5" value="<?= e($settings['profile_hero_gradient_intensity'] ?? '70') ?>" class="w-full accent-gold" oninput="document.getElementById('profile_hero_gradient_intensity_out').textContent = this.value + '%'">
        <p class="text-[0.68rem] text-slate-400 mt-1">How strong the overlay color gets by the right edge of the banner, after it starts fading in.</p>
      </div>
    </div>
    <script>
      document.getElementById('profile_hero_gradient_transparent_zone_out').textContent = document.getElementById('profile_hero_gradient_transparent_zone').value + '%';
      document.getElementById('profile_hero_gradient_intensity_out').textContent = document.getElementById('profile_hero_gradient_intensity').value + '%';
    </script>

    <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="form-label" for="profile_hero_tagline_title">Banner Tagline Title</label>
        <div class="flex gap-2">
          <input type="text" id="profile_hero_tagline_title" name="profile_hero_tagline_title" class="form-input flex-1" value="<?= e($settings['profile_hero_tagline_title'] ?? 'RBS Alumni') ?>">
          <input type="color" name="profile_hero_tagline_title_color" class="w-12 h-10 rounded border border-slate-300 cursor-pointer flex-shrink-0" value="<?= e($settings['profile_hero_tagline_title_color'] ?? '#000000') ?>">
        </div>
      </div>
      <div>
        <label class="form-label" for="profile_hero_tagline_subtitle">Banner Tagline Subtitle</label>
        <div class="flex gap-2">
          <textarea id="profile_hero_tagline_subtitle" name="profile_hero_tagline_subtitle" rows="2" class="form-textarea flex-1"><?= e($settings['profile_hero_tagline_subtitle'] ?? "A global network\nof changemakers") ?></textarea>
          <input type="color" name="profile_hero_tagline_subtitle_color" class="w-12 h-10 rounded border border-slate-300 cursor-pointer flex-shrink-0" value="<?= e($settings['profile_hero_tagline_subtitle_color'] ?? '#000000') ?>">
        </div>
        <p class="text-xs text-slate-400 mt-1">Shown on the right side of every alumni profile banner (only when a banner image is set), vertically centered. Line breaks are kept as typed.</p>
      </div>
    </div>
  </div>

  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Submit an Article Banner</h3>
    <p class="text-xs text-slate-400 mb-4">Background photo behind the "Submit an Article" page header in the Knowledge Hub.</p>
    <label class="flex items-start gap-2 mb-4 pb-4 border-b border-slate-100">
      <input type="checkbox" name="knowledge_banner_visible" value="1" <?= ($settings['knowledge_banner_visible'] ?? '0') === '1' ? 'checked' : '' ?> class="mt-1 rounded border-slate-300 text-gold focus:ring-gold">
      <span>
        <span class="block text-sm font-semibold text-primary-navy">Show this banner</span>
        <span class="block text-xs text-slate-500">Off by default. When off, the Submit an Article page header is just plain text with no photo.</span>
      </span>
    </label>
    <div>
      <label class="form-label">Banner Image</label>
      <p class="text-xs text-slate-400 mb-2">Upload a file or paste an image URL — uploading a file takes priority.</p>
      <?php if (!empty($settings['knowledge_banner_image'])): ?>
        <img src="<?= e($settings['knowledge_banner_image']) ?>" alt="" class="w-full max-w-xs h-24 object-cover rounded border border-slate-200 mb-2">
      <?php endif; ?>
      <input type="file" name="knowledge_banner_image" accept=".jpg,.jpeg,.png,.webp" class="text-sm block mb-2">
      <input type="url" name="knowledge_banner_image_url" placeholder="...or paste an image URL" class="form-input">
      <div class="mt-3 max-w-[160px]">
        <label class="form-label" for="knowledge_banner_height">Banner Height (px)</label>
        <input type="number" id="knowledge_banner_height" name="knowledge_banner_height" min="120" max="500" step="10" class="form-input" value="<?= e($settings['knowledge_banner_height'] ?? '220') ?>">
      </div>
    </div>
  </div>
  </div>

  <div class="settings-tab-panel space-y-8 hidden" data-panel="homepage">
  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Homepage Display Counts</h3>
    <p class="text-xs text-slate-400 mb-4">How many items to show in each homepage section.</p>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="form-label" for="home_news_count">News Items</label>
        <input type="number" id="home_news_count" name="home_news_count" min="1" max="12" class="form-input" value="<?= e($settings['home_news_count'] ?? '4') ?>">
      </div>
      <div>
        <label class="form-label" for="home_jobs_count">Job Listings</label>
        <input type="number" id="home_jobs_count" name="home_jobs_count" min="1" max="12" class="form-input" value="<?= e($settings['home_jobs_count'] ?? '3') ?>">
      </div>
      <div>
        <label class="form-label" for="home_events_count">Upcoming Events</label>
        <input type="number" id="home_events_count" name="home_events_count" min="1" max="12" class="form-input" value="<?= e($settings['home_events_count'] ?? '3') ?>">
      </div>
    </div>
    <div class="mt-4">
      <label class="form-label" for="home_jobs_mode">Homepage Jobs Section Shows</label>
      <select id="home_jobs_mode" name="home_jobs_mode" class="form-input max-w-xs">
        <option value="latest" <?= ($settings['home_jobs_mode'] ?? 'latest') === 'latest' ? 'selected' : '' ?>>Latest Jobs</option>
        <option value="featured" <?= ($settings['home_jobs_mode'] ?? 'latest') === 'featured' ? 'selected' : '' ?>>Featured Jobs Only</option>
      </select>
      <p class="text-xs text-slate-400 mt-1">"Featured Jobs Only" shows nothing in that section until a job is marked featured.</p>
    </div>
  </div>

  <div class="card p-6">
    <div class="flex items-center justify-between mb-1">
      <h3 class="section-title text-xs">Hero Section Behavior</h3>
      <a href="<?= e(url('admin/hero-slides')) ?>" class="text-xs font-semibold text-gold hover:underline">Manage Hero Slides &rarr;</a>
    </div>
    <p class="text-xs text-slate-400 mb-4">Controls the size and slideshow motion of the homepage hero. Slide content, per-slide buttons, and text alignment are managed on the Hero Slides page.</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
      <div>
        <label class="form-label" for="hero_height_desktop">Height — Desktop (px)</label>
        <input type="number" id="hero_height_desktop" name="hero_height_desktop" min="300" max="900" step="10" class="form-input" value="<?= e($settings['hero_height_desktop'] ?? $settings['hero_height'] ?? '480') ?>">
        <p class="text-xs text-slate-400 mt-1">Between 300 and 900.</p>
      </div>
      <div>
        <label class="form-label" for="hero_height_mobile">Height — Mobile (px)</label>
        <input type="number" id="hero_height_mobile" name="hero_height_mobile" min="300" max="900" step="10" class="form-input" value="<?= e($settings['hero_height_mobile'] ?? $settings['hero_height'] ?? '380') ?>">
        <p class="text-xs text-slate-400 mt-1">Between 300 and 900.</p>
      </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
      <div>
        <label class="form-label" for="hero_interval">Time Between Slides (seconds)</label>
        <input type="number" id="hero_interval" name="hero_interval" min="3" max="20" class="form-input" value="<?= e($settings['hero_interval'] ?? '6') ?>">
        <p class="text-xs text-slate-400 mt-1">Between 3 and 20. Also controls the auto-advance speed of the News & Blog carousel on mobile.</p>
      </div>
      <div>
        <label class="form-label" for="hero_transition">Transition Style</label>
        <select id="hero_transition" name="hero_transition" class="form-input">
          <?php
          $transitionLabels = [
              'fade' => 'Fade',
              'slide' => 'Slide (horizontal)',
              'slide-vertical' => 'Slide (vertical)',
              'zoom' => 'Zoom (Ken Burns)',
              'flip' => 'Flip',
              'wipe' => 'Wipe',
          ];
          $currentTransition = $settings['hero_transition'] ?? 'fade';
          ?>
          <?php foreach ($transitionLabels as $value => $label): ?>
            <option value="<?= e($value) ?>" <?= $currentTransition === $value ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="pt-4 border-t border-slate-100">
      <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-wide mb-1">CTA Button Position</h4>
      <p class="text-xs text-slate-400 mb-3">On mobile the buttons are always full-width, stacked (for a comfortable tap target), so only their vertical position is configurable there. On desktop they're a compact side-by-side pair you can place anywhere. Note: a "Bottom" position may overlap the slide navigation dots.</p>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <h5 class="text-xs font-extrabold text-slate-500 uppercase tracking-wide mb-2">Desktop</h5>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="form-label" for="hero_btn_h_align_desktop">Horizontal</label>
              <select id="hero_btn_h_align_desktop" name="hero_btn_h_align_desktop" class="form-input">
                <?php foreach (['left' => 'Left', 'center' => 'Center', 'right' => 'Right'] as $value => $label): ?>
                  <option value="<?= e($value) ?>" <?= ($settings['hero_btn_h_align_desktop'] ?? 'left') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="form-label" for="hero_btn_v_align_desktop">Vertical</label>
              <select id="hero_btn_v_align_desktop" name="hero_btn_v_align_desktop" class="form-input">
                <?php foreach (['top' => 'Top', 'center' => 'Center', 'bottom' => 'Bottom'] as $value => $label): ?>
                  <option value="<?= e($value) ?>" <?= ($settings['hero_btn_v_align_desktop'] ?? 'bottom') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
        <div>
          <h5 class="text-xs font-extrabold text-slate-500 uppercase tracking-wide mb-2">Mobile</h5>
          <div class="max-w-[calc(50%-0.5rem)]">
            <label class="form-label" for="hero_btn_v_align_mobile">Vertical</label>
            <select id="hero_btn_v_align_mobile" name="hero_btn_v_align_mobile" class="form-input">
              <?php foreach (['top' => 'Top', 'center' => 'Center', 'bottom' => 'Bottom'] as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($settings['hero_btn_v_align_mobile'] ?? 'bottom') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Mentorship CTA Banner</h3>
    <p class="text-xs text-slate-400 mb-4">Shown at the bottom of the "Upcoming Events" column on the homepage.</p>
    <div class="space-y-4">
      <div>
        <label class="form-label" for="cta_title">CTA Heading</label>
        <input type="text" id="cta_title" name="cta_title" class="form-input" placeholder="e.g. Become a Mentor" value="<?= e($settings['cta_title'] ?? '') ?>">
      </div>
      <div>
        <label class="form-label" for="cta_subtitle">CTA Description</label>
        <input type="text" id="cta_subtitle" name="cta_subtitle" class="form-input" placeholder="e.g. Share your experience. Inspire the next generation." value="<?= e($settings['cta_subtitle'] ?? '') ?>">
      </div>
    </div>
  </div>

  <div class="card p-6">
    <h3 class="section-title text-xs mb-4">Footer Metrics Bar</h3>
    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="form-label" for="metric_alumni">Alumni Worldwide</label>
        <input type="text" id="metric_alumni" name="metric_alumni" class="form-input" value="<?= e($settings['metric_alumni'] ?? '') ?>">
      </div>
      <div>
        <label class="form-label" for="metric_countries">Countries Represented</label>
        <input type="text" id="metric_countries" name="metric_countries" class="form-input" value="<?= e($settings['metric_countries'] ?? '') ?>">
      </div>
      <div>
        <label class="form-label" for="metric_jobs">Active Job Opportunities</label>
        <input type="text" id="metric_jobs" name="metric_jobs" class="form-input" value="<?= e($settings['metric_jobs'] ?? '') ?>">
      </div>
      <div>
        <label class="form-label" for="metric_connections">Alumni Connections Made</label>
        <input type="text" id="metric_connections" name="metric_connections" class="form-input" value="<?= e($settings['metric_connections'] ?? '') ?>">
      </div>
      <div>
        <label class="form-label" for="metric_events">Events per Year</label>
        <input type="text" id="metric_events" name="metric_events" class="form-input" value="<?= e($settings['metric_events'] ?? '') ?>">
      </div>
    </div>
  </div>
  </div>

  <div class="settings-tab-panel space-y-8 hidden" data-panel="give_back">
  <div class="card p-6">
    <h3 class="section-title text-xs mb-1">Give Back — Recent Impact</h3>
    <p class="text-xs text-slate-400 mb-4">Shown in the "Recent Impact" card on the Give Back menu.</p>
    <div class="grid grid-cols-3 gap-4">
      <div>
        <label class="form-label" for="metric_scholarships">Scholarships Awarded</label>
        <input type="text" id="metric_scholarships" name="metric_scholarships" class="form-input" value="<?= e($settings['metric_scholarships'] ?? '') ?>">
      </div>
      <div>
        <label class="form-label" for="metric_mentors_engaged">Mentors Engaged</label>
        <input type="text" id="metric_mentors_engaged" name="metric_mentors_engaged" class="form-input" value="<?= e($settings['metric_mentors_engaged'] ?? '') ?>">
      </div>
      <div>
        <label class="form-label" for="metric_projects_funded">Projects Funded</label>
        <input type="text" id="metric_projects_funded" name="metric_projects_funded" class="form-input" value="<?= e($settings['metric_projects_funded'] ?? '') ?>">
      </div>
    </div>
  </div>
  </div>

  <button type="submit" class="btn-gold mt-8">Save Settings</button>
</form>

<script>
  (function () {
    var tabLinks = document.querySelectorAll('.settings-tab-link');
    var panels = document.querySelectorAll('.settings-tab-panel');

    tabLinks.forEach(function (btn) {
      btn.addEventListener('click', function () {
        tabLinks.forEach(function (b) {
          var isActive = b === btn;
          b.classList.toggle('text-gold', isActive);
          b.classList.toggle('border-gold', isActive);
          b.classList.toggle('text-slate-600', !isActive);
          b.classList.toggle('border-transparent', !isActive);
        });
        panels.forEach(function (panel) {
          panel.classList.toggle('hidden', panel.dataset.panel !== btn.dataset.tab);
        });
      });
    });
  })();
</script>
