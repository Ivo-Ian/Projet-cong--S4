<?= $this->extend('layouts/app') ?>

<?= $this->section('sidebar_nav') ?>
<span class="nav-section-label">Navigation</span>
<a href="/admin/dashboard" class="nav-item active"><i class="fa-solid fa-gauge"></i> Tableau de bord</a>
<a href="/admin/employes"  class="nav-item"><i class="fa-solid fa-users"></i> Employés</a>
<a href="/admin/departements" class="nav-item"><i class="fa-solid fa-building"></i> Départements</a>
<a href="/admin/types-conge"  class="nav-item"><i class="fa-solid fa-tags"></i> Types de congé</a>
<span class="nav-section-label">Rapports</span>
<a href="/admin/conges" class="nav-item"><i class="fa-solid fa-calendar-days"></i> Toutes les demandes</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Statistiques ──────────────────────────────────────────────── -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon indigo"><i class="fa-solid fa-users"></i></div>
        <div>
            <div class="stat-value"><?= $total_employes ?></div>
            <div class="stat-label">Employés actifs</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber"><i class="fa-solid fa-clock"></i></div>
        <div>
            <div class="stat-value"><?= $conges_attente ?></div>
            <div class="stat-label">Demandes en attente</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa-solid fa-calendar-days"></i></div>
        <div>
            <div class="stat-value"><?= $total_conges ?></div>
            <div class="stat-label">Total demandes</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa-solid fa-building"></i></div>
        <div>
            <div class="stat-value"><?= $total_departements ?></div>
            <div class="stat-label">Départements</div>
        </div>
    </div>
</div>

<!-- Dernières demandes ─────────────────────────────────────────── -->
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
        <h2 class="card-title" style="margin:0">Dernières demandes de congé</h2>
        <a href="/admin/conges" class="btn btn-primary btn-sm"><i class="fa-solid fa-list"></i> Voir tout</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Employé</th>
                    <th>Type</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Jours</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($derniers_conges)): ?>
                    <tr><td colspan="6" style="text-align:center;color:var(--c-muted);padding:24px">Aucune demande pour l'instant.</td></tr>
                <?php else: ?>
                    <?php foreach ($derniers_conges as $c): ?>
                    <tr>
                        <td><strong><?= esc($c['prenom'] . ' ' . $c['nom']) ?></strong></td>
                        <td><?= esc($c['type_libelle']) ?></td>
                        <td><?= esc(date('d/m/Y', strtotime($c['date_debut']))) ?></td>
                        <td><?= esc(date('d/m/Y', strtotime($c['date_fin']))) ?></td>
                        <td><?= esc($c['nb_jours'] ?? '—') ?></td>
                        <td>
                            <?php
                            $badge = match($c['statut']) {
                                'en_attente' => 'badge-attente',
                                'approuve'   => 'badge-approuve',
                                'refuse'     => 'badge-refuse',
                                default      => 'badge-annule',
                            };
                            $label = match($c['statut']) {
                                'en_attente' => 'En attente',
                                'approuve'   => 'Approuvé',
                                'refuse'     => 'Refusé',
                                default      => 'Annulé',
                            };
                            ?>
                            <span class="badge <?= $badge ?>"><?= $label ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
