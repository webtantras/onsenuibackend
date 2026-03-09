<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Users</h5>
        <div class="text-muted small">No delete. Manage role and access by restriction.</div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Username</th>
                <th>Group</th>
                <th>State</th>
                <th class="text-end">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <?php $groupList = $u->getGroups() ?? []; ?>
                <tr>
                    <td><?= esc((string) $u->id) ?></td>
                    <td><?= esc((string) $u->email) ?></td>
                    <td><?= esc((string) ($u->username ?? '-')) ?></td>
                    <td><span class="badge text-bg-secondary"><?= esc($groupList !== [] ? implode(', ', $groupList) : 'none') ?></span></td>
                    <td>
                        <?php if ($u->isBanned()): ?>
                            <span class="badge text-bg-danger">Banned</span>
                        <?php elseif (! $u->isActivated()): ?>
                            <span class="badge text-bg-warning">Inactive</span>
                        <?php else: ?>
                            <span class="badge text-bg-success">Active</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('secure-admin-panel/users/edit/' . $u->id) ?>">Manage</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?= $pager->links() ?>
    </div>
</div>
<?= $this->endSection() ?>

