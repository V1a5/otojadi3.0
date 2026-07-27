<?php
session_start();
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

require_once "../../process/dbcontroller.php";
require_once '../../vendor/autoload.php'; 
require_once '../../process/midtrans_config.php';

$isLoggedIn = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
$user_id = $isLoggedIn ? $_SESSION['iduser'] : null;


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_search'])) {
    $_SESSION['search'] = trim($_POST['search']);
    header('Location: ../client/search.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Plans - Otojadi</title>
    <link rel="stylesheet" href="../../css/Subs-style.css">
    <link rel="stylesheet" href="../../css/index copy.css" />
    <link rel="icon" href="../../public/images/logo-otojadi.png" type="image/gif" sizes="16x16">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
    <?php
    // --- PHP DYNAMIC DATA ---
    $nama_toko = "Otojadi"; // Brand name

    $paket = [
        '1' => ['harga_per_bulan' => 9000, 'total' => 9000, 'best_value' => false],
        '3' => ['harga_per_bulan' => 8333, 'total' => 25000, 'best_value' => false],
        '6' => ['harga_per_bulan' => 8000, 'total' => 48000, 'best_value' => true], // 6 months is the best value
        '12' => ['harga_per_bulan' => 8166, 'total' => 98000, 'best_value' => false]
    ];
    ?>

    <header class="navbar">
        <div class="nav-left">
            <a href="../../index.php"><img src="../../public/images/nav_logo.png" alt="Logo OtoJadi" class="logo"></a>
        </div>
        <form method="POST" class="search-bar">
            <input type="text" id="search" name="search" placeholder="Search templates..." />
            <button type="submit" name="submit_search">
                <i data-lucide="search"></i>
            </button>
        </form>
        <nav>
            <ul>
                <?php if ($isLoggedIn): ?>
                <li><a href="../client/myworkspace.php"><i class="fas fa-briefcase"></i>Workspace</a></li>
                <li class="nav-item dropdown">
                    <a href="#" id="profileDropdown" class="dropdown-toggle">
                        <i class="fas fa-user"></i>Profile
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../client/profile.php">Profile</a></li>
                        <li><a class="dropdown-item" style="color:red;" href="../../logout.php">Logout</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li><a href="../client/cart.php"><i class="fas fa-shopping-cart"></i>Cart</a></li>
                <li><a href="../../login.php"><i class="fas fa-sign-in-alt"></i>Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>



    <div class="announcement-bar">
        GET UNLIMITED ACCESS TO ALL TEMPLATES
    </div>

    <div class="container">

        <div class="header-section">
            <h1>Full Access to all Professional Templates</h1>
            <p>Choose the subscription plan that best suits your design needs.</p>
        </div>

        <div class="pricing-grid">

            <div class="pricing-card">
                <h2>1 Month</h2>
                <div class="price">
                    <?php echo "Rp " . number_format($paket['1']['harga_per_bulan'], 0, ',', '.'); ?>
                    <span>/month</span>
                </div>
                <div class="price-total">
                    Billed once at Rp <?php echo number_format($paket['1']['total'], 0, ',', '.'); ?>
                </div>

                <ul class="features-list">
                    <li><span class="icon">&#10003;</span> Unlimited downloads access</li>
                    <li><span class="icon">&#10003;</span> Hundreds of templates</li>
                    <li><span class="icon">&#10003;</span> 100% easily editable templates</li>
                    <li><span class="icon">&#10003;</span> Professional & modern designs</li>
                    <li><span class="icon">&#10003;</span> Simple commercial license</li>
                    <li><span class="icon">&#10003;</span> New templates added weekly</li>
                </ul>
                <a href="#" class="btn-subscribe" onclick="selectPlan(event, '1 Month')">Start Subscribing</a>
            </div>

            <div class="pricing-card">
                <h2>3 Months</h2>
                <div class="price">
                    <?php echo "Rp " . number_format($paket['3']['harga_per_bulan'], 0, ',', '.'); ?>
                    <span>/month</span>
                </div>
                <div class="price-total">
                    Billed every 3 months at Rp <?php echo number_format($paket['3']['total'], 0, ',', '.'); ?>
                </div>

                <ul class="features-list">
                    <li><span class="icon">&#10003;</span> Unlimited downloads access</li>
                    <li><span class="icon">&#10003;</span> Hundreds of templates</li>
                    <li><span class="icon">&#10003;</span> 100% easily editable templates</li>
                    <li><span class="icon">&#10003;</span> Professional & modern designs</li>
                    <li><span class="icon">&#10003;</span> Simple commercial license</li>
                    <li><span class="icon">&#10003;</span> New templates added weekly</li>
                </ul>
                <a href="#" class="btn-subscribe" onclick="selectPlan(event, '3 Months')">Start Subscribing</a>
            </div>

            <div class="pricing-card best-value">
                <div class="best-value-badge">BEST VALUE</div>
                <h2>6 Months</h2>
                <div class="price">
                    <?php echo "Rp " . number_format($paket['6']['harga_per_bulan'], 0, ',', '.'); ?>
                    <span>/month</span>
                </div>
                <div class="price-total">
                    Billed every 6 months at Rp <?php echo number_format($paket['6']['total'], 0, ',', '.'); ?>
                </div>

                <ul class="features-list">
                    <li><span class="icon">&#10003;</span> Unlimited downloads access</li>
                    <li><span class="icon">&#10003;</span> Hundreds of templates</li>
                    <li><span class="icon">&#10003;</span> 100% easily editable templates</li>
                    <li><span class="icon">&#10003;</span> Professional & modern designs</li>
                    <li><span class="icon">&#10003;</span> Simple commercial license</li>
                    <li><span class="icon">&#10003;</span> New templates added weekly</li>
                </ul>
                <a href="#" class="btn-subscribe" onclick="selectPlan(event, '6 Months')">Start Subscribing</a>
            </div>

            <div class="pricing-card">
                <h2>12 Months</h2>
                <div class="price">
                    <?php echo "Rp " . number_format($paket['12']['harga_per_bulan'], 0, ',', '.'); ?>
                    <span>/month</span>
                </div>
                <div class="price-total">
                    Billed every 12 months at Rp <?php echo number_format($paket['12']['total'], 0, ',', '.'); ?>
                </div>

                <ul class="features-list">
                    <li><span class="icon">&#10003;</span> Unlimited downloads access</li>
                    <li><span class="icon">&#10003;</span> Hundreds of templates</li>
                    <li><span class="icon">&#10003;</span> 100% easily editable templates</li>
                    <li><span class="icon">&#10003;</span> Professional & modern designs</li>
                    <li><span class="icon">&#10003;</span> Simple commercial license</li>
                    <li><span class="icon">&#10003;</span> New templates added weekly</li>
                </ul>
                <a href="#" class="btn-subscribe" onclick="selectPlan(event, '12 Months')">Start Subscribing</a>
            </div>

        </div> </div> <div class="trust-section-wrapper">
        
        <div class="trust-section-grid">
            <div class="column">
                <h3>Trusted Payment Methods</h3>
                <p>We accept all popular Indonesian payment methods. Quick and easy.</p>
                <div class="payment-methods">
                    <img class="payment-logo-img" title="QRIS" alt="QRIS" src="../../public/images/qris.jpg">
                    <img class="payment-logo-img" title="DANA" alt="DANA" src="../../public/images/dana.jpeg">
                    <img class="payment-logo-img" title="ShopeePay" alt="ShopeePay" src="../../public/images/spay.jpg">
                    <img class="payment-logo-img" title="OVO" alt="OVO" src="../../public/images/ovo.jpeg">
                </div>
            </div>
            <div class="column">
                <h3>Secure Payments</h3>
                <p>All transactions are processed through a secure and certified encrypted payment gateway, ensuring your financial data's safety.</p>
            </div>
            <div class="column">
                <h3>Cancel Anytime</h3>
                <p>No long-term contracts. You can easily cancel your subscription anytime through your account page.</p>
            </div>
        </div>

        
    </div> <div class="faq-container">
        <h2>Frequently Asked Questions (FAQs)</h2>

        <details class="faq-item">
            <summary>What is Otojadi?</summary>
            <div>
                <p>Otojadi is a subscription platform providing unlimited download access to thousands of professional, 100% editable presentation templates (PowerPoint & Google Slides) for your business, academic, and creative needs.</p>
            </div>
        </details>

        <details class="faq-item">
            <summary>Are there any download limits?</summary>
            <div>
                <p>None! As long as you have an active subscription, you can download as many templates as you need with no daily, weekly, or monthly limits.</p>
            </div>
        </details>

        <details class="faq-item">
            <summary>How does the licensing work?</summary>
            <div>
                <p>Every template you download comes with a simple commercial license. You are free to use them for personal projects and client projects. However, you are not allowed to resell or redistribute the original template files.</p>
            </div>
        </details>

        <details class="faq-item">
            <summary>Can I cancel at any time?</summary>
            <div>
                <p>Absolutely. You can cancel your plan at any time. If you cancel, you can still use your account and all downloaded templates until the end of your current billing period.</p>
            </div>
        </details>

    </div> 
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= $_ENV['MIDTRANS_CLIENT_KEY'] ?? getenv('MIDTRANS_CLIENT_KEY')?>"></script>

    <script>
    // Pastikan ini mengambil status login dari PHP
    const IS_LOGGED_IN = <?php echo $isLoggedIn ? 'true' : 'false'; ?>; 

    function selectPlan(event, plan) {
        event.preventDefault();

        // --- 1. Pengecekan Login ---
        if (!IS_LOGGED_IN) {
            alert("Harap login terlebih dahulu untuk melakukan pembayaran.");
            // Arahkan ke halaman login
            window.location.href = '../../login.php'; 
            return;
        }
        
        // Dapatkan tombol yang diklik
        const btns = document.querySelectorAll(".btn-subscribe");
        
        // Nonaktifkan semua tombol dan tampilkan loading
        btns.forEach(b => {
             // Simpan teks asli
            if (!b.originalText) b.originalText = b.innerHTML; 
            b.disabled = true;
            b.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        });

        // Hapus elemen loading yang lama jika ada (optional)
        document.getElementById("loadingText")?.remove();


        fetch("../../process/snap_token.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ plan: plan })
        })
        .then(async res => {
            const data = await res.json();

            if (!res.ok) {
                throw new Error(data.error || "Unknown Error");
            }

            return data;
        })
        .then(data => {
            // Aktifkan kembali tombol di sini hanya jika gagal mendapatkan token
            if (!data.snapToken) {
                 btns.forEach(b => {
                    b.disabled = false;
                    b.innerHTML = b.originalText;
                });
                alert("Failed to get payment token: " + (data.error || "Unknown Error"));
                return;
            }

            // --- 2. Panggil Snap dengan Callbacks ---
            snap.pay(data.snapToken, {
                onSuccess: function(result) {
                    window.location.href =
                    "../success.php?payment=success";
                },

                onPending: function(result) {
                    alert("Pembayaran masih menunggu konfirmasi.");
                    window.location.href =
                    "../client/profile.php?payment=pending";
                },

                onError: function(result) {
                    alert("Pembayaran gagal.");
                    window.location.href =
                    "../subscribe/subscribe.php?payment=failed";
                },

                onClose: function() {
                    btns.forEach(b => {
                        b.disabled = false;
                        b.innerHTML = b.originalText;
                    });
                }

            });
        })
        .catch(err => {
            // Aktifkan kembali tombol jika ada fetch/network error
            btns.forEach(b => {
                b.disabled = false;
                b.innerHTML = b.originalText;
            });
            alert("Error Jaringan: " + err.message);
        });
    }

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
                <a href="../../index.php">Home</a>
                <span>|</span>
                <a href="mailto:otojadi@gmail.com">Help Center</a>
                <span>|</span>
                <a href="#" onclick="openPopup('licensePopup')">License Terms</a>
                <span>|</span>
                <a href="#" onclick="openPopup('termsPopup')">Terms & Conditions</a>
            </div>

      <div class="footer-social">
          <a href="https://www.instagram.com/otojadi/"><i data-lucide="instagram"></i></a>
          <a href="https://x.com/otojadi_cuan?s=20"><i data-lucide="twitter"></i></a>
          <a href="https://www.facebook.com/profile.php?id=61582317293988"><i data-lucide="facebook"></i></a>
      </div>
      </div>

      <p class="footer-copy">
      © 2025 OtoJadi. Trademarks and brands are the property of their respective owners.
      </p>
  </footer>
</html>

<script>
    lucide.createIcons();
    // PENTING: Gunakan konstanta global yang sudah didefinisikan di atas
    // const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>; 
    
    function showLoginPrompt() {
        document.getElementById('loginPrompt').style.display = 'flex';
    }

    function closeLoginPrompt() {
        document.getElementById('loginPrompt').style.display = 'none';
    }

    <?php if ($isLoggedIn): ?>
    document.addEventListener('DOMContentLoaded', function() {
        const dropdown = document.getElementById('profileDropdown');
        const dropdownMenu = dropdown.nextElementSibling;
        
        dropdown.addEventListener('click', function(e) {
            e.preventDefault();
            dropdownMenu.classList.toggle('show');
        });
        
        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.remove('show');
            }
        });
    });
    <?php endif; ?>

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