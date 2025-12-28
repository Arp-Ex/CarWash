<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarWash - Booking Cuci Mobil Modern</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container nav-container">
            <div class="d-flex align-center">
                <button id="mobile-menu-btn" class="mobile-menu-btn">☰</button>
                <a href="index.php" class="logo">Car<span>Wash</span></a>
            </div>
            <div class="d-flex align-center">
                <div class="nav-links">
                    <a href="index.php">Beranda</a>
                    <a href="booking.php">Booking</a>
                    <?php session_start();
                    if (isset($_SESSION['user_id'])): ?>
                        <a href="history.php">Akun Saya</a>
                        <a href="logout.php" style="color: #FF453A;">Logout</a>
                    <?php else: ?>
                        <a href="login.php">Login / Daftar</a>
                    <?php endif; ?>
                </div>
                <button id="theme-toggle" class="theme-toggle" aria-label="Toggle Dark Mode">🌙</button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="container animate-up"
        style="padding-top: 140px; padding-bottom: 80px; min-height: 80vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
        <div class="text-center" style="max-width: 800px;">
            <p class="animate-up stagger-1"
                style="text-transform: uppercase; letter-spacing: 2px; font-weight: 600; color: var(--primary-orange); margin-bottom: 10px;">
                Premium Auto Care</p>
            <h1 class="animate-up stagger-2" style="margin-bottom: 24px;">Booking Cuci Mobil<br><span
                    style="color: var(--text-secondary);">Cepat &
                    Modern.</span></h1>
            <p class="animate-up stagger-3"
                style="font-size: 1.25rem; margin-bottom: 40px; color: var(--text-secondary);">
                Rasakan pengalaman mencuci mobil terbaik dengan teknologi terkini dan pelayanan profesional. Hemat waktu
                Anda dengan booking online.
            </p>
            <div class="d-flex gap-2 justify-center animate-up stagger-3">
                <a href="booking.php" class="btn btn-primary">Book Now</a>
                <a href="#features" class="btn btn-secondary">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </header>

    <!-- Pricing / Packages Section -->
    <section id="pricing" class="container" style="padding-bottom: 100px;">
        <div class="text-center mb-4 animate-up">
            <h2 style="margin-bottom: 10px;">Paket Premium</h2>
            <p>Pilih perawatan terbaik untuk kendaraan Anda.</p>
        </div>

        <div class="d-flex" style="flex-wrap: wrap; gap: 30px; justify-content: center;">

            <!-- Basic -->
            <div class="card pricing-card animate-up stagger-1" style="flex: 1; min-width: 300px;">
                <h3>Regular Wash</h3>
                <div class="price-tag">50K <span>/ Mobil</span></div>
                <ul style="list-style: none; text-align: left; margin: 20px 0; color: var(--text-secondary);">
                    <li style="margin-bottom: 10px;">✅ Cuci Body Hidrolik</li>
                    <li style="margin-bottom: 10px;">✅ Semir Ban</li>
                    <li style="margin-bottom: 10px;">✅ Vacuum Interior Std</li>
                </ul>
                <a href="booking.php" class="btn btn-secondary" style="width: 100%;">Pilih Paket</a>
            </div>

            <!-- Best Value -->
            <div class="card pricing-card popular animate-up stagger-2" style="flex: 1; min-width: 300px;">
                <h3>Premium Wax</h3>
                <div class="price-tag">100K <span>/ Mobil</span></div>
                <ul style="list-style: none; text-align: left; margin: 20px 0; color: var(--text-secondary);">
                    <li style="margin-bottom: 10px;">✅ <strong>Semua Regular</strong></li>
                    <li style="margin-bottom: 10px;">✅ Premium Wax Polish</li>
                    <li style="margin-bottom: 10px;">✅ Glass Cleaner</li>
                    <li style="margin-bottom: 10px;">✅ Interior Detailing</li>
                </ul>
                <a href="booking.php" class="btn btn-primary" style="width: 100%;">Pilih Paket</a>
            </div>

            <!-- Complete -->
            <div class="card pricing-card animate-up stagger-3" style="flex: 1; min-width: 300px;">
                <h3>Complete Detailing</h3>
                <div class="price-tag">250K <span>/ Mobil</span></div>
                <ul style="list-style: none; text-align: left; margin: 20px 0; color: var(--text-secondary);">
                    <li style="margin-bottom: 10px;">✅ <strong>Semua Premium</strong></li>
                    <li style="margin-bottom: 10px;">✅ Engine Degreasing</li>
                    <li style="margin-bottom: 10px;">✅ Jamur Kaca</li>
                    <li style="margin-bottom: 10px;">✅ Fogging Bakteri</li>
                </ul>
                <a href="booking.php" class="btn btn-secondary" style="width: 100%;">Pilih Paket</a>
            </div>

        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="container" style="padding-bottom: 100px;">
        <div class="d-flex" style="flex-wrap: wrap; gap: 30px; justify-content: center;">
            <div class="card" style="flex: 1; min-width: 300px;">
                <h3 style="margin-bottom: 10px;">⚡ Cepat & Efisien</h3>
                <p>Tidak perlu antre lama. Booking slot waktu Anda dan kami akan siap melayani saat Anda tiba.</p>
            </div>
            <div class="card" style="flex: 1; min-width: 300px;">
                <h3 style="margin-bottom: 10px;">✨ Hasil Premium</h3>
                <p>Menggunakan sampo pH-balanced dan microfiber premium untuk menjaga kilau cat mobil Anda.</p>
            </div>
            <div class="card" style="flex: 1; min-width: 300px;">
                <h3 style="margin-bottom: 10px;">📱 Mudah Diakses</h3>
                <p>Booking dari mana saja melalui smartphone Anda. Antarmuka modern yang nyaman di mata.</p>
            </div>
        </div>
    </section>

    <footer class="text-center" style="padding: 40px 0; color: var(--text-secondary); font-size: 0.9rem;">
        &copy; <?php echo date('Y'); ?> CarWash Indonesia. Designed with style.
    </footer>

    <script src="assets/js/script.js"></script>
</body>

</html>