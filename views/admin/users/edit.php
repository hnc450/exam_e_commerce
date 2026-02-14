<?php
// Admin: éditer utilisateur
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Éditer utilisateur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-5">
    <a href="/admin/users" class="btn btn-outline-secondary mb-3">← Retour</a>
    <div class="card p-4">
      <h4>Éditer l'utilisateur</h4>
      <?php if(!empty($errors)): ?>
        <div class="alert alert-danger"><ul><?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>
      <form method="post" action="">
        <div class="mb-3">
          <label class="form-label">Nom</label>
          <input name="name" class="form-control" value="<?= htmlspecialchars($user['name'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
        </div>
        <div class="d-flex justify-content-end">
          <button class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>