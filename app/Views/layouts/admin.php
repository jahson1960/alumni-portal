<?php
use App\Core\Auth;
use App\Models\Setting;

$pageTitle = $title ?? 'Admin Panel';
$siteFavicon = Setting::get('site_favicon', '');
$activeNav = $activeNav ?? '';
$adminUser = Auth::user();

$navItems = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'fa-gauge', 'href' => url('admin/dashboard')],
    'analytics' => ['label' => 'Analytics', 'icon' => 'fa-chart-line', 'href' => url('admin/analytics')],
    'settings' => ['label' => 'Site Settings', 'icon' => 'fa-sliders', 'href' => url('admin/settings')],
    'page_visibility' => ['label' => 'Page Visibility', 'icon' => 'fa-eye', 'href' => url('admin/page-visibility')],
    'hero_slides' => ['label' => 'Hero Slides', 'icon' => 'fa-images', 'href' => url('admin/hero-slides')],
    'news' => ['label' => 'News & Blog', 'icon' => 'fa-newspaper', 'href' => url('admin/news'), 'matches' => ['news', 'news_categories']],
    'jobs' => ['label' => 'Jobs', 'icon' => 'fa-briefcase', 'href' => url('admin/jobs'), 'matches' => ['jobs', 'job_categories']],
    'companies' => ['label' => 'Companies', 'icon' => 'fa-building', 'href' => url('admin/companies')],
    'events' => ['label' => 'Events', 'icon' => 'fa-calendar-days', 'href' => url('admin/events')],
    'resources' => ['label' => 'Resources', 'icon' => 'fa-folder-open', 'href' => url('admin/resources')],
    'mentorship_areas' => ['label' => 'Mentorship Areas', 'icon' => 'fa-people-arrows', 'href' => url('admin/mentorship-areas')],
    'programs' => ['label' => 'Programs', 'icon' => 'fa-graduation-cap', 'href' => url('admin/programs')],
    'cohorts' => ['label' => 'Cohorts', 'icon' => 'fa-layer-group', 'href' => url('admin/cohorts')],
    'articles' => ['label' => 'Article Review', 'icon' => 'fa-book', 'href' => url('admin/articles')],
    'giving' => ['label' => 'Giving & Donations', 'icon' => 'fa-hand-holding-heart', 'href' => url('admin/campaigns'), 'matches' => ['campaigns', 'donation_methods', 'donation_confirmations', 'giving_causes']],
    'benefits' => ['label' => 'Benefits', 'icon' => 'fa-gift', 'href' => url('admin/benefits')],
    'alumni' => ['label' => term_plural(), 'icon' => 'fa-user-group', 'href' => url('admin/alumni'), 'matches' => ['alumni', 'alumni_roster', 'register_alumni']],
    'register_alumni' => ['label' => 'Register ' . term_plural(), 'icon' => 'fa-user-plus', 'href' => url('admin/register-alumni')],
    'staff' => ['label' => 'Staff', 'icon' => 'fa-user-shield', 'href' => url('admin/staff'), 'matches' => ['staff_list', 'create_staff']],
    'emails' => ['label' => 'Emails', 'icon' => 'fa-envelope', 'href' => url('admin/emails')],
    'profile_reports' => ['label' => 'Profile Reports', 'icon' => 'fa-flag', 'href' => url('admin/profile-reports')],
];

// Editors only have this one admin-area capability — everything else here is admin-only,
// so an editor who lands on this layout (via AlumniRegistrationController) sees just this link.
if (Auth::isEditor()) {
    $navItems = array_intersect_key($navItems, ['register_alumni' => true]);
} else {
    // Admins reach Register Alumni via the tab bar on the Alumni page instead of a separate link.
    unset($navItems['register_alumni']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> &middot; Admin</title>
  <?php if ($siteFavicon): ?>
    <link rel="icon" href="<?= e($siteFavicon) ?>">
  <?php endif; ?>
  <meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(versioned_asset('css/app.css')) ?>">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css">
  <script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
  <script>window.EDITOR_UPLOAD_URL = <?= json_encode(url('admin/upload/editor-image')) ?>;</script>
</head>
<body class="font-sans bg-slate-100 min-h-screen flex">

  <aside class="w-64 bg-primary-navy text-white flex-shrink-0 min-h-screen flex flex-col">
    <div class="px-5 py-5 border-b border-white/10">
      <div class="font-extrabold text-sm tracking-wide">ROME BUSINESS SCHOOL</div>
      <div class="text-[0.65rem] text-gold italic"><?= e(portal_name()) ?> &middot; Admin</div>
    </div>
    <nav class="flex-1 px-3 py-4 space-y-1">
      <?php foreach ($navItems as $key => $item): ?>
        <a href="<?= e($item['href']) ?>" class="admin-nav-link <?= in_array($activeNav, $item['matches'] ?? [$key], true) ? 'active' : '' ?>">
          <i class="fa-solid <?= e($item['icon']) ?> w-4 text-center"></i> <?= e($item['label']) ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="px-3 py-4 border-t border-white/10 space-y-1">
      <a href="<?= e(url('/')) ?>" class="admin-nav-link"><i class="fa-solid fa-arrow-left w-4 text-center"></i> View Site</a>
      <form method="POST" action="<?= e(url('admin/logout')) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="admin-nav-link w-full text-left"><i class="fa-solid fa-right-from-bracket w-4 text-center"></i> Logout</button>
      </form>
    </div>
  </aside>

  <div class="flex-1 min-w-0">
    <header class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center">
      <h1 class="text-lg font-extrabold text-primary-navy"><?= e($pageTitle) ?></h1>
      <div class="flex items-center gap-2 text-sm text-slate-600">
        <?= avatar_html($adminUser ?? ['name' => 'Admin'], 'w-8 h-8') ?>
        <span class="font-medium"><?= e($adminUser['name'] ?? 'Admin') ?></span>
      </div>
    </header>

    <main class="p-6">
      <?php $flashSuccess = flash_get('success'); $flashError = flash_get('error'); ?>
      <?php if ($flashSuccess): ?>
        <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded px-4 py-3 mb-4 js-flash"><?= e($flashSuccess) ?></div>
      <?php endif; ?>
      <?php if ($flashError): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 text-sm rounded px-4 py-3 mb-4 js-flash"><?= e($flashError) ?></div>
      <?php endif; ?>
      <?php if ($flashSuccess || $flashError): ?>
        <script>
          document.querySelectorAll('.js-flash').forEach(function (el) {
            setTimeout(function () {
              el.style.transition = 'opacity 0.4s ease';
              el.style.opacity = '0';
              setTimeout(function () { el.remove(); }, 400);
            }, 4000);
          });
        </script>
      <?php endif; ?>

      <?= $content ?>
    </main>
  </div>

  <script src="<?= e(asset('js/admin.js')) ?>"></script>
  <?php require dirname(__DIR__) . '/partials/analytics_tracker.php'; ?>
</body>
</html>
