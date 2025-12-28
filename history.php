<?php
// history.php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$bookings = [];

try {
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $bookings = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking - CarWash</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .badge {
            display: inline-block;
        }
    </style>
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
                <!-- Mobile Menu Content (Inside nav-links) -->
                <div class="nav-links d-lg-none">
                    <div style="padding: 10px 0; border-bottom: 1px solid rgba(128,128,128,0.1); margin-bottom: 10px;">
                        Hi, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
                    </div>
                    <a href="index.php">Beranda</a>
                    <a href="booking.php">Booking Baru</a>
                    <a href="logout.php" style="color: #FF453A;">Logout</a>
                </div>

                <!-- Desktop Menu Content -->
                <div class="desktop-menu">
                    <span style="margin-right: 20px;">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <a href="booking.php" class="btn btn-primary" style="padding: 8px 20px; font-size: 14px; margin-right: 10px;">+ Booking</a>
                    <a href="logout.php" class="btn btn-secondary" style="padding: 8px 20px; font-size: 14px;">Logout</a>
                </div>

                <button id="theme-toggle" class="theme-toggle" style="margin-left: 20px;">🌙</button>
            </div>
        </div>
    </nav>

    <div class="container animate-up" style="padding-top: 120px; padding-bottom: 60px;">
        <div class="text-center mb-4">
            <h1>Riwayat Booking</h1>
            <p>Daftar pesanan cuci mobil Anda.</p>
        </div>

        <div class="card" style="padding: 0; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: rgba(128,128,128,0.1);">
                    <tr>
                        <th style="padding: 15px; text-align: left;">Tanggal</th>
                        <th style="padding: 15px; text-align: left;">Mobil & Paket</th>
                        <th style="padding: 15px; text-align: left;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="3" class="text-center" style="padding: 40px;">Belum ada riwayat booking.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $b): ?>
                            <tr style="border-bottom: 1px solid rgba(128,128,128,0.1);">
                                <td style="padding: 15px;">
                                    <strong><?= date('d M Y', strtotime($b['booking_date'])) ?></strong><br>
                                    <span
                                        style="font-size: 0.9rem; color: var(--text-secondary);"><?= date('H:i', strtotime($b['booking_time'])) ?></span>
                                </td>
                                <td style="padding: 15px;">
                                    <?= htmlspecialchars($b['wash_package']) ?><br>
                                    <span
                                        style="font-size: 0.9rem; color: var(--text-secondary);"><?= htmlspecialchars($b['car_type']) ?></span>
                                </td>
                                <td style="padding: 15px;">
                                    <?php
                                    $statusClass = 'badge-pending';
                                    if ($b['status'] == 'confirmed')
                                        $statusClass = 'badge-confirmed';
                                    if ($b['status'] == 'completed')
                                        $statusClass = 'badge-completed';
                                    if ($b['status'] == 'cancelled')
                                        $statusClass = 'badge-cancelled';
                                    ?>
                                    <span class="badge <?= $statusClass ?>"><?= ucfirst($b['status']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>