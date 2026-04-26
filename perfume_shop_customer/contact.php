<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Contact Us - Perfume Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  
  <link rel="stylesheet" href="styles.css" />
  <style>
    .contact-card { max-width: 680px; margin: 100px auto 40px auto; }
  </style>
</head>
<body>
  
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">Perfume Shop</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
        </ul>
        <!-- Theme toggle button (cookie preference) -->
        <button id="themeToggle" class="btn btn-sm btn-light ms-3">Toggle Theme</button>
      </div>
    </div>
  </nav>

  <div class="container contact-card">
    <div class="card shadow">
      <div class="card-body">
        <h3 class="mb-3">Contact Us</h3>
        <p class="text-muted">Have a question? Send us a message and we’ll get back to you.</p>

        <form id="contactForm" novalidate>
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required minlength="2" />
            <div class="invalid-feedback">Please enter your name (at least 2 characters).</div>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required />
            <div class="invalid-feedback">Please enter a valid email.</div>
          </div>

          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="5" required minlength="10"></textarea>
            <div class="invalid-feedback">Please enter at least 10 characters.</div>
          </div>

          <button class="btn btn-dark" type="submit">Send</button>
          <span id="status" class="ms-3"></span>
        </form>
      </div>
    </div>
  </div>

  <!-- Theme cookie + Fetch submit -->
  <script>
    // --- Cookie helpers for theme preference
    function getCookie(n){
      return document.cookie.split('; ').map(v => v.split('=')).find(p => p[0] === n)?.[1];
    }
    function setCookie(n, v, days){
      const d = new Date();
      d.setTime(d.getTime() + days*24*60*60*1000);
      document.cookie = `${n}=${v};expires=${d.toUTCString()};path=/`;
    }
    function applyTheme(){
      if(getCookie('theme') === 'dark'){
        document.body.classList.add('bg-dark','text-light');
      } else {
        document.body.classList.remove('bg-dark','text-light');
      }
    }
    document.getElementById('themeToggle').addEventListener('click', () => {
      const t = getCookie('theme') === 'dark' ? 'light' : 'dark';
      setCookie('theme', t, 365);
      applyTheme();
    });
    applyTheme();

    // --- Contact form validation + Fetch submission
    const form = document.getElementById('contactForm');
    const statusSpan = document.getElementById('status');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      // HTML5 + Constraint API
      if(!form.checkValidity()){
        form.classList.add('was-validated');
        return;
      }

      statusSpan.textContent = 'Sending...';

      try{
        const payload = {
          name: form.name.value.trim(),
          email: form.email.value.trim(),
          message: form.message.value.trim()
        };

        const res = await fetch('contact_submit.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'fetch'
          },
          body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (data.success){
          statusSpan.textContent = '✅ Message sent!';
          form.reset();
          form.classList.remove('was-validated');
        } else {
          statusSpan.textContent = '❌ ' + (data.error || 'Failed to send.');
        }
      }catch(err){
        statusSpan.textContent = '❌ Network error.';
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
