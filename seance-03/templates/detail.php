<h2>Détails de l'équipement</h2>
    
<a class="btn btn-sm btn-outline-secondary mb-3" href="<?= url('/equipements') ?>">Retour à la liste</a>
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
            <span><?= htmlspecialchars($equipement['reference']) ?> · <?= htmlspecialchars($equipement['designation']) ?></span>
            <span class="badge" style="background-color: <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
            </div>
        </div>
        <?php if ($equipement['etat'] == 'Disponible'): ?>
            <div class="card-footer">
                <a class="btn btn-sm btn-outline-primary mt-2" href="<?= url('/prets/nouveau?equipement=' . urlencode($equipement['reference'])) ?>">Emprunter</a>
            </div>
        <?php endif; ?>
        <?php if ($equipement['etat'] == 'Prêté' && $prets[0]['date_retour_effective'] === null): ?>
            <div class="card-footer">
                <form action="<?= url('/prets/' . $prets[0]['id'] . '/retour') ?>" method="post" class="d-inline">
                    <button type="submit" class="btn btn-sm btn-outline-success">Rendre</button>
                </form>
            </div>
        <?php endif; ?>

        <h3 class="mt-4">Historique des prêts</h3>
        <?php if (count($prets) == 0): ?>
            <p>Aucun prêt.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($prets as $pret): ?>
                    <li>
                        <?= htmlspecialchars($pret['emprunteur']) ?> · <?= htmlspecialchars($pret['date_sortie']) ?> → <?= htmlspecialchars($pret['date_retour_prevue']) ?>
                        <?php if ($pret['date_retour_effective']): ?>
                            · rendu le <?= htmlspecialchars($pret['date_retour_effective']) ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
