<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Unique Fashion | Product</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="css/site.css?v=20260217" />
</head>
<body>
  <header class="site-header">
    <div class="topbar">Single product preview.</div>
    <div class="navbar">
      <div class="container nav-wrap">
        <a class="brand" href="index.html">UNIQUE FASHION</a>
        <nav class="nav-links">
          <a href="index.html">Home</a>
          <a class="active" href="shop.php">Shop</a>
          <a href="blog.php">Blog</a>
          <a href="contact.php">Contact</a>
        </nav>
                <div class="nav-actions">
          <button class="icon-btn menu-toggle" type="button" data-menu><i class="bi bi-list"></i></button>
          <a class="icon-btn" href="account.php" aria-label="Account"><i class="bi bi-person"></i></a>
          <a class="icon-btn" href="shop.php" aria-label="Shop Search"><i class="bi bi-search"></i></a>
          <a class="icon-btn has-badge" href="wishlist.php" aria-label="Wishlist">
            <i class="bi bi-heart"></i>
            <span class="badge-count" data-badge="wishlist">0</span>
          </a>
          <a class="icon-btn has-badge" href="cart.php" aria-label="Cart">
            <i class="bi bi-bag"></i>
            <span class="badge-count" data-badge="cart">0</span>
          </a>
        </div>
      </div>
    </div>
  </header>

  <main>
    <div class="container">
      <section class="section grid-2" data-product-id="urban-luxe-fit" data-product-name="Urban Luxe Fit" data-product-price="149" data-product-image="img/products/product1/1.png">
        <article class="card"><img src="img/products/product1/1.png" alt="Product"></article>
        <article class="card">
          <div class="card-body">
            <h1 style="margin-top:0">Urban Luxe Fit</h1>
            <p class="price" style="font-size:24px">$149.00</p>
            <p class="meta">Premium silhouette, all-day comfort, sharp finish for street and formal fusion looks.</p>
            <p>Category: Men / Streetwear</p>
            <p>Availability: In stock</p>
            <div class="product-actions">
              <button class="btn btn-outline btn-sm" type="button" data-add-wishlist>Wishlist</button>
              <button class="btn btn-primary btn-sm" type="button" data-add-cart>Add to Cart</button>
            </div>
          </div>
        </article>
      </section>
    </div>
  </main>

  <footer class="footer"><div class="footer-bottom"><div class="container">Copyright <span data-year></span> Unique Fashion.</div></div></footer>
  <script src="js/site.js?v=20260217"></script>
</body>
</html>



