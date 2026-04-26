<?php
session_start();
include "db.php";

/* Handle add to cart without redirect */
if (isset($_POST['add_to_cart'])) {
    $pid = (int)$_POST['product_id'];
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (!isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid] = 0;
    $_SESSION['cart'][$pid]++;
    
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        $cartCount = array_sum($_SESSION['cart']);
        header('Content-Type: application/json');
        echo json_encode(['ok' => true, 'cartCount' => $cartCount]);
        exit;
    }
}

/* Load products */
$products = $conn->query("SELECT * FROM products WHERE is_active=1");
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Perfume Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css"/>
  <style>
    body { overflow-x: hidden; }
    .page-transition { animation: slideInLeft 0.6s ease; }
    body.slide-from-right .page-transition { animation: slideInRight 0.6s ease; }
    @keyframes slideInLeft { from {transform:translateX(-100%);opacity:0;} to {transform:translateX(0);opacity:1;} }
    @keyframes slideInRight { from {transform:translateX(100%);opacity:0;} to {transform:translateX(0);opacity:1;} }

    /* Sticky Checkout Button */
    .btn-checkout {
      position: sticky;
      bottom: 20px;
      float: right;
      right: 20px;
      background-color: #000;
      color: #fff;
      font-weight: 600;
      border: none;
      padding: 12px 20px;
      border-radius: 10px;
      z-index: 1000;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      transition: all 0.3s ease;
    }
    .btn-checkout:hover {
      background-color: #c5a880; /* gold */
      color: #000;
    }
  </style>

  <style>
body {
  opacity: 0;
  animation: fadeInPage 0.8s ease forwards;
}
@keyframes fadeInPage {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>


</head>
<body id="top">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#top">Perfume Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item"><a class="nav-link active" href="#top">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php" onclick="setTransition('right')">Cart (<span id="cartCount"><?= $cartCount ?></span>)</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
    <button id="themeToggle" class="btn btn-sm btn-light ms-3">Toggle Theme</button>


      </ul>
   
    </div>
  </div>
</nav>

<div class="page-transition">
<!-- Hero -->
<section class="hero text-center text-light">
  <div class="container py-5">
    <h1 class="mb-3">Unleash Your Senses</h1>
    <p class="lead mb-4">Discover Exquisite Fragrances That Captivate</p>
  </div>
  <div class="wave"></div>
</section>

<!-- Products -->
<section id="shop" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">Shop Signature Perfumes</h2>
    <div class="row g-4">
      <?php while($p=$products->fetch_assoc()): ?>
        <div class="col-md-3">
          <div class="card product-card h-100">
            <div class="position-relative">
              <img src="<?= $p['image_url']?>" class="card-img-top" alt="<?= $p['product_name']?>">
            </div>
            <div class="card-body text-center">
              <h5 class="card-title"><?= $p['product_name']?></h5>
              <p class="card-text"><?= $p['description']?></p>
              <p class="price">$<?= $p['unit_price']?> — <?= $p['size_ml']?>ml</p>
            </div>
            <div class="card-footer text-center">
              <form method="post">
                <input type="hidden" name="product_id" value="<?=$p['product_id']?>">
                <button type="submit" name="add_to_cart" class="btn btn-dark w-100" data-add data-id="<?=$p['product_id']?>">Add to Cart</button>
              </form>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- About Us -->
<section id="about" class="py-5 text-center text-light" style="background-color:#1a2a3a;">
  <div class="container">
    <h2>About Us</h2>
    <p class="mt-3">At Perfume Shop, we bring together timeless classics and modern fragrances.  
    Our mission is to provide luxurious scents that embody elegance and individuality.</p>
  </div>
</section>

<!-- Contact -->
<section id="contact" class="py-5 text-center bg-dark text-light">
  <div class="container">
    <h2>Contact</h2>
    <p class="mt-3">📍 597 Srinakarin Rd, Bangkok<br>
    📞 +66 800 123 456<br>
    ✉️ support@perfumeshop.com</p>
  </div>
</section>
</div>

<!-- Sticky Checkout Button -->
<a href="cart.php" onclick="setTransition('right')" class="btn btn-checkout">
  Proceed to Checkout 🛒
</a>

<script>
function setTransition(direction) {
  if (direction === 'right') document.body.classList.add('slide-from-right');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// --- Theme preference cookie ---
function getCookie(n){return document.cookie.split('; ').map(v=>v.split('=')).find(p=>p[0]===n)?.[1]}
function setCookie(n,v,days){const d=new Date();d.setTime(d.getTime()+days*24*60*60*1000);document.cookie=`${n}=${v};expires=${d.toUTCString()};path=/`}
function applyTheme(){ if(getCookie('theme')==='dark'){ document.body.classList.add('bg-dark','text-light'); } else { document.body.classList.remove('bg-dark','text-light'); } }
document.getElementById('themeToggle')?.addEventListener('click',()=>{const t=getCookie('theme')==='dark'?'light':'dark'; setCookie('theme',t,365); applyTheme();});
applyTheme();

// --- AJAX add-to-cart using Fetch API ---
document.addEventListener('click', async (e)=>{
  const btn = e.target.closest('button[data-add]');
  if(!btn) return;
  e.preventDefault();
  const pid = btn.getAttribute('data-id');

  const formData = new FormData();
  formData.append('add_to_cart', '1');
  formData.append('product_id', pid);

  const res = await fetch('index.php', {
    method: 'POST',
    headers: { 'X-Requested-With': 'fetch' },
    body: formData
  });

  try {
    const data = await res.json();
    if (data.ok){
      const badge = document.getElementById('cartCount');
      if (badge) badge.textContent = data.cartCount;
      btn.textContent = 'Added ✓';
      setTimeout(()=>btn.textContent='Add to Cart', 900);
    }
  } catch (_) {
    // If JSON parse fails, fallback likely did a normal post; ignore.
  }
});
</script>

</body>
</html>
