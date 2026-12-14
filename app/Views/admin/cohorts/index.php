<div class="max-w-2xl">
  <p class="text-sm text-slate-500 mb-4">These are the cohorts <?= e(term_plural_lc()) ?> roster rows can be assigned to. The <?= e(term_plural_lc()) ?> roster's Cohort field, and the Cohort column in imported spreadsheets, must match one of these names exactly. Disabling a cohort hides it from new roster entries and imports without touching existing rows already assigned to it.</p>

  <div class="card p-4 mb-4">
    <form method="POST" action="<?= e(url('admin/cohorts')) ?>" class="flex gap-2">
      <?= csrf_field() ?>
      <input type="text" name="name" placeholder="e.g. MBA 2024" class="form-input flex-1" required>
      <button type="submit" class="btn-gold !px-4 !py-2 text-xs whitespace-nowrap">+ Add</button>
    </form>
  </div>

  <?php require dirname(__DIR__, 2) . '/partials/admin_pagination.php'; ?>

  <div class="card overflow-x-auto">
    <table class="table-base">
      <tbody>
        <?php foreach ($cohorts as $cohort): ?>
          <tr>
            <td class="font-medium text-primary-navy">
              <?= e($cohort['name']) ?>
              <span class="ml-2 <?= $cohort['is_active'] ? 'badge-green' : 'badge-gold' ?>"><?= $cohort['is_active'] ? 'Active' : 'Disabled' ?></span>
            </td>
            <td class="text-right whitespace-nowrap">
              <a href="<?= e(url('admin/cohorts/' . $cohort['id'] . '/edit')) ?>" class="text-sky-600 hover:underline mr-3">Edit</a>
              <form method="POST" action="<?= e(url('admin/cohorts/' . $cohort['id'] . '/toggle')) ?>" class="inline mr-3">
                <?= csrf_field() ?>
                <button type="submit" class="<?= $cohort['is_active'] ? 'text-slate-500 hover:text-slate-700' : 'text-emerald-600 hover:underline' ?>"><?= $cohort['is_active'] ? 'Disable' : 'Enable' ?></button>
              </form>
              <form method="POST" action="<?= e(url('admin/cohorts/' . $cohort['id'] . '/delete')) ?>" class="inline" onsubmit="return confirm('Delete this cohort?');">
                <?= csrf_field() ?>
                <button type="submit" class="text-red-600 hover:underline">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($cohorts)): ?>
          <tr><td class="text-center text-slate-400 py-6">No cohorts yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
