<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Unique Fashion | Account</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="css/site.css?v=20260217" />
</head>
<body>
  <header class="site-header">
    <div class="topbar">Manage your profile and orders.</div>
    <div class="navbar">
      <div class="container nav-wrap">
        <a class="brand" href="index.html">UNIQUE FASHION</a>
        <nav class="nav-links">
          <a href="index.html">Home</a>
          <a href="shop.php">Shop</a>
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
      <section class="page-hero"><h1>My Account</h1><p>Login or create new account.</p></section>
      <section class="section grid-2">
        <article class="card"><div class="card-body"><h3>Login</h3><form class="form-grid"><div class="span-2"><label>Email</label><input class="input" type="email"></div><div class="span-2"><label>Password</label><input class="input" type="password"></div><div class="span-2"><button class="btn btn-primary" type="button">Sign In</button></div></form></div></article>
        <article class="card"><div class="card-body"><h3>Create Account</h3><form class="form-grid"><div><label>First Name</label><input class="input" type="text"></div><div><label>Last Name</label><input class="input" type="text"></div><div class="span-2"><label>Email</label><input class="input" type="email"></div><div class="span-2"><label>Password</label><input class="input" type="password"></div><div class="span-2"><button class="btn btn-outline" type="button">Register</button></div></form></div></article>
      </section>
    </div>
  </main>

  <footer class="footer"><div class="footer-bottom"><div class="container">Copyright <span data-year></span> Unique Fashion.</div></div></footer>
  <script src="js/site.js?v=20260217"></script>
</body>
</html>



