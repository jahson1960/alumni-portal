<?php

namespace App\Controllers\Admin;

use App\Models\Cohort;

class CohortController extends AdminController
{
    public function index(): void
    {
        $p = $this->paginate(Cohort::count(), 30);
        $this->view('admin.cohorts.index', [
            'title' => 'Cohorts',
            'activeNav' => 'cohorts',
            'cohorts' => Cohort::paginate($p['perPage'], $p['offset'], 'name ASC'),
            ...$p,
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $name = trim((string) $this->input('name', ''));
        if ($name === '') {
            $this->flash('error', 'Cohort name is required.');
            $this->redirect('admin/cohorts');
        }

        try {
            Cohort::create($name);
            $this->flash('success', 'Cohort added.');
        } catch (\PDOException $e) {
            $this->flash('error', 'A cohort with that name already exists.');
        }

        $this->redirect('admin/cohorts');
    }

    public function edit(string $id): void
    {
        $cohort = Cohort::find((int) $id);
        if (!$cohort) {
            $this->flash('error', 'Cohort not found.');
            $this->redirect('admin/cohorts');
        }

        $this->view('admin.cohorts.edit', [
            'title' => 'Edit Cohort',
            'activeNav' => 'cohorts',
            'cohort' => $cohort,
        ]);
    }

    public function update(string $id): void
    {
        $this->requireCsrf();

        $name = trim((string) $this->input('name', ''));
        if ($name === '') {
            $this->flash('error', 'Cohort name is required.');
            $this->redirect("admin/cohorts/{$id}/edit");
        }

        try {
            Cohort::update((int) $id, $name);
            $this->flash('success', 'Cohort updated.');
        } catch (\PDOException $e) {
            $this->flash('error', 'A cohort with that name already exists.');
        }

        $this->redirect('admin/cohorts');
    }

    public function destroy(string $id): void
    {
        $this->requireCsrf();
        Cohort::delete((int) $id);
        $this->flash('success', 'Cohort deleted.');
        $this->redirect('admin/cohorts');
    }

    public function toggle(string $id): void
    {
        $this->requireCsrf();
        Cohort::toggleActive((int) $id);
        $this->flash('success', 'Cohort updated.');
        $this->redirect('admin/cohorts');
    }
}
