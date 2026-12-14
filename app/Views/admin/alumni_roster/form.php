<?php $isEdit = $row !== null; ?>
<a href="<?= e(url('admin/alumni-roster')) ?>" class="text-xs text-slate-500 hover:text-gold mb-4 inline-block"><i class="fa-solid fa-arrow-left"></i> Back to <?= e(term_plural()) ?> Roster</a>

<?php require dirname(dirname(__DIR__)) . '/partials/errors.php'; ?>

<form method="POST" action="<?= e($isEdit ? url('admin/alumni-roster/' . $row['id']) : url('admin/alumni-roster')) ?>" class="card p-6 max-w-2xl space-y-4">
  <?= csrf_field() ?>

  <div>
    <label class="form-label" for="matric_number">Matric Number</label>
    <input type="text" id="matric_number" name="matric_number" class="form-input" value="<?= e($row['matric_number'] ?? '') ?>" required>
  </div>

  <div>
    <label class="form-label" for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name" class="form-input" value="<?= e($row['full_name'] ?? '') ?>" required>
    <p class="text-xs text-slate-400 mt-1">Used as-is to create the <?= e(term_singular_lc()) ?>'s account — they won't be asked to enter it again at sign-up.</p>
  </div>

  <div>
    <label class="form-label" for="email">Email <span class="text-slate-400 font-normal">(optional)</span></label>
    <input type="email" id="email" name="email" class="form-input" value="<?= e($row['email'] ?? '') ?>">
    <p class="text-xs text-slate-400 mt-1">Only needed if you want to use the "Register" button to create this <?= e(term_singular_lc()) ?>'s account directly from the roster, instead of them self-registering.</p>
  </div>

  <div class="grid grid-cols-2 gap-4">
    <div>
      <label class="form-label" for="matriculation_year">Matriculation Year <span class="text-slate-400 font-normal">(optional)</span></label>
      <input type="number" id="matriculation_year" name="matriculation_year" class="form-input" min="1990" max="2100" value="<?= e($row['matriculation_year'] ?? '') ?>">
      <p class="text-xs text-slate-400 mt-1">The year they enrolled — use this for someone who hasn't graduated yet.</p>
    </div>
    <div>
      <label class="form-label" for="graduation_year">Graduation Year <span class="text-slate-400 font-normal">(optional)</span></label>
      <input type="number" id="graduation_year" name="graduation_year" class="form-input" min="1990" max="2100" value="<?= e($row['graduation_year'] ?? '') ?>">
    </div>
  </div>
  <p class="text-xs text-slate-400">At least one of Matriculation Year or Graduation Year is required.</p>

  <div>
    <label class="form-label" for="cohort">Cohort</label>
    <select id="cohort" name="cohort" class="form-input" required>
      <option value="">Select cohort</option>
      <?php foreach ($cohorts as $c): ?>
        <option value="<?= e($c['name']) ?>" <?= ($row['cohort'] ?? '') === $c['name'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <p class="text-xs text-slate-400 mt-1">Manage the list under <a href="<?= e(url('admin/cohorts')) ?>" class="text-sky-600 hover:underline">Admin &gt; Cohorts</a>.</p>
  </div>

  <div>
    <label class="form-label" for="program">Program</label>
    <select id="program" name="program" class="form-input">
      <option value="">Select program</option>
      <?php foreach ($programs as $p): ?>
        <option value="<?= e($p['name']) ?>" <?= ($row['program'] ?? '') === $p['name'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <?php if ($isEdit && $row['claimed_by_user_id']): ?>
    <p class="text-xs text-amber-600 bg-amber-50 border border-amber-100 rounded-lg p-3"><i class="fa-solid fa-circle-info"></i> This entry has already been claimed by a registered account.</p>
  <?php endif; ?>

  <button type="submit" class="btn-gold"><?= $isEdit ? 'Save Changes' : 'Add to Roster' ?></button>
</form>
