<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Perfume Shop - Welcome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Montserrat', sans-serif;
      animation: fadeIn 1s ease forwards;
    }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes fadeOut { from { opacity: 1; transform: translateY(0);} to { opacity: 0; transform: translateY(-50px);} }

    /* Hero section */
    .intro-section {
      height: 100vh;
      background: url('images/intro_bg.jpg') no-repeat center center/cover;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-align: center;
      position: relative;
    }
    .intro-overlay {
      position: absolute; top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
    }
    .intro-content {
      position: relative; z-index: 2;
    }
    .intro-content h1 {
      font-family: 'Playfair Display', serif;
      font-size: 3rem; margin-bottom: 20px;
    }
    .intro-content p { font-size: 1.2rem; margin-bottom: 30px; }
    .btn-shop {
      background-color: #000; color: #fff;
      font-weight: 600; padding: 12px 30px;
      border-radius: 5px; transition: all 0.3s ease;
      text-decoration: none; cursor: pointer;
    }
    .btn-shop:hover { background-color: #c5a880; color: #000; }

    /* Footer sections */
    section { padding: 60px 0; }
    #about { background-color: #1a2a3a; color: #fff; }
    #contact { background-color: #000; color: #fff; }

    /* Navbar styling */
.navbar {
  background-color: #1a2a3a !important;
  font-weight: 600;
}
.navbar .nav-link {
  color: #fff !important;
  margin-left: 15px;
  transition: color 0.3s ease;
}
.navbar .nav-link:hover,
.navbar .nav-link.active {
  color: #c5a880 !important;
}
.navbar-brand {
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem;
  color: #c5a880 !important;
}

  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="intro.php">Perfume Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="intro.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero / Intro -->
<div class="intro-section">
  <div class="intro-overlay"></div>
  <div class="intro-content">
    <h1>Most Popular Perfume Brands</h1>
    <p>Discover luxury fragrances that define elegance and individuality.</p>
    <a class="btn-shop" onclick="goToShop()">Shop Now</a>
  </div>
</div>

<!-- About Us -->
<section id="about" class="text-center">
  <div class="container">
    <h2>About Us</h2>
    <p class="mt-3">At Perfume Shop, we bring together timeless classics and modern fragrances.<br>
       Our mission is to provide luxurious scents that embody elegance and individuality.</p>
  </div>
</section>

<!-- Contact -->
<section id="contact" class="text-center">
  <div class="container">
    <h2>Contact</h2>
    <p class="mt-3">📍 597 Srinakarin Rd, Bangkok<br>
       📞 +66 800 123 456<br>
       ✉️ support@perfumeshop.com</p>
  </div>
</section>

<script>
function goToShop() {
  document.body.style.animation = "fadeOut 0.8s ease forwards";
  setTimeout(() => { window.location.href = "index.php"; }, 800);
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
