<?php
// Vue de connexion — simple template Bootstrap
// Variables optionnelles attendues : $error, $email, $remember
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { min-height:100vh; display:flex; align-items:center; background:#f8f9fa; }
    .card { width:100%; max-width:420px; margin:auto; }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="card-title text-center mb-3">Se connecter</h3>

        <?php if (!empty($errors) && is_array($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" action="/login">
          <div class="mb-3">
            <label for="email" class="form-label">Adresse e‑mail</label>
            <input type="email" id="email" name="email" class="form-control" required autofocus value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" id="password" name="password" class="form-control" required>
          </div>

          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember" <?= !empty($remember) ? 'checked' : '' ?>>
            <label class="form-check-label" for="remember">Se souvenir de moi</label>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-primary">Connexion</button>
          </div>
        </form>

        <div class="mt-3 text-center">
          <a href="/register">Créer un compte</a> · <a href="/forgot">Mot de passe oublié</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
