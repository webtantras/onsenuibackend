<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Manage User #<?= esc((string) $user->id) ?></h5>
        <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('secure-admin-panel/users') ?>">Back</a>
    </div>

    <?php if (session('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session('errors') as $error): ?>
                <div><?= esc($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <form method="post" action="<?= site_url('secure-admin-panel/users/edit/' . $user->id) ?>" class="card border p-3">
                <?= csrf_field() ?>
                <h6 class="mb-3">Access and Role</h6>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" value="<?= esc((string) $user->email) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role (Shield Group)</label>
                    <?php $currentGroup = (string) (($user->getGroups() ?? ['user'])[0] ?? 'user'); ?>
                    <select class="form-select" name="group" required>
                        <?php foreach ($groups as $group): ?>
                            <option value="<?= esc($group) ?>" <?= $group === old('group', $currentGroup) ? 'selected' : '' ?>>
                                <?= esc($group) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Activation</label>
                    <select class="form-select" name="active" required>
                        <option value="1" <?= old('active', $user->isActivated() ? '1' : '0') === '1' ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= old('active', $user->isActivated() ? '1' : '0') === '0' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <button class="btn btn-primary" type="submit">Save Changes</button>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card border p-3 mb-3">
                <h6 class="mb-3">Ban Controls</h6>
                <?php if ($user->isBanned()): ?>
                    <p class="text-danger mb-3">User is currently banned.</p>
                    <form method="post" action="<?= site_url('secure-admin-panel/users/unban/' . $user->id) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-success" type="submit">Unban User</button>
                    </form>
                <?php else: ?>
                    <p class="text-muted mb-3">Ban blocks login without deleting user data.</p>
                    <form method="post" action="<?= site_url('secure-admin-panel/users/ban/' . $user->id) ?>">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label">Reason (optional)</label>
                            <textarea class="form-control" name="reason" rows="3" placeholder="Violation, abuse, suspended, etc."></textarea>
                        </div>
                        <button class="btn btn-danger" type="submit">Ban User</button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="card border p-3">
                <h6 class="mb-2">Current Status</h6>
                <div><strong>Groups:</strong> <?= esc(implode(', ', $user->getGroups() ?? [])) ?></div>
                <div><strong>Active:</strong> <?= $user->isActivated() ? 'Yes' : 'No' ?></div>
                <div><strong>Banned:</strong> <?= $user->isBanned() ? 'Yes' : 'No' ?></div>
                <?php if ($user->isBanned() && $user->getBanMessage()): ?>
                    <div class="mt-2"><strong>Ban Message:</strong> <?= esc((string) $user->getBanMessage()) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

