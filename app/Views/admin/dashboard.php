<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted small">Current User</div>
            <div class="h5 mb-0"><?= esc($user->email ?? '') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted small">Assigned Roles (Shield Groups)</div>
            <div class="h5 mb-0"><?= esc(implode(', ', $user->getGroups() ?? [])) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted small">Auth Mode</div>
            <div class="h5 mb-0">Shield Session + Group Filter</div>
        </div>
    </div>
</div>

<div class="card mt-4 p-4">
    <h5 class="mb-3">Content Management Ready</h5>
    <p class="text-muted mb-0">
        This admin panel is protected for `admin/superadmin` and can be extended with frontend content modules
        like pages, banners, categories, and settings.
    </p>
</div>
<?= $this->endSection() ?>

