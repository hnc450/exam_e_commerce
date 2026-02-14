<?php
// Formulaire d'édition du profil utilisateur
$current = $user ?? ($_SESSION['user'] ?? null);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modifier le profil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f5f7fb; }
    .card { border-radius:12px; box-shadow:0 10px 30px rgba(12,38,63,0.06); }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Modifier le profil</h4>
            <a href="/profile" class="btn btn-outline-secondary btn-sm">Retour</a>
          </div>

          <?php if (!empty($errors) && is_array($errors)): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                  <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post" action="" novalidate>
            <div class="mb-3">
              <label for="name" class="form-label">Prénom</label>
              <input type="text" id="name" name="name" class="form-control" required value="<?= htmlspecialchars($current['name'] ?? ($old['name'] ?? '')) ?>">
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Adresse e‑mail</label>
              <input type="email" id="email" name="email" class="form-control" required value="<?= htmlspecialchars($current['email'] ?? ($old['email'] ?? '')) ?>">
            </div>

            <div class="mb-3">
              <label for="address" class="form-label">Adresse</label>
              <input type="text" id="address" name="address" class="form-control" value="<?= htmlspecialchars($current['address'] ?? ($old['address'] ?? '')) ?>">
            </div>

            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
