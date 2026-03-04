<h2>Liste des étudiants</h2>

<p>
  Total: <?= (int)$total ?> — 
  Page <?= (int)$page ?> / <?= (int)$totalPages ?>
</p>

<a role="button" href="/etudiants/create">Nouveau</a>

<?php if (empty($etudiants)): ?>
  <p>Aucun étudiant.</p>
<?php else: ?>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>CNE</th>
      <th>Nom</th>
      <th>Prénom</th>
      <th>Email</th>
      <th>Filière</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($etudiants as $e): ?>
    <tr>
      <td><?= (int)$e['id'] ?></td>
      <td><?= htmlspecialchars($e['cne']) ?></td>
      <td><?= htmlspecialchars($e['nom']) ?></td>
      <td><?= htmlspecialchars($e['prenom']) ?></td>
      <td><?= htmlspecialchars($e['email']) ?></td>
      <td><?= htmlspecialchars($e['filiere_code'] . ' — ' . $e['filiere_libelle']) ?></td>
      <td>
        <a href="/etudiants/<?= (int)$e['id'] ?>">Voir</a>
        <a href="/etudiants/<?= (int)$e['id'] ?>/edit">Éditer</a>

        <form action="/etudiants/<?= (int)$e['id'] ?>/delete"
              method="post"
              style="display:inline"
              onsubmit="return confirm('Supprimer ?');">
          <button type="submit">Supprimer</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<nav class="pagination">
  <?php if ($page > 1): ?>
    <a href="?page=<?= $page-1 ?>&size=<?= $size ?>">« Préc.</a>
  <?php endif; ?>

  <?php for ($p = 1; $p <= $totalPages; $p++): ?>
    <a href="?page=<?= $p ?>&size=<?= $size ?>"
       <?= $p == $page ? 'aria-current="page"' : '' ?>>
       <?= $p ?>
    </a>
  <?php endfor; ?>

  <?php if ($page < $totalPages): ?>
    <a href="?page=<?= $page+1 ?>&size=<?= $size ?>">Suiv. »</a>
  <?php endif; ?>
</nav>

<?php endif; ?>