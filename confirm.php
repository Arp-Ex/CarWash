<?php
// confirm.php
require_once 'config/database.php';

$id = $_GET['id'] ?? null;
$booking = null;

if ($id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        $booking = $stmt->fetch();
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

if (!$booking) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Diterima - CarWash</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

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
                    <?php else: ?>
                        <a href="login.php">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container animate-up"
        style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding-top: 80px;">
        <div class="card" style="max-width: 500px; width: 100%; text-align: center;">
            <div style="font-size: 60px; margin-bottom: 20px;">🎉</div>
            <h1 style="font-size: 2rem; margin-bottom: 10px;">Booking Berhasil!</h1>
            <p>Terima kasih <strong><?= htmlspecialchars($booking['customer_name']) ?></strong>, pesanan Anda telah kami
                terima.</p>

            <div
                style="background-color: var(--bg-color); padding: 20px; border-radius: 16px; margin: 30px 0; text-align: left;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span style="color: var(--text-secondary);">ID Booking</span>
                    <strong>#<?= $booking['id'] ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span style="color: var(--text-secondary);">Tanggal</span>
                    <strong><?= $booking['booking_date'] ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span style="color: var(--text-secondary);">Jam</span>
                    <strong><?= $booking['booking_time'] ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span style="color: var(--text-secondary);">Paket</span>
                    <strong><?= $booking['wash_package'] ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: var(--text-secondary);">Status</span>
                    <span class="badge badge-pending">Menunggu Konfirmasi</span>
                </div>
            </div>

            <p style="font-size: 0.9rem;">Silakan datang 10 menit sebelum jadwal. Pembayaran dilakukan di lokasi.</p>

            <div class="mt-4">
                <a href="index.php" class="btn btn-secondary" style="width: 100%;">Kembali ke Beranda</a>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>