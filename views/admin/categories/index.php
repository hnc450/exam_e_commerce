<?php
// Admin: liste categories
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Catégories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Gestion des catégories</h2>
      <a href="/admin/categories/create" class="btn btn-primary">Ajouter une catégorie</a>
    </div>
    <table class="table table-striped">
      <thead><tr><th>ID</th><th>Nom</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($cats as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['id']) ?></td>
            <td><?= htmlspecialchars($c['name']) ?></td>
            <td>
              <a href="/admin/categories/<?= $c['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Éditer</a>
              <a href="/admin/categories/<?= $c['id'] ?>/delete" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>