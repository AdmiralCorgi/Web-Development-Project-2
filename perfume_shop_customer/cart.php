<?php
session_start();
include "db.php";

/* Handle add to cart */
if (isset($_POST['add_to_cart'])) {
    $pid = (int)$_POST['product_id'];
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (!isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid] = 0;
    $_SESSION['cart'][$pid]++;

}

/* Handle remove */
if (isset($_GET['remove'])) {
    $pid = (int)$_GET['remove'];
    unset($_SESSION['cart'][$pid]);
}

/* Load cart */
$cart = $_SESSION['cart'] ?? [];
$productData = [];
$total = 0;
if ($cart) {
    $ids = implode(",", array_keys($cart));
    $res = $conn->query("SELECT * FROM products WHERE product_id IN ($ids)");
    while ($row = $res->fetch_assoc()) {
        $row['qty'] = $cart[$row['product_id']];
        $row['line_total'] = $row['unit_price'] * $row['qty'];
        $total += $row['line_total'];
        $productData[] = $row;
    }
}
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart - Perfume Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css"/>
  <style>
    body { overflow-x: hidden; }
    .page-transition { animation: slideInRight 0.6s ease; }
    body.slide-from-left .page-transition { animation: slideInLeft 0.6s ease; }
    @keyframes slideInRight { from {transform:translateX(100%);opacity:0;} to {transform:translateX(0);opacity:1;} }
    @keyframes slideInLeft { from {transform:translateX(-100%);opacity:0;} to {transform:translateX(0);opacity:1;} }
    .cart-table { background-color:#111; color:#fff; border-radius:10px; }
    .cart-total { font-size:1.2rem; font-weight:bold; color:#c5a880; }
    .btn-remove { background:none; border:none; color:#c5a880; font-weight:bold; cursor:pointer; }
    .btn-remove:hover { color:#fff; }

    .btn-black {
      background-color: #000;
      color: #fff !important;
      font-weight: 600;
      border: none;
      border-radius: 5px;
      padding: 10px 18px;
      transition: all 0.3s ease;
    }
    .btn-black:hover {
      background-color: #c5a880; /* gold */
      color: #000 !important;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php" onclick="setTransition('left')">Perfume Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php#top" onclick="setTransition('left')">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="cart.php">Cart (<?= $cartCount ?>)</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#about" onclick="setTransition('left')">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#contact" onclick="setTransition('left')">Contact</a></li>
      </ul>
      <button id="themeToggle" class="btn btn-sm btn-light ms-3">Toggle Theme</button>

    </div>
  </div>
</nav>

<div class="page-transition">
<div class="container py-5" style="margin-top:80px;">
  <h2 class="text-center mb-4">🛒 Your Cart</h2>

  <?php if (!$cart): ?>
    <p class="text-center text-muted">Your cart is empty.</p>
    <div class="text-center mt-3">
      <a href="index.php" onclick="setTransition('left')" class="btn btn-black">← Continue Shopping</a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-dark cart-table align-middle">
        <thead>
          <tr><th>Product</th><th>Qty</th><th>Price</th><th>Line Total</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach ($productData as $p): ?>
            <tr>
              <td><?= $p['product_name']?></td>
              <td><?= $p['qty']?></td>
              <td>$<?= $p['unit_price']?></td>
              <td>$<?= $p['line_total']?></td>
              <td><a href="?remove=<?=$p['product_id']?>" class="btn-remove">✕</a></td>
            </tr>
          <?php endforeach; ?>
          <tr>
            <td colspan="3" class="text-end">Total:</td>
            <td colspan="2" class="cart-total">$<?= $total?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Continue + Place Order -->
    <div class="d-flex justify-content-between mt-4">
      <a href="index.php" onclick="setTransition('left')" class="btn btn-black">← Continue Shopping</a>
      <button type="submit" form="checkoutForm" class="btn btn-black">Place Order</button>
    </div>

    <!-- Checkout Form -->
    <form id="checkoutForm" method="post" action="checkout.php" class="bg-light p-4 rounded mt-4">
      <div class="mb-2"><input name="full_name" class="form-control" placeholder="Full Name" required></div>
      <div class="mb-2"><input name="phone" class="form-control" placeholder="Phone"></div>
      <div class="mb-2"><input name="email" type="email" class="form-control" placeholder="Email"></div>
    </form>
  <?php endif; ?>
</div>
</div>

<script>
function setTransition(direction) {
  if (direction === 'left') document.body.classList.add('slide-from-left');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// --- Theme preference cookie ---
function getCookie(n){return document.cookie.split('; ').map(v=>v.split('=')).find(p=>p[0]===n)?.[1]}
function setCookie(n,v,days){const d=new Date();d.setTime(d.getTime()+days*24*60*60*1000);document.cookie=`${n}=${v};expires=${d.toUTCString()};path=/`}
function applyTheme(){ 
  if(getCookie('theme')==='dark'){ 
    document.body.classList.add('bg-dark','text-light'); 
  } else { 
    document.body.classList.remove('bg-dark','text-light'); 
  } 
}
document.getElementById('themeToggle')?.addEventListener('click',()=>{
  const t=getCookie('theme')==='dark'?'light':'dark'; 
  setCookie('theme',t,365); 
  applyTheme();
});
applyTheme();
</script>

</body>
</html>
