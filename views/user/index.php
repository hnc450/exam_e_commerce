
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil utilisateur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { background: #f5f7fb; }
    .profile-card { background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(12,38,63,0.06); }
    .avatar { width:120px; height:120px; border-radius:50%; background:linear-gradient(135deg,#0d6efd,#6610f2); display:flex; align-items:center; justify-content:center; color:#fff; font-size:42px; }
    .stat { background:#f8fafc; border-radius:10px; padding:18px; }
    .btn-edit { background: linear-gradient(90deg,#0d6efd,#6610f2); color:#fff; border:0; }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row gy-4">
      <div class="col-lg-4">
        <div class="profile-card p-4 text-center">
          <div class="d-flex flex-column align-items-center">
            <div class="avatar mb-3">
              <?php if(!empty($current['name'])): ?>
                <?= strtoupper(substr($current['name'],0,1)) ?>
              <?php else: ?>
                <i class="fas fa-user"></i>
              <?php endif; ?>
            </div>
            <h4 class="mb-1"><?= htmlspecialchars($current['name'] ?? 'Utilisateur') ?></h4>
            <p class="text-muted mb-3"><?= htmlspecialchars($current['email'] ?? '—') ?></p>
            <div class="d-grid w-100">
              <a href="/user/edit" class="btn btn-edit btn-lg">Modifier le profil</a>
            </div>
          </div>
          <hr class="my-4">
          <div class="row g-2 text-center">
            <div class="col-4">
              <div class="stat">
                <div class="fs-5 fw-bold">12</div>
                <small class="text-muted">Commandes</small>
              </div>
            </div>
            <div class="col-4">
              <div class="stat">
                <div class="fs-5 fw-bold">3</div>
                <small class="text-muted">Favoris</small>
              </div>
            </div>
            <div class="col-4">
              <div class="stat">
                <div class="fs-5 fw-bold">5</div>
                <small class="text-muted">Adresses</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="profile-card p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h3 class="mb-0">Détails du compte</h3>
              <small class="text-muted">Informations personnelles et sécurité</small>
            </div>
            <div>
              <a href="/user/password" class="btn btn-outline-secondary me-2">Changer mot de passe</a>
              <a href="/logout" class="btn btn-outline-danger">Déconnexion</a>
            </div>
          </div>

          <div class="row gy-3">
            <div class="col-md-6">
              <label class="form-label text-muted">Prénom</label>
              <div class="p-3 bg-light rounded"><?= htmlspecialchars($current['name'] ?? '') ?></div>
            </div>
            <div class="col-md-6">
              <label class="form-label text-muted">E‑mail</label>
              <div class="p-3 bg-light rounded"><?= htmlspecialchars($current['email'] ?? '') ?></div>
            </div>
            <div class="col-12">
              <label class="form-label text-muted">Adresse</label>
              <div class="p-3 bg-light rounded"><?= htmlspecialchars($current['address'] ?? 'Aucune adresse renseignée') ?></div>
            </div>
          </div>

          <hr class="my-4">
          <h5>Dernières commandes</h5>
          <div class="list-group list-group-flush mt-3">
            <div class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <strong>Commande #1024</strong>
                <div class="text-muted">3 articles — 89,99€</div>
              </div>
              <div class="text-end">
                <small class="text-muted">Livrée</small>
                <div><a href="#" class="small">Détails</a></div>
              </div>
            </div>
            <div class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <strong>Commande #1018</strong>
                <div class="text-muted">1 article — 249,99€</div>
              </div>
              <div class="text-end">
                <small class="text-muted">En cours</small>
                <div><a href="#" class="small">Détails</a></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
