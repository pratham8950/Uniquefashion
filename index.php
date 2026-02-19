
<?php
require "config.php";

$result = mysqli_query($conn, "SELECT * FROM products_images ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Unique Fashion | Home</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="css/site.css?v=20260217" />
</head>
<body>
  <header class="site-header">
    <div class="topbar">
      Fresh drop is live. Free shipping over $99.
    </div>
    <div class="navbar">
      <div class="container nav-wrap">
        <a class="brand" href="index.html">UNIQUE FASHION</a>
        <nav class="nav-links">
          <a class="active" href="index.html">Home</a>
          <a href="shop.php">Shop</a>
          <a href="blog.php">Blog</a>
          <a href="contact.php">Contact</a>
          <a href="dashboard.php">Dashboard</a>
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
      <section class="hero">
        <div class="hero-grid">
          <div class="hero-copy">
            <span class="kicker">Model Collection 2026</span>
            <h1>Style it like a runway day, every day.</h1>
            <p>Completely redesigned shopping experience. Clean categories, premium visuals, and quick product discovery.</p>
            <a class="btn btn-primary" href="shop.php">Shop Collection <i class="bi bi-arrow-right"></i></a>
          </div>
          <div class="hero-media">
            <img src="uploads/slider/1771257724_ChatGPTImageFeb16202609_10_30PM.png" alt="Hero model" />
          </div>
        </div>
      </section>

      <section class="section">
        <div class="section-head">
          <div>
            <h2 class="section-title">Trending Right Now</h2>
            <p class="section-sub">Top picks from your latest uploaded assets.</p>
          </div>
          <a href="shop.php" class="btn btn-outline">View All</a>
        </div>

       <div class="grid-4">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

  <article class="card product-card"
      data-product-id="<?php echo $row['id']; ?>"
      data-product-name="<?php echo $row['product_name']; ?>"
      data-product-price="<?php echo $row['product_price']; ?>"
      data-product-image="<?php echo $row['product_image']; ?>">

    <div class="product-media">
      <img src="<?php echo $row['product_image']; ?>" class="product-img">
      <img class="img-hover" src="<?php echo $row['product_image']; ?>" alt="Product hover" />
    </div>

    <div class="card-body">
      <h3><?php echo $row['product_name']; ?></h3>
      <p class="meta"><?php echo $row['product_desc']; ?></p>
      <p class="price">$<?php echo $row['product_price']; ?></p>

      <div class="product-actions">
        <button class="btn btn-outline btn-sm">Wishlist</button>
        <button class="btn btn-primary btn-sm">Add to Cart</button>
      </div>
    </div>

  </article>

<?php } ?>

</div>
      </section>

      <section class="section cta">
        <h2>We rebuilt the whole store from scratch.</h2>
        <p>New structure, new UI, cleaner browsing and better product-first presentation.</p>
        <a class="btn btn-primary" href="contact.php">Talk to Team</a>
      </section>

      <section class="section">
        <div class="section-head">
          <div>
            <h2 class="section-title">Latest Stories</h2>
            <p class="section-sub">Fashion insights from our journal.</p>
          </div>
        </div>
        <div class="grid-3">
          <article class="card">
            <img src="img/blogs/blog1.jpg" alt="Blog" />
            <div class="card-body">
              <h3>How to build a premium streetwear look</h3>
              <p class="meta">5 min read</p>
            </div>
          </article>
          <article class="card">
            <img src="img/blogs/blog3.jpg" alt="Blog" />
            <div class="card-body">
              <h3>Capsule wardrobe for modern daily style</h3>
              <p class="meta">4 min read</p>
            </div>
          </article>
          <article class="card">
            <img src="img/blogs/blog5.jpg" alt="Blog" />
            <div class="card-body">
              <h3>Minimal color combinations that always win</h3>
              <p class="meta">6 min read</p>
            </div>
          </article>
        </div>
      </section>

      <section class="section">
        <div class="policy">
          <div class="item"><strong>Fast Delivery</strong><p class="meta">All prepaid orders dispatched quickly.</p></div>
          <div class="item"><strong>Support</strong><p class="meta">Real response from our team.</p></div>
          <div class="item"><strong>Secure Payment</strong><p class="meta">Trusted payment partners.</p></div>
          <div class="item"><strong>Easy Returns</strong><p class="meta">Simple and user-friendly process.</p></div>
        </div>
      </section>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-top">
      <div class="footer-grid">
        <div>
          <h4>Unique Fashion</h4>
          <p>Fresh storefront built from zero with your current assets and contact setup.</p>
          <p>Email: prathamsareen786@gmail.com</p>
        </div>
        <div>
          <h4>Links</h4>
          <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="blog.php">Blog</a></li>
            <li><a href="contact.php">Contact</a></li>
          </ul>
        </div>
        <div>
          <h4>Help</h4>
          <ul>
            <li><a href="account.php">Account</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="wishlist.php">Wishlist</a></li>
            <li><a href="single-product.php">Product View</a></li>
            <li><a href="single-blog.php">Blog View</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container">Copyright <span data-year></span> Unique Fashion. All rights reserved.</div>
    </div>
  </footer>

  <script src="js/site.js?v=20260217"></script>
</body>
</html>



