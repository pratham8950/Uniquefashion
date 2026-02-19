<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Unique Fashionsds | Contact</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="css/site.css?v=20260217" />
</head>
<body>
  <header class="site-header">
    <div class="topbar">We would love to hear from you.</div>
    <div class="navbar">
      <div class="container nav-wrap">
        <a class="brand" href="index.html">UNIQUE FASHION</a>
        <nav class="nav-links">
          <a href="index.html">Home</a>
          <a href="shop.php">Shop</a>
          <a href="blog.php">Blog</a>
          <a class="active" href="contact.php">Contact</a>
          <a class="active" href="dashboard.php">Dashboard</a>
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
      <section class="page-hero">
        <h1>Contact Us</h1>
        <p>Share your query and we will get back quickly.</p>
      </section>

      <section class="section grid-2">
        <article class="card">
          <div class="card-body">
            <h3>Send a Message</h3>
            <form action="sendmail.php" method="POST" class="form-grid">
              <div>
                <label>Your Name</label>
                <input class="input" type="text" name="name" required />
              </div>
              <div>
                <label>Your Email</label>
                <input class="input" type="email" name="email" required />
              </div>
              <div class="span-2">
                <label>Subject</label>
                <input class="input" type="text" name="subject" required />
              </div>
              <div class="span-2">
                <label>Message</label>
                <textarea name="message" required></textarea>
              </div>
              <div class="span-2">
                <button class="btn btn-primary" type="submit">Send Message</button>
              </div>
            </form>
          </div>
        </article>

        <article class="card">
          <div class="card-body">
            <h3>Store Information</h3>
            <p class="meta">Unique Fashion Store</p>
            <p>Ranjit Avenue B-Block</p>
            <p><strong>Phone:</strong> 7009481126</p>
            <p><strong>Email:</strong> prathamsareen786@gmail.com</p>
            <p><strong>Hours:</strong> Monday - Saturday, 10am - 6pm</p>
            <iframe title="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d195884.7199739243!2d32.76276475!3d39.903376550000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d347d520732db1%3A0xbdc57b0c0842b8d!2sAnkara!5e0!3m2!1sen!2sin!4v1674751584282!5m2!1sen!2sin" width="100%" height="280" style="border:0;border-radius:12px;" loading="lazy"></iframe>
          </div>
        </article>
      </section>
    </div>
  </main>

  <footer class="footer">
    <div class="footer-bottom"><div class="container">Copyright <span data-year></span> Unique Fashion.</div></div>
  </footer>
  <script src="js/site.js?v=20260217"></script>
</body>
</html>



