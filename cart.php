<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Unique Fashion | Cart</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="css/site.css?v=20260217" />
</head>
<body>
  <header class="site-header">
    <div class="topbar">Review your cart and checkout.</div>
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
      <section class="page-hero"><h1>Shopping Cart</h1><p>Your selected products are saved here.</p></section>
      <section class="section grid-2">
        <div>
          <p class="meta empty-note" id="cart-empty">Your cart is empty. Start with the shop page.</p>
          <div class="table-wrap">
            <table class="table">
              <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th>Actions</th></tr></thead>
              <tbody id="cart-items-body"></tbody>
            </table>
          </div>
        </div>
        <article class="card">
          <div class="card-body">
            <h3>Order Summary</h3>
            <p class="meta">Subtotal: <span id="cart-subtotal">$0.00</span></p>
            <p class="meta">Shipping: <span id="cart-shipping">$0.00</span></p>
            <p><strong>Grand Total: <span id="cart-total">$0.00</span></strong></p>
            <button class="btn btn-primary" type="button">Proceed to Checkout</button>
            <button class="btn btn-outline btn-sm" type="button" id="clear-cart">Clear Cart</button>
          </div>
        </article>
      </section>
    </div>
  </main>

  <footer class="footer"><div class="footer-bottom"><div class="container">Copyright <span data-year></span> Unique Fashion.</div></div></footer>
  <script src="js/site.js?v=20260217"></script>
</body>
</html>



