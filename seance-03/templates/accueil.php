<h2>Tableau de bord</h2>

<table class="table">
  <thead>
    <tr><th>État</th><th>Nombre</th></tr>
  </thead>
    <tbody>
      <?php foreach ($nombre_par_etat as $s): ?>
        <tr>
          <td><?= e($s['etat']) ?></td>
          <td><?= (int) $s['nb'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p><a href="<?= url('/equipements') ?>">Voir les équipements</a></p>