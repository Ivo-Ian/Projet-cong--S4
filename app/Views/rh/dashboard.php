<?= $this->extend('layouts/app') ?>

<?= $this->section('sidebar_nav') ?>
<span class="nav-section-label">Navigation</span>
<a href="/rh/dashboard" class="nav-item active"><i class="fa-solid fa-gauge"></i> Tableau de bord</a>
<a href="/rh/conges"    class="nav-item"><i class="fa-solid fa-calendar-check"></i> Demandes de congé</a>
<a href="/rh/employes"  class="nav-item"><i class="fa-solid fa-users"></i> Employés</a>
<a href="/rh/soldes"    class="nav-item"><i class="fa-solid fa-chart-bar"></i> Soldes de congé</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon amber"><i class="fa-solid fa-hourglass-half"></i></div>
        <div>
            <div class="stat-value"><?= count($conges_attente) ?></div>
            <div class="stat-label">En attente de validation</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa-solid fa-calendar"></i></div>
        <div>
            <div class="stat-value"><?= count($conges_mois) ?></div>
            <div class="stat-label">Congés ce mois</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa-solid fa-users"></i></div>
        <div>
            <div class="stat-value"><?= $total_employes ?></div>
            <div class="stat-label">Employés actifs</div>
        </div>
    </div>
</div>

<!-- Demandes en attente ─────────────────────────────────────────── -->
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
        <h2 class="card-title" style="margin:0">
            <i class="fa-solid fa-clock" style="color:var(--c-warning)"></i>
            Demandes en attente de validation
        </h2>
        <a href="/rh/conges" class="btn btn-primary btn-sm"><i class="fa-solid fa-list"></i> Toutes les demandes</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Employé</th>
                    <th>Département</th>
                    <th>Type</th>
                    <th>Du</th>
                    <th>Au</th>
                    <th>Jours</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($conges_attente)): ?>
                    <tr><td colspan="7" style="text-align:center;color:var(--c-muted);padding:24px">
                        <i class="fa-solid fa-circle-check" style="color:var(--c-success)"></i> Aucune demande en attente.
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($conges_attente as $c): ?>
                    <tr>
                        <td><strong><?= esc($c['prenom'] . ' ' . $c['nom']) ?></strong></td>
                        <td><?= esc($c['departement'] ?? '—') ?></td>
                        <td><?= esc($c['type_libelle']) ?></td>
                        <td><?= esc(date('d/m/Y', strtotime($c['date_debut']))) ?></td>
                        <td><?= esc(date('d/m/Y', strtotime($c['date_fin']))) ?></td>
                        <td><?= esc($c['nb_jours'] ?? '—') ?> j</td>
                        <td>
                            <a href="/rh/conges/<?= $c['id'] ?>" class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-eye"></i> Traiter
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
