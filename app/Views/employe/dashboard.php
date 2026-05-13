<?= $this->extend('layouts/app') ?>

<?= $this->section('sidebar_nav') ?>
<span class="nav-section-label">Navigation</span>
<a href="/employe/dashboard" class="nav-item active"><i class="fa-solid fa-gauge"></i> Mon tableau de bord</a>
<a href="/employe/conges"    class="nav-item"><i class="fa-solid fa-calendar-days"></i> Mes congés</a>
<a href="/employe/conges/new" class="nav-item"><i class="fa-solid fa-plus-circle"></i> Nouvelle demande</a>
<a href="/employe/soldes"    class="nav-item"><i class="fa-solid fa-chart-bar"></i> Mes soldes</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Soldes résumé ──────────────────────────────────────────────── -->
<div class="stat-grid">
    <?php foreach ($mes_soldes as $s): ?>
    <div class="stat-card">
        <div class="stat-icon <?= $s['deductible'] ? 'indigo' : 'blue' ?>">
            <i class="fa-solid fa-umbrella-beach"></i>
        </div>
        <div>
            <div class="stat-value"><?= esc($s['restant']) ?> j</div>
            <div class="stat-label"><?= esc($s['libelle']) ?> (restant)</div>
        </div>
    </div>
    <?php endforeach; ?>
    <div class="stat-card">
        <div class="stat-icon amber"><i class="fa-solid fa-hourglass-half"></i></div>
        <div>
            <div class="stat-value"><?= $conge_attente ?></div>
            <div class="stat-label">Demande(s) en attente</div>
        </div>
    </div>
</div>

<!-- Actions rapides ────────────────────────────────────────────── -->
<div style="margin-bottom:24px">
    <a href="/employe/conges/new" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Nouvelle demande de congé
    </a>
</div>

<!-- Historique récent ──────────────────────────────────────────── -->
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
        <h2 class="card-title" style="margin:0">Mes dernières demandes</h2>
        <a href="/employe/conges" class="btn btn-primary btn-sm"><i class="fa-solid fa-list"></i> Tout voir</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Jours</th>
                    <th>Statut</th>
                    <th>Commentaire RH</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mes_conges)): ?>
                    <tr><td colspan="6" style="text-align:center;color:var(--c-muted);padding:24px">
                        Vous n'avez pas encore de demande de congé.
                        <a href="/employe/conges/new">Créer une demande</a>
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($mes_conges as $c): ?>
                    <tr>
                        <td><?= esc($c['type_libelle']) ?></td>
                        <td><?= esc(date('d/m/Y', strtotime($c['date_debut']))) ?></td>
                        <td><?= esc(date('d/m/Y', strtotime($c['date_fin']))) ?></td>
                        <td><?= esc($c['nb_jours'] ?? '—') ?> j</td>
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
                                'approuve'   => 'Approuvé ✓',
                                'refuse'     => 'Refusé ✗',
                                default      => 'Annulé',
                            };
                            ?>
                            <span class="badge <?= $badge ?>"><?= $label ?></span>
                        </td>
                        <td style="color:var(--c-muted);font-size:13px"><?= esc($c['commentaire_rh'] ?? '—') ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
