<?php
// Admin: éditer produit
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Éditer produit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-5">
    <a href="/admin/products" class="btn btn-outline-secondary mb-3">← Retour</a>
    <div class="card p-4">
      <h4>Éditer le produit</h4>
      <?php if(!empty($errors)): ?><div class="alert alert-danger"><ul><?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      <form method="post" action="" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Nom</label>
          <input name="name" class="form-control" value="<?= htmlspecialchars($product['name'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Catégorie</label>
          <select name="category_id" class="form-select">
            <option value="">-- Choisir --</option>
            <?php foreach($categories as $c): ?>
              <option value="<?= $c['id'] ?>" <?= (isset($product['category_id']) && $product['category_id']==$c['id'])? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Prix</label>
          <input name="price" type="number" step="0.01" class="form-control" value="<?= htmlspecialchars($product['price'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Photo actuelle</label>
          <?php if(!empty($product['image'])): ?>
            <div class="mb-2"><img src="/uploads/products/<?= htmlspecialchars($product['image']) ?>" alt="image" style="max-width:200px"></div>
          <?php else: ?>
            <div class="mb-2 text-muted">Pas d'image</div>
          <?php endif; ?>
          <label class="form-label">Remplacer la photo</label>
          <input type="file" name="image" accept="image/*" class="form-control" />
        </div>
        <div class="d-flex justify-content-end"><button class="btn btn-primary">Enregistrer</button></div>
      </form>
    </div>
  </div>
</body>
</html>