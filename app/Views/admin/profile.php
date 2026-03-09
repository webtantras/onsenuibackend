<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card p-4">
    <h5 class="mb-3">Admin Profile</h5>

    <?php if (session('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session('errors') as $error): ?>
                <div><?= esc($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('secure-admin-panel/profile') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" value="<?= esc(old('full_name', $profile['full_name'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Designation</label>
                <input type="text" name="designation" class="form-control" value="<?= esc(old('designation', $profile['designation'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= esc(old('phone', $profile['phone'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Login Email</label>
                <input type="text" class="form-control" value="<?= esc($user->email ?? '') ?>" disabled>
            </div>
            <div class="col-12">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control" rows="4"><?= esc(old('bio', $profile['bio'] ?? '')) ?></textarea>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Save Profile</button>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

