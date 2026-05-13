<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Gestion des Congés') ?> | ConGé App</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* ── Reset & variables ─────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --c-bg:        #f0f4f8;
            --c-surface:   #ffffff;
            --c-border:    #e2e8f0;
            --c-text:      #1a202c;
            --c-muted:     #718096;
            --c-primary:   #4f46e5;
            --c-primary-h: #4338ca;
            --c-success:   #10b981;
            --c-warning:   #f59e0b;
            --c-danger:    #ef4444;
            --c-info:      #3b82f6;

            /* sidebar par rôle */
            --sidebar-admin:   #1e1b4b;
            --sidebar-rh:      #14532d;
            --sidebar-employe: #1e3a5f;

            --sidebar-w: 260px;
            --topbar-h:  64px;
            --radius:    10px;
            --shadow:    0 1px 4px rgba(0,0,0,.08);
        }

        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--c-bg); color: var(--c-text); display: flex; min-height: 100vh; }

        /* ── Sidebar ────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            display: flex; flex-direction: column;
            color: #fff;
            transition: transform .3s;
            z-index: 100;
        }
        .sidebar[data-role="admin"]   { background: var(--sidebar-admin); }
        .sidebar[data-role="rh"]      { background: var(--sidebar-rh); }
        .sidebar[data-role="employe"] { background: var(--sidebar-employe); }

        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,.1);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-logo .logo-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: rgba(255,255,255,.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .sidebar-logo .app-name { font-size: 17px; font-weight: 700; line-height: 1.2; }
        .sidebar-logo .role-badge {
            font-size: 11px; text-transform: uppercase; letter-spacing: .5px;
            background: rgba(255,255,255,.15); border-radius: 4px; padding: 2px 8px;
            margin-top: 4px; display: inline-block;
        }

        .sidebar-nav { flex: 1; padding: 16px 0; overflow-y: auto; }
        .nav-section-label {
            font-size: 10px; text-transform: uppercase; letter-spacing: 1px;
            color: rgba(255,255,255,.45); padding: 12px 20px 6px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 20px; text-decoration: none; color: rgba(255,255,255,.8);
            border-radius: 0; transition: background .15s;
            font-size: 14px;
        }
        .nav-item:hover  { background: rgba(255,255,255,.1); color: #fff; }
        .nav-item.active { background: rgba(255,255,255,.15); color: #fff; font-weight: 600; }
        .nav-item i      { width: 18px; text-align: center; font-size: 15px; }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,.1);
            font-size: 13px;
        }
        .sidebar-footer .user-info { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
        .sidebar-footer .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
        }
        .sidebar-footer .user-name { font-weight: 600; }
        .sidebar-footer .user-email { color: rgba(255,255,255,.5); font-size: 11px; }
        .sidebar-footer .btn-logout {
            display: flex; align-items: center; gap: 8px;
            color: rgba(255,255,255,.7); text-decoration: none; font-size: 13px;
            padding: 8px 10px; border-radius: 6px; transition: background .15s;
        }
        .sidebar-footer .btn-logout:hover { background: rgba(255,255,255,.1); color: #fff; }

        /* ── Main layout ────────────────────────────────────── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex; flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            height: var(--topbar-h);
            background: var(--c-surface);
            border-bottom: 1px solid var(--c-border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-size: 18px; font-weight: 700; }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar-date { color: var(--c-muted); font-size: 13px; }

        .page-content { flex: 1; padding: 28px; }

        /* ── Alerts ─────────────────────────────────────────── */
        .alert {
            padding: 12px 16px; border-radius: var(--radius);
            margin-bottom: 20px; display: flex; align-items: flex-start; gap: 10px;
            font-size: 14px;
        }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid var(--c-success); }
        .alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid var(--c-danger); }
        .alert-info    { background: #dbeafe; color: #1e40af; border-left: 4px solid var(--c-info); }
        .alert ul { margin-top: 6px; padding-left: 18px; }

        /* ── Cards ──────────────────────────────────────────── */
        .card {
            background: var(--c-surface); border-radius: var(--radius);
            border: 1px solid var(--c-border); padding: 24px;
            box-shadow: var(--shadow);
        }
        .card-title { font-size: 16px; font-weight: 700; margin-bottom: 16px; }

        .stat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px,1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: var(--c-surface); border-radius: var(--radius);
            border: 1px solid var(--c-border); padding: 20px;
            display: flex; align-items: center; gap: 16px;
        }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0;
        }
        .stat-icon.indigo  { background: #eef2ff; color: var(--c-primary); }
        .stat-icon.green   { background: #d1fae5; color: var(--c-success); }
        .stat-icon.amber   { background: #fef3c7; color: var(--c-warning); }
        .stat-icon.red     { background: #fee2e2; color: var(--c-danger); }
        .stat-icon.blue    { background: #dbeafe; color: var(--c-info); }

        .stat-value { font-size: 26px; font-weight: 800; }
        .stat-label { font-size: 12px; color: var(--c-muted); margin-top: 2px; }

        /* ── Table ──────────────────────────────────────────── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        thead th {
            text-align: left; padding: 10px 14px;
            font-size: 11px; text-transform: uppercase; letter-spacing: .5px;
            color: var(--c-muted); border-bottom: 2px solid var(--c-border);
        }
        tbody tr { border-bottom: 1px solid var(--c-border); }
        tbody tr:last-child { border-bottom: none; }
        tbody td { padding: 12px 14px; vertical-align: middle; }

        /* ── Badges statut ──────────────────────────────────── */
        .badge {
            display: inline-block; padding: 3px 10px; border-radius: 99px;
            font-size: 11px; font-weight: 600;
        }
        .badge-attente  { background: #fef3c7; color: #92400e; }
        .badge-approuve { background: #d1fae5; color: #065f46; }
        .badge-refuse   { background: #fee2e2; color: #991b1b; }
        .badge-annule   { background: #f3f4f6; color: #6b7280; }

        /* ── Buttons ────────────────────────────────────────── */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px; border-radius: 7px; font-size: 14px; font-weight: 500;
            text-decoration: none; cursor: pointer; border: none; transition: opacity .15s;
        }
        .btn:hover { opacity: .85; }
        .btn-primary { background: var(--c-primary); color: #fff; }
        .btn-success { background: var(--c-success); color: #fff; }
        .btn-danger  { background: var(--c-danger);  color: #fff; }
        .btn-sm      { padding: 5px 12px; font-size: 12px; }

        /* ── Forms ──────────────────────────────────────────── */
        .form-group  { margin-bottom: 18px; }
        .form-label  { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--c-text); }
        .form-control {
            width: 100%; padding: 9px 12px; border: 1px solid var(--c-border);
            border-radius: 7px; font-size: 14px; outline: none;
            transition: border-color .15s;
        }
        .form-control:focus { border-color: var(--c-primary); box-shadow: 0 0 0 3px rgba(79,70,229,.1); }
    </style>
</head>
<body>

<!-- ── Sidebar ──────────────────────────────────────────────────── -->
<aside class="sidebar" data-role="<?= esc(session()->get('role')) ?>">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="fa-solid fa-umbrella-beach"></i></div>
        <div>
            <div class="app-name">ConGé App</div>
            <span class="role-badge">
                <?= match(session()->get('role')) {
                    'admin'   => 'Administration',
                    'rh'      => 'Ressources Humaines',
                    default   => 'Employé',
                } ?>
            </span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <?= $this->renderSection('sidebar_nav') ?>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="avatar"><?= strtoupper(substr(session()->get('prenom') ?? 'U', 0, 1)) ?></div>
            <div>
                <div class="user-name"><?= esc(session()->get('prenom') . ' ' . session()->get('nom')) ?></div>
                <div class="user-email"><?= esc(session()->get('email')) ?></div>
            </div>
        </div>
        <a href="/logout" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
    </div>
</aside>

<!-- ── Main ─────────────────────────────────────────────────────── -->
<div class="main-wrapper">
    <header class="topbar">
        <h1 class="topbar-title"><?= esc($title ?? '') ?></h1>
        <div class="topbar-right">
            <span class="topbar-date"><i class="fa-regular fa-calendar"></i> <?= date('d/m/Y') ?></span>
        </div>
    </header>

    <main class="page-content">
        <!-- Flashdata -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-error">
                <div><i class="fa-solid fa-circle-exclamation"></i> Erreurs de validation :
                    <ul><?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
                </div>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>
</div>

</body>
</html>
