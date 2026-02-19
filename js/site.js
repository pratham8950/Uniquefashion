(function () {
  const CART_KEY = 'uf_cart';
  const WISHLIST_KEY = 'uf_wishlist';
  const SHIPPING_FEE = 10;

  const menuBtn = document.querySelector('[data-menu]');
  const nav = document.querySelector('.nav-links');
  const yearNode = document.querySelector('[data-year]');
  const body = document.body;

  if (yearNode) {
    yearNode.textContent = new Date().getFullYear();
  }

  if (menuBtn && nav) {
    menuBtn.addEventListener('click', function () {
      nav.classList.toggle('open');
      body.classList.toggle('nav-open', nav.classList.contains('open'));
    });

    document.addEventListener('click', function (e) {
      const inside = nav.contains(e.target) || menuBtn.contains(e.target);
      if (!inside) {
        nav.classList.remove('open');
        body.classList.remove('nav-open');
      }
    });

    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        nav.classList.remove('open');
        body.classList.remove('nav-open');
      });
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 1000) {
        nav.classList.remove('open');
        body.classList.remove('nav-open');
      }
    });
  }

  function readStore(key) {
    try {
      const raw = localStorage.getItem(key);
      return raw ? JSON.parse(raw) : [];
    } catch (err) {
      return [];
    }
  }

  function writeStore(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
  }

  function formatPrice(value) {
    return '$' + Number(value || 0).toFixed(2);
  }

  function toast(message) {
    const old = document.querySelector('.toast');
    if (old) {
      old.remove();
    }

    const node = document.createElement('div');
    node.className = 'toast';
    node.textContent = message;
    document.body.appendChild(node);

    setTimeout(function () {
      node.remove();
    }, 1800);
  }

  function productFromNode(target) {
    const productNode = target.closest('[data-product-id]');
    if (!productNode) return null;

    const id = productNode.dataset.productId;
    const name = productNode.dataset.productName || 'Product';
    const price = Number(productNode.dataset.productPrice || 0);
    const image = productNode.dataset.productImage || '';

    if (!id) return null;

    return {
      id: id,
      name: name,
      price: price,
      image: image
    };
  }

  function updateBadges() {
    const cart = readStore(CART_KEY);
    const wishlist = readStore(WISHLIST_KEY);

    const cartCount = cart.reduce(function (sum, item) {
      return sum + Number(item.quantity || 1);
    }, 0);

    document.querySelectorAll('[data-badge="cart"]').forEach(function (node) {
      node.textContent = String(cartCount);
    });

    document.querySelectorAll('[data-badge="wishlist"]').forEach(function (node) {
      node.textContent = String(wishlist.length);
    });
  }

  function addToCart(product) {
    const cart = readStore(CART_KEY);
    const found = cart.find(function (item) {
      return item.id === product.id;
    });

    if (found) {
      found.quantity = Number(found.quantity || 1) + 1;
    } else {
      cart.push({
        id: product.id,
        name: product.name,
        price: product.price,
        image: product.image,
        quantity: 1
      });
    }

    writeStore(CART_KEY, cart);
    updateBadges();
    renderCartPage();
    toast('Added to cart');
  }

  function toggleWishlist(product) {
    const list = readStore(WISHLIST_KEY);
    const index = list.findIndex(function (item) {
      return item.id === product.id;
    });

    if (index >= 0) {
      list.splice(index, 1);
      writeStore(WISHLIST_KEY, list);
      updateBadges();
      renderWishlistPage();
      toast('Removed from wishlist');
      syncWishlistButtons();
      return;
    }

    list.push({
      id: product.id,
      name: product.name,
      price: product.price,
      image: product.image
    });

    writeStore(WISHLIST_KEY, list);
    updateBadges();
    renderWishlistPage();
    toast('Saved to wishlist');
    syncWishlistButtons();
  }

  function syncWishlistButtons() {
    const list = readStore(WISHLIST_KEY);
    const set = new Set(list.map(function (item) { return item.id; }));

    document.querySelectorAll('[data-add-wishlist]').forEach(function (btn) {
      const productNode = btn.closest('[data-product-id]');
      if (!productNode) return;

      const exists = set.has(productNode.dataset.productId);
      btn.textContent = exists ? 'Wishlisted' : 'Wishlist';
    });
  }

  function bindProductActions() {
    document.querySelectorAll('[data-add-cart]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        const product = productFromNode(e.currentTarget);
        if (product) {
          addToCart(product);
        }
      });
    });

    document.querySelectorAll('[data-add-wishlist]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        const product = productFromNode(e.currentTarget);
        if (product) {
          toggleWishlist(product);
        }
      });
    });
  }

  function renderCartPage() {
    const bodyNode = document.getElementById('cart-items-body');
    if (!bodyNode) return;

    const emptyNode = document.getElementById('cart-empty');
    const subtotalNode = document.getElementById('cart-subtotal');
    const shippingNode = document.getElementById('cart-shipping');
    const totalNode = document.getElementById('cart-total');
    const clearBtn = document.getElementById('clear-cart');

    const cart = readStore(CART_KEY);

    if (clearBtn) {
      clearBtn.onclick = function () {
        writeStore(CART_KEY, []);
        updateBadges();
        renderCartPage();
        toast('Cart cleared');
      };
    }

    if (cart.length === 0) {
      bodyNode.innerHTML = '';
      if (emptyNode) emptyNode.style.display = 'block';
      if (subtotalNode) subtotalNode.textContent = '$0.00';
      if (shippingNode) shippingNode.textContent = '$0.00';
      if (totalNode) totalNode.textContent = '$0.00';
      return;
    }

    if (emptyNode) emptyNode.style.display = 'none';

    bodyNode.innerHTML = cart.map(function (item) {
      const qty = Number(item.quantity || 1);
      const total = qty * Number(item.price || 0);

      return '<tr>' +
        '<td>' + item.name + '</td>' +
        '<td>' + formatPrice(item.price) + '</td>' +
        '<td><input class="qty-input" type="number" min="1" value="' + qty + '" data-cart-qty="' + item.id + '"></td>' +
        '<td>' + formatPrice(total) + '</td>' +
        '<td><div class="table-actions"><button class="btn btn-outline" type="button" data-remove-cart="' + item.id + '">Remove</button></div></td>' +
        '</tr>';
    }).join('');

    bodyNode.querySelectorAll('[data-cart-qty]').forEach(function (input) {
      input.addEventListener('change', function () {
        const id = this.dataset.cartQty;
        const value = Math.max(1, Number(this.value || 1));
        const next = readStore(CART_KEY).map(function (item) {
          if (item.id === id) {
            item.quantity = value;
          }
          return item;
        });

        writeStore(CART_KEY, next);
        updateBadges();
        renderCartPage();
      });
    });

    bodyNode.querySelectorAll('[data-remove-cart]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const id = this.dataset.removeCart;
        const next = readStore(CART_KEY).filter(function (item) {
          return item.id !== id;
        });

        writeStore(CART_KEY, next);
        updateBadges();
        renderCartPage();
        toast('Removed from cart');
      });
    });

    const subtotal = cart.reduce(function (sum, item) {
      return sum + Number(item.price || 0) * Number(item.quantity || 1);
    }, 0);
    const shipping = subtotal > 0 ? SHIPPING_FEE : 0;
    const total = subtotal + shipping;

    if (subtotalNode) subtotalNode.textContent = formatPrice(subtotal);
    if (shippingNode) shippingNode.textContent = formatPrice(shipping);
    if (totalNode) totalNode.textContent = formatPrice(total);
  }

  function renderWishlistPage() {
    const bodyNode = document.getElementById('wishlist-items-body');
    if (!bodyNode) return;

    const emptyNode = document.getElementById('wishlist-empty');
    const list = readStore(WISHLIST_KEY);

    if (list.length === 0) {
      bodyNode.innerHTML = '';
      if (emptyNode) emptyNode.style.display = 'block';
      return;
    }

    if (emptyNode) emptyNode.style.display = 'none';

    bodyNode.innerHTML = list.map(function (item) {
      return '<tr>' +
        '<td>' + item.name + '</td>' +
        '<td>' + formatPrice(item.price) + '</td>' +
        '<td><div class="table-actions">' +
        '<button class="btn btn-primary" type="button" data-move-to-cart="' + item.id + '">Move to Cart</button>' +
        '<button class="btn btn-outline" type="button" data-remove-wishlist="' + item.id + '">Remove</button>' +
        '</div></td>' +
        '</tr>';
    }).join('');

    bodyNode.querySelectorAll('[data-remove-wishlist]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const id = this.dataset.removeWishlist;
        const next = readStore(WISHLIST_KEY).filter(function (item) {
          return item.id !== id;
        });

        writeStore(WISHLIST_KEY, next);
        updateBadges();
        renderWishlistPage();
        syncWishlistButtons();
        toast('Removed from wishlist');
      });
    });

    bodyNode.querySelectorAll('[data-move-to-cart]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const id = this.dataset.moveToCart;
        const listNow = readStore(WISHLIST_KEY);
        const item = listNow.find(function (x) { return x.id === id; });
        if (!item) return;

        addToCart(item);

        const next = listNow.filter(function (x) {
          return x.id !== id;
        });

        writeStore(WISHLIST_KEY, next);
        updateBadges();
        renderWishlistPage();
        syncWishlistButtons();
      });
    });
  }

  bindProductActions();
  updateBadges();
  syncWishlistButtons();
  renderCartPage();
  renderWishlistPage();
})();
