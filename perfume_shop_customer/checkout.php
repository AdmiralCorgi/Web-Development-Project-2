<?php
session_start();
include "db.php";

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Cart is empty. <a href='index.php'>Shop now</a>");
}

$full_name = $_POST['full_name'];
$phone = $_POST['phone'];
$email = $_POST['email'];

/* Insert customer */
$stmt = $conn->prepare("INSERT INTO customers (full_name,phone,email) VALUES (?,?,?)");
$stmt->bind_param("sss", $full_name, $phone, $email);
$stmt->execute();
$customer_id = $conn->insert_id;

/* Create order */
$conn->query("INSERT INTO orders (customer_id,total) VALUES ($customer_id,0)");
$order_id = $conn->insert_id;

/* Add items */
$total = 0;
foreach ($_SESSION['cart'] as $pid => $qty) {
    $res = $conn->query("SELECT unit_price FROM products WHERE product_id=$pid");
    $price = $res->fetch_assoc()['unit_price'];
    $line = $price * $qty;
    $total += $line;
    $conn->query("INSERT INTO order_items (order_id,product_id,qty,unit_price) VALUES ($order_id,$pid,$qty,$price)");
    $conn->query("UPDATE products SET stock_qty=stock_qty-$qty WHERE product_id=$pid");
}

/* Update total */
$conn->query("UPDATE orders SET total=$total WHERE order_id=$order_id");

/* Clear cart */
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Confirmation - Perfume Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css"/>
  <style>
    body {
      overflow-x: hidden;
    }
    .page-transition {
      animation: slideInRight 0.6s ease;
    }
    @keyframes slideInRight {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    .thankyou-card {
      background-color: #111;
      border: none;
      border-radius: 10px;
      color: #fff;
      padding: 2rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
    .thankyou-card h2 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      color: #c5a880;
    }
    .btn-home {
      background-color: #c5a880;
      color: #000;
      font-weight: 600;
      border-radius: 0;
    }
    .btn-home:hover {
      background-color: #a68d6d;
      color: #fff;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php" onclick="setTransition('left')">Perfume Shop</a>
  </div>
</nav>

<div class="page-transition">
<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh; margin-top:-60px;">
  <div class="thankyou-card text-center">
    <h2>Thank you for your order!</h2>
    <p class="mt-3">Your order ID is <strong>#<?=$order_id?></strong></p>
    <p>We’ll send a confirmation email to <strong><?=$email?></strong>.</p>
    <a href="index.php" onclick="setTransition('left')" class="btn btn-home mt-4">← Back to Home</a>
  </div>
</div>
</div>

<script>
function setTransition(direction) {
  if (direction === 'left') {
    document.body.classList.add('slide-from-left');
  }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
