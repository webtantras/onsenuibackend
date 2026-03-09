<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Admin Panel') ?> | Onsenui</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .admin-shell { min-height: 100vh; }
        .admin-sidebar { width: 260px; background: #0f172a; color: #cbd5e1; }
        .admin-sidebar a { color: #cbd5e1; text-decoration: none; }
        .admin-sidebar .brand { color: #fff; font-weight: 700; letter-spacing: 0.4px; }
        .admin-sidebar .nav-link { border-radius: 8px; margin-bottom: 6px; }
        .admin-sidebar .nav-link.active,
        .admin-sidebar .nav-link:hover { background: #1e293b; color: #fff; }
        .content-wrap { min-width: 0; }
        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; }
        .card { border: 0; box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05); }
        @media (max-width: 991px) {
            .admin-sidebar { position: fixed; z-index: 1040; inset: 0 auto 0 0; transform: translateX(-100%); transition: transform .2s ease; }
            .admin-sidebar.open { transform: translateX(0); }
        }
    </style>
</head>
<body>
<div class="d-flex admin-shell">
    <aside id="adminSidebar" class="admin-sidebar p-3">
        <div class="brand mb-4 fs-5">Onsenui Admin</div>
        <div class="small text-secondary mb-3">Secure Content Console</div>
        <nav class="nav flex-column">
            <a class="nav-link <?= url_is('secure-admin-panel') ? 'active' : '' ?>" href="<?= site_url('secure-admin-panel') ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a class="nav-link <?= url_is('secure-admin-panel/profile') ? 'active' : '' ?>" href="<?= site_url('secure-admin-panel/profile') ?>">
                <i class="bi bi-person-circle me-2"></i>Profile
            </a>
            <a class="nav-link <?= url_is('secure-admin-panel/users*') ? 'active' : '' ?>" href="<?= site_url('secure-admin-panel/users') ?>">
                <i class="bi bi-people me-2"></i>Users
            </a>
            <a class="nav-link" href="<?= site_url('logout') ?>">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
        </nav>
    </aside>

    <div class="content-wrap flex-grow-1">
        <header class="topbar p-3 d-flex justify-content-between align-items-center">
            <button class="btn btn-outline-secondary d-lg-none" id="sidebarToggle" type="button">
                <i class="bi bi-list"></i>
            </button>
            <div class="fw-semibold"><?= esc($pageTitle ?? 'Admin Panel') ?></div>
            <div class="text-muted small"><?= esc(auth()->user()->email ?? '') ?></div>
        </header>

        <main class="p-4">
            <?php if (session('message')): ?>
                <div class="alert alert-success"><?= esc(session('message')) ?></div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="alert alert-danger"><?= esc(session('error')) ?></div>
            <?php endif; ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(function () {
        $('#sidebarToggle').on('click', function () {
            $('#adminSidebar').toggleClass('open');
        });
    });
</script>
</body>
</html>
