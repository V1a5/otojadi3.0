<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Successful | OtoJadi</title>
  <link rel="stylesheet" href="../css/success.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/index copy.css" />
  <link rel="icon" href=" ../public/images/logo-otojadi.png" type="image/gif" sizes="16x16">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <header class="navbar">
      <div class="nav-left">
          <a href="../index.php"><img src="../public/images/nav_logo.png" alt="Logo OtoJadi" class="logo"></a>
      </div>
  </header>

  <section class="payment-success">
    <img src="../public/images/success-icon.png" alt="Success">
    <h2>Payment Successful!</h2>
    <p>Thank you for subscribing to OtoJadi.</p>
    <p>
        Thank you for subscribing to <strong>OtoJadi Premium</strong>.
    </p>

    <p>
        Your payment has been successfully verified and your subscription
        is now active.
    </p>

    <div class="payment-info">

        <div class="info-item">
            <span>Status</span>
            <strong style="color:#16a34a;">
                Active
            </strong>
        </div>

    </div>

    <a href="client/myworkspace.php" class="btn-select">
        Go to My Workspace
    </a>
  </section>

  <script>

    const params = new URLSearchParams(window.location.search);

    document.getElementById("orderId").innerText =
    params.get("order_id") ?? "-";
  </script>
</body>

<div id="licensePopup" class="popup-wrapper">
    <div class="popup-box">
        <h2>License Terms</h2>
        <p>Syarat lisensi ini mengatur penggunaan layanan OtoJadi. Dengan berlangganan, Anda mendapatkan hak untuk menggunakan seluruh template premium selama masa aktif langganan.</p>

        <h3>1. Hak Penggunaan</h3>
        <p>Pengguna berhak memakai semua template premium selama subscription aktif.</p>

        <h3>2. Pembatasan</h3>
        <p>Dilarang mendistribusikan ulang atau menjual template tanpa izin tertulis.</p>

        <h3>3. Tanggung Jawab</h3>
        <p>Kami tidak bertanggung jawab atas kerugian yang timbul dari penyalahgunaan template.</p>

        <button class="close-btn" onclick="closePopup('licensePopup')">Close</button>
    </div>
</div>

<!-- Popup Terms & Conditions -->
<div id="termsPopup" class="popup-wrapper">
    <div class="popup-box">
        <h2>Terms & Conditions</h2>
        <p>Dengan menggunakan layanan OtoJadi, Anda setuju pada syarat berikut:</p>

        <h3>1. Subscription</h3>
        <p>Langganan berlaku bulanan dan memberi akses penuh ke semua template premium.</p>

        <h3>2. Pembayaran</h3>
        <p>Pembayaran tidak dapat dikembalikan (non-refundable).</p>

        <h3>3. Akun</h3>
        <p>Pengguna wajib menjaga keamanan akun dan tidak membagikan akses ke pihak lain.</p>

        <button class="close-btn" onclick="closePopup('termsPopup')">Close</button>
    </div>
</div>
<footer class="footer-otojadi">
      <div class="footer-top">
      <div class="footer-links">
          <a href="../index.php">Home</a>
          <span>|</span>
          <a href="mailto:otojadi@gmail.com">Help Center</a>
          <span>|</span>
          <a href="#" onclick="openPopup('licensePopup')">License Terms</a>
          <span>|</span>
          <a href="#" onclick="openPopup('termsPopup')">Terms & Conditions</a>
      </div>

      <div class="footer-social">
          <a href="https://www.instagram.com/otojadi/"><i data-lucide="instagram"></i></a>
          <a href="#"><i data-lucide="twitter"></i></a>
          <a href="https://www.facebook.com/profile.php?id=61582317293988"><i data-lucide="facebook"></i></a>
      </div>
      </div>

      <p class="footer-copy">
      © 2025 OtoJadi. Trademarks and brands are the property of their respective owners.
      </p>
</footer>
</html>
<script>
  function openPopup(id) {
    document.getElementById(id).style.display = "flex";
    }

    function closePopup(id) {
        document.getElementById(id).style.display = "none";
    }

    // Close if clicked outside
    window.onclick = function(e) {
        document.querySelectorAll(".popup-wrapper").forEach(popup => {
            if (e.target === popup) popup.style.display = "none";
        });
    }
</script>