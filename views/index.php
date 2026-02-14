<?php
// Vue d'accueil — page principale du site e-commerce
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>E-Commerce - Accueil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root { --primary-color: #0d6efd; --secondary-color: #6c757d; }
    
    /* Navbar */
    .navbar { box-shadow: 0 2px 10px rgba(0,0,0,0.1); background: #fff !important; }
    .navbar-brand { font-weight: 700; font-size: 1.5rem; color: var(--primary-color) !important; }
    .nav-link { font-weight: 500; color: #333 !important; transition: color 0.3s; }
    .nav-link:hover { color: var(--primary-color) !important; }
    
    /* Hero Section */
    .hero { background: linear-gradient(135deg, var(--primary-color) 0%, #0a58ca 100%); color: white; padding: 100px 0; margin-bottom: 60px; }
    .hero h1 { font-size: 3rem; font-weight: 700; margin-bottom: 20px; }
    .hero p { font-size: 1.25rem; margin-bottom: 30px; opacity: 0.95; }
    .hero .btn { padding: 12px 40px; font-weight: 600; }
    .hero .btn-light { background: white; color: var(--primary-color); }
    .hero .btn-light:hover { background: #f0f0f0; }
    
    /* Catégories */
    .category-card { border: none; border-radius: 10px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; text-decoration: none; color: inherit; }
    .category-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .category-card-img { height: 200px; object-fit: cover; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white; }
    .category-card-body { padding: 20px; text-align: center; }
    .category-card h5 { font-weight: 600; color: #333; }
    
    /* Produits */
    .product-card { border: none; border-radius: 12px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; }
    .product-card:hover { transform: translateY(-8px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
    .product-image { height: 250px; background: #f0f0f0; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 4rem; color: #ddd; }
    .product-body { padding: 20px; }
    .product-name { font-weight: 600; color: #333; margin-bottom: 10px; }
    .product-price { font-size: 1.5rem; font-weight: 700; color: var(--primary-color); margin-bottom: 15px; }
    .product-rating { color: #ffc107; margin-bottom: 15px; }
    .product-card .btn { width: 100%; }
    
    /* Section titres */
    .section-title { font-size: 2.5rem; font-weight: 700; color: #333; margin-bottom: 10px; }
    .section-subtitle { color: #666; margin-bottom: 40px; font-size: 1.1rem; }
    
    /* Footer */
    .footer { background: #1a1a1a; color: #ccc; padding: 50px 0 20px; margin-top: 80px; }
    .footer h5 { color: white; font-weight: 600; margin-bottom: 20px; }
    .footer a { color: #ccc; text-decoration: none; transition: color 0.3s; }
    .footer a:hover { color: var(--primary-color); }
    .footer-bottom { border-top: 1px solid #333; padding-top: 20px; margin-top: 30px; text-align: center; }
    
    /* Utilities */
    .badge-new { position: absolute; top: 10px; right: 10px; background: #ff6b6b; }
    .position-relative { position: relative; }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
      <a class="navbar-brand" href="/">
        <i class="fas fa-shopping-bag"></i> ShopHub
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link" href="#products">Produits</a></li>
          <li class="nav-item"><a class="nav-link" href="#categories">Catégories</a></li>
          <li class="nav-item"><a class="nav-link" href="#">À propos</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
          <?php if(\Container\Dic::get(\Service\AuthService::class)->isAuth()): ?>
            <li class="nav-item ms-3">
              <a href="/profile" class="btn btn-sm btn-outline-secondary">Mon Profil</a>
            </li>
          
            <li class="nav-item ms-2">
              <a href="/logout" class="btn btn-sm btn-secondary">Déconnexion</a>
            </li>
          <?php else: ?>
          <li class="nav-item ms-3">
            <a href="/login" class="btn btn-sm btn-outline-primary">Connexion</a>
          </li>
          <li class="nav-item ms-2">
            <a href="/register" class="btn btn-sm btn-primary">Inscription</a>
          </li>
          <?php endif; ?>
          
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1>Bienvenue chez ShopHub</h1>
          <p>Découvrez notre sélection exclusive de produits de qualité à des prix imbattables.</p>
          <div>
            <a href="#products" class="btn btn-light btn-lg me-3">
              <i class="fas fa-search"></i> Explorer
            </a>
            <?php if(!\Container\Dic::get(\Service\AuthService::class)->isAuth()): ?>
              <a href="/register" class="btn btn-outline-light btn-lg">
                <i class="fas fa-user-plus"></i> S'inscrire
              </a>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-lg-6 text-center">
          <i class="fas fa-shopping-bags" style="font-size: 150px; opacity: 0.2;"></i>
        </div>
      </div>
    </div>
  </section>

  <!-- Catégories Section -->
  <section id="categories" class="py-5">
    <div class="container">
      <h2 class="section-title">Catégories</h2>
      <p class="section-subtitle">Explorez nos meilleures catégories</p>

      <div class="row g-4">
          <?php foreach($categories as $category): ?>
            <div class="col-md-4">
              <a href="#" class="category-card">
                <div class="category-card-img" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                  <i class="fas fa-folder"></i>
                </div>
                <div class="category-card-body">
                  <h5><?= htmlspecialchars($category->name) ?></h5>
                  <small class="text-muted">Nombre de produits</small>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
    
      </div>
    </div>
  </section>

  <!-- Produits en vedette -->
  <section id="products" class="py-5" style="background: #f9f9f9;">
    <div class="container">
      <h2 class="section-title">Produits en vedette</h2>
      <p class="section-subtitle">Nos meilleures ventes du moment</p>
      <div class="row g-4">
        <!-- Produit 1 -->
        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <div class="product-image position-relative">
              <i class="fas fa-headphones"></i>
              <span class="badge badge-new">Nouveau</span>
            </div>
            <div class="product-body">
              <h6 class="product-name">Casque Audio Premium</h6>
              <div class="product-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
                <small class="text-muted ms-2">(124)</small>
              </div>
              <div class="product-price">179,99€</div>
              <button class="btn btn-primary add-to-cart" data-id="1" data-name="Casque Audio Premium" data-price="179.99">
                <i class="fas fa-shopping-cart"></i> Ajouter
              </button>
            </div>
          </div>
        </div>

        <!-- Produit 2 -->
        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <div class="product-image">
              <i class="fas fa-camera"></i>
            </div>
            <div class="product-body">
              <h6 class="product-name">Appareil Photo 4K</h6>
              <div class="product-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <small class="text-muted ms-2">(89)</small>
              </div>
              <div class="product-price">499,99€</div>
              <button class="btn btn-primary add-to-cart" data-id="2" data-name="Appareil Photo 4K" data-price="499.99">
                <i class="fas fa-shopping-cart"></i> Ajouter
              </button>
            </div>
          </div>
        </div>

        <!-- Produit 3 -->
        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <div class="product-image">
              <i class="fas fa-shoe-prints"></i>
            </div>
            <div class="product-body">
              <h6 class="product-name">Baskets Sport Premium</h6>
              <div class="product-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
                <small class="text-muted ms-2">(156)</small>
              </div>
              <div class="product-price">89,99€</div>
              <button class="btn btn-primary add-to-cart" data-id="3" data-name="Baskets Sport Premium" data-price="89.99">
                <i class="fas fa-shopping-cart"></i> Ajouter
              </button>
            </div>
          </div>
        </div>

        <!-- Produit 4 -->
        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <div class="product-image position-relative">
              <i class="fas fa-watch"></i>
              <span class="badge badge-new">Promo</span>
            </div>
            <div class="product-body">
              <h6 class="product-name">Montre Connectée</h6>
              <div class="product-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <small class="text-muted ms-2">(234)</small>
              </div>
              <div class="product-price">249,99€</div>
              <button class="btn btn-primary add-to-cart" data-id="4" data-name="Montre Connectée" data-price="249.99">
                <i class="fas fa-shopping-cart"></i> Ajouter
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-5">
        <a href="#" class="btn btn-outline-primary btn-lg">
          <i class="fas fa-arrow-right"></i> Voir tous les produits
        </a>
      </div>
    </div>
  </section>

  <!-- Promo Banner -->
  <section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-align: center;">
    <div class="container">
      <h3 style="font-size: 2rem; font-weight: 700; margin-bottom: 15px;">
        Offre spéciale : -20% sur votre première commande
      </h3>
      <p style="margin-bottom: 30px; font-size: 1.1rem;">Utilisez le code <strong>WELCOME20</strong> à la caisse</p>
      <a href="/register" class="btn btn-light btn-lg">
        S'inscrire maintenant
      </a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-md-3 mb-4">
          <h5><i class="fas fa-shopping-bag"></i> ShopHub</h5>
          <p>Votre destination privilégiée pour du shopping en ligne de qualité.</p>
        </div>
        <div class="col-md-3 mb-4">
          <h5>Liens rapides</h5>
          <ul class="list-unstyled">
            <li><a href="#">À propos</a></li>
            <li><a href="#">Produits</a></li>
            <li><a href="#">Conditions d'utilisation</a></li>
            <li><a href="#">Politique de confidentialité</a></li>
          </ul>
        </div>
        <div class="col-md-3 mb-4">
          <h5>Support</h5>
          <ul class="list-unstyled">
            <li><a href="#">Contactez-nous</a></li>
            <li><a href="#">FAQ</a></li>
            <li><a href="#">Retours</a></li>
            <li><a href="#">Suivi de commande</a></li>
          </ul>
        </div>
        <div class="col-md-3 mb-4">
          <h5>Suivez-nous</h5>
          <div>
            <a href="#" class="me-3"><i class="fab fa-facebook fa-lg"></i></a>
            <a href="#" class="me-3"><i class="fab fa-twitter fa-lg"></i></a>
            <a href="#" class="me-3"><i class="fab fa-instagram fa-lg"></i></a>
            <a href="#"><i class="fab fa-linkedin fa-lg"></i></a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 ShopHub. Tous droits réservés. | Conception et développement professionnel</p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Cart UI -->
  <div id="cart-fab" style="position:fixed;right:20px;bottom:20px;z-index:1050"> 
    <a href="#" id="open-cart" style="position:relative;display:inline-flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:50%;background:#0d6efd;color:#fff;text-decoration:none;box-shadow:0 6px 12px rgba(0,0,0,0.12);">
      <i class="fas fa-shopping-cart" style="font-size:20px"></i>
      <span id="cart-count" style="position:absolute;top:6px;right:6px;background:#dc3545;color:#fff;border-radius:10px;padding:2px 6px;font-size:12px">0</span>
    </a>
  </div>

  <div class="modal" tabindex="-1" id="cart-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Votre panier</h5>
          <button type="button" class="btn-close" id="close-cart"></button>
        </div>
        <div class="modal-body">
          <div id="cart-items"></div>
          <div class="mt-3">Total: <strong id="cart-total">0.00</strong> €</div>
        </div>
        <div class="modal-footer">
          <button id="checkout" class="btn btn-success">Commander</button>
          <button id="clear-cart" class="btn btn-secondary">Vider</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    const cartKey = 'ecom_cart_v1';
    function readCart(){ return JSON.parse(localStorage.getItem(cartKey) || '[]'); }
    function writeCart(c){ localStorage.setItem(cartKey, JSON.stringify(c)); updateCartUI(); }
    function updateCartUI(){
      const c = readCart();
      document.getElementById('cart-count').innerText = c.reduce((s,i)=>s+i.quantity,0);
      const container = document.getElementById('cart-items'); container.innerHTML='';
      let total=0;
      c.forEach(it => {
        const row = document.createElement('div'); row.className='d-flex justify-content-between mb-2';
        row.innerHTML = `<div>${it.name} x ${it.quantity}</div><div>${(it.price*it.quantity).toFixed(2)} €</div>`;
        container.appendChild(row);
        total += it.price * it.quantity;
      });
      document.getElementById('cart-total').innerText = total.toFixed(2);
    }
    document.addEventListener('click', e => {
      if (e.target.closest('.add-to-cart')){
        const btn = e.target.closest('.add-to-cart');
        const id = btn.dataset.id; const name = btn.dataset.name; const price = parseFloat(btn.dataset.price);
        const c = readCart();
        const found = c.find(x=>x.product_id==id);
        if(found) found.quantity += 1; else c.push({product_id: id, name: name, price: price, quantity: 1});
        writeCart(c);
      }
    });
    document.getElementById('open-cart').addEventListener('click', ()=>{ document.getElementById('cart-modal').style.display='block'; updateCartUI(); });
    document.getElementById('close-cart').addEventListener('click', ()=>{ document.getElementById('cart-modal').style.display='none'; });
    document.getElementById('clear-cart').addEventListener('click', ()=>{ localStorage.removeItem(cartKey); updateCartUI(); });
    document.getElementById('checkout').addEventListener('click', async ()=>{
      const items = readCart(); if(items.length===0){ alert('Panier vide'); return; }
      const payload = { items: items, customer_name: prompt('Nom'), customer_email: prompt('Email') };
      const res = await fetch('/api/orders', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(payload)});
      const data = await res.json();
      if(res.ok){ alert('Commande créée: ' + data.order_id); localStorage.removeItem(cartKey); updateCartUI(); document.getElementById('cart-modal').style.display='none'; } else { alert('Erreur: ' + (data.error||'')); }
    });
    updateCartUI();
  </script>
</body>
</html>
