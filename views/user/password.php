
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Changer le mot de passe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f5f7fb; }
    .card { border-radius:12px; box-shadow:0 10px 30px rgba(12,38,63,0.06); }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Changer le mot de passe</h4>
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
              <label for="current_password" class="form-label">Mot de passe actuel</label>
              <input type="password" id="current_password" name="current_password" class="form-control" required>
            </div>

            <div class="mb-3">
              <label for="new_password" class="form-label">Nouveau mot de passe</label>
              <input type="password" id="new_password" name="new_password" class="form-control" required>
            </div>

            <div class="mb-3">
              <label for="new_password_confirm" class="form-label">Confirmer le nouveau mot de passe</label>
              <input type="password" id="new_password_confirm" name="new_password_confirm" class="form-control" required>
            </div>

            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-primary">Mettre à jour le mot de passe</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
