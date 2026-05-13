<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — ConGé App</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #4f46e5;
            --primary-h: #4338ca;
            --danger: #ef4444;
            --success: #10b981;
            --border: #e2e8f0;
            --text: #1a202c;
            --muted: #718096;
        }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 50%, #06b6d4 100%);
        }

        /* ── Panneau gauche décoratif ── */
        .left-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            color: #fff;
            display: none;
        }
        @media (min-width: 900px) { .left-panel { display: flex; } }
        .left-panel .hero-icon {
            width: 100px; height: 100px;
            background: rgba(255,255,255,.15);
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 48px;
            margin-bottom: 32px;
            backdrop-filter: blur(8px);
        }
        .left-panel h1 { font-size: 34px; font-weight: 800; margin-bottom: 14px; text-align: center; }
        .left-panel p  { font-size: 16px; color: rgba(255,255,255,.75); text-align: center; max-width: 360px; line-height: 1.6; }

        .feature-list { margin-top: 36px; display: flex; flex-direction: column; gap: 14px; }
        .feature-item {
            display: flex; align-items: center; gap: 12px;
            background: rgba(255,255,255,.1);
            border-radius: 10px; padding: 12px 16px;
            font-size: 14px; backdrop-filter: blur(8px);
        }
        .feature-item i { width: 20px; text-align: center; font-size: 16px; }

        /* ── Panneau droit formulaire ── */
        .right-panel {
            width: 100%;
            max-width: 480px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px 40px;
        }

        .login-header { margin-bottom: 36px; }
        .login-header .logo {
            display: flex; align-items: center; gap: 12px; margin-bottom: 28px;
        }
        .login-header .logo-box {
            width: 44px; height: 44px; background: var(--primary); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: #fff;
        }
        .login-header .logo-text { font-size: 20px; font-weight: 800; color: var(--text); }
        .login-header h2 { font-size: 26px; font-weight: 800; color: var(--text); }
        .login-header p  { color: var(--muted); font-size: 14px; margin-top: 6px; }

        /* Alertes */
        .alert {
            padding: 12px 16px; border-radius: 8px;
            font-size: 14px; margin-bottom: 20px;
            display: flex; align-items: flex-start; gap: 8px;
        }
        .alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid var(--danger); }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid var(--success); }
        .alert ul { margin-top: 4px; padding-left: 16px; }

        /* Form */
        .form-group  { margin-bottom: 20px; }
        .form-label  { display: block; font-size: 13px; font-weight: 600; margin-bottom: 7px; color: var(--text); }
        .input-wrap  { position: relative; }
        .input-icon  {
            position: absolute; top: 50%; left: 14px; transform: translateY(-50%);
            color: var(--muted); font-size: 16px; pointer-events: none;
        }
        .form-control {
            width: 100%; padding: 11px 14px 11px 42px;
            border: 1.5px solid var(--border); border-radius: 9px;
            font-size: 15px; outline: none; transition: border-color .2s, box-shadow .2s;
            color: var(--text);
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.12);
        }
        .toggle-pw {
            position: absolute; top: 50%; right: 14px; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; color: var(--muted); font-size: 16px;
        }

        /* Roles rapides */
        .role-hints { margin-bottom: 24px; }
        .role-hints-label { font-size: 12px; color: var(--muted); margin-bottom: 8px; font-weight: 500; }
        .role-pills { display: flex; gap: 8px; flex-wrap: wrap; }
        .role-pill {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px; border-radius: 99px; font-size: 12px; font-weight: 600;
            cursor: pointer; border: 1.5px solid; transition: all .15s;
        }
        .role-pill.admin   { border-color: #6366f1; color: #4f46e5; background: #eef2ff; }
        .role-pill.rh      { border-color: #10b981; color: #065f46; background: #d1fae5; }
        .role-pill.employe { border-color: #3b82f6; color: #1d4ed8; background: #dbeafe; }
        .role-pill:hover   { filter: brightness(.95); }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 13px;
            background: var(--primary); color: #fff;
            border: none; border-radius: 9px;
            font-size: 16px; font-weight: 700;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background .2s;
        }
        .btn-submit:hover { background: var(--primary-h); }

        .login-footer { margin-top: 28px; text-align: center; font-size: 12px; color: var(--muted); }
    </style>
</head>
<body>

<!-- Panneau gauche ─────────────────────────────────────────────── -->
<div class="left-panel">
    <div class="hero-icon"><i class="fa-solid fa-umbrella-beach"></i></div>
    <h1>Gestion des Congés</h1>
    <p>Planifiez, gérez et suivez vos demandes de congé facilement depuis une seule plateforme.</p>

    <div class="feature-list">
        <div class="feature-item"><i class="fa-solid fa-paper-plane"></i> Demandes de congé en ligne</div>
        <div class="feature-item"><i class="fa-solid fa-check-double"></i> Validation par les RH</div>
        <div class="feature-item"><i class="fa-solid fa-chart-pie"></i> Suivi des soldes en temps réel</div>
        <div class="feature-item"><i class="fa-solid fa-shield-halved"></i> Accès sécurisé par rôle</div>
    </div>
</div>

<!-- Formulaire ─────────────────────────────────────────────────── -->
<div class="right-panel">
    <div class="login-header">
        <div class="logo">
            <div class="logo-box"><i class="fa-solid fa-umbrella-beach"></i></div>
            <span class="logo-text">ConGé App</span>
        </div>
        <h2>Bienvenue !</h2>
        <p>Connectez-vous à votre espace personnel</p>
    </div>

    <!-- Flashdata -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>Erreurs de validation :
                <ul><?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
            </div>
        </div>
    <?php endif; ?>

    <!-- Comptes de démo -->
    <div class="role-hints">
        <div class="role-hints-label"><i class="fa-solid fa-circle-info"></i> Comptes de démonstration :</div>
        <div class="role-pills">
            <span class="role-pill admin"   onclick="fillLogin('admin@conge.mg','admin123')">
                <i class="fa-solid fa-user-shield"></i> Admin
            </span>
            <span class="role-pill rh"      onclick="fillLogin('rh@conge.mg','rh123456')">
                <i class="fa-solid fa-users-gear"></i> RH
            </span>
            <span class="role-pill employe" onclick="fillLogin('employe1@conge.mg','emp123456')">
                <i class="fa-solid fa-user"></i> Employé
            </span>
        </div>
    </div>

    <form action="/login" method="POST">
        <?= csrf_field() ?>

        <div class="form-group">
            <label class="form-label" for="email">Adresse email</label>
            <div class="input-wrap">
                <i class="fa-solid fa-envelope input-icon"></i>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="votre@email.com"
                    value="<?= esc(old('email')) ?>"
                    required
                    autocomplete="email"
                >
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Mot de passe</label>
            <div class="input-wrap">
                <i class="fa-solid fa-lock input-icon"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                >
                <button type="button" class="toggle-pw" onclick="togglePw()">
                    <i class="fa-solid fa-eye" id="eye-icon"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-right-to-bracket"></i> Se connecter
        </button>
    </form>

    <div class="login-footer">
        &copy; <?= date('Y') ?> ConGé App &mdash; Tous droits réservés
    </div>
</div>

<script>
function fillLogin(email, password) {
    document.getElementById('email').value    = email;
    document.getElementById('password').value = password;
}
function togglePw() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fa-solid fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fa-solid fa-eye';
    }
}
</script>
</body>
</html>
