<?php
// Admin: liste produits
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Produits</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Gestion des produits</h2>
      <a href="/admin/products/create" class="btn btn-primary">Ajouter un produit</a>
    </div>
    <table class="table table-hover">
      <thead><tr><th>ID</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($products as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['id']) ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['category'] ?? '-') ?></td>
            <td><?= htmlspecialchars($p['price'] ?? '') ?></td>
            <td>
              <a href="/admin/products/<?= $p['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Éditer</a>
              <a href="/admin/products/<?= $p['id'] ?>/delete" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>