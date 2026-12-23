<h2>Équipements</h2>

<form action="<?= url('/equipements') ?>" method="get">
  <input type="text" name="q" value="<?= e($q) ?>">
  <button>Rechercher</button>
</form>

<table class="table">
  <?php foreach ($equipements as $eq): ?>
    <tr>
      <td><?= e($eq['reference']) ?></td>
      <td><?= e($eq['designation']) ?></td>
      <td><span class="badge" style="background-color: <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
      <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . $eq['id']) ?>">Voir</a></td>
    </tr>
  <?php endforeach; ?>
</table>