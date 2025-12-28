<?php
// booking.php
session_start();
require_once 'config/database.php';

// Auto-fill data if logged in
$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? '';
$user_phone = $_SESSION['user_phone'] ?? '';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $car_type = htmlspecialchars($_POST['car_type']);
    $package = htmlspecialchars($_POST['package']);
    $date = htmlspecialchars($_POST['date']);
    $time = htmlspecialchars($_POST['time']);

    if ($name && $phone && $date && $time) {
        try {
            // Insert with user_id if logged in
            $stmt = $pdo->prepare("INSERT INTO bookings (customer_name, phone_number, car_type, wash_package, booking_date, booking_time, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $phone, $car_type, $package, $date, $time, $user_id])) {
                $booking_id = $pdo->lastInsertId();
                header("Location: confirm.php?id=" . $booking_id);
                exit;
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    } else {
        $error = "Mohon lengkapi semua kolom.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - CarWash</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
        }
    </style>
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
                    <a href="booking.php" style="color: var(--primary-orange);">Booking</a>
                    <a href="admin/login.php">Admin</a>
                </div>
                <button id="theme-toggle" class="theme-toggle">🌙</button>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 120px; padding-bottom: 60px;">
        <div class="form-container">
            <div class="text-center mb-4">
                <h1>Buat Booking</h1>
                <p>Isi formulir di bawah untuk reservasi jadwal cuci mobil.</p>
            </div>

            <?php if ($error): ?>
                <div class="card" style="border-left: 4px solid #FF453A; margin-bottom: 20px; padding: 15px;">
                    <p style="margin: 0; color: #FF453A;"><?= $error ?></p>
                </div>
            <?php endif; ?>

            <div class="card">
                <form action="" method="POST">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Budi Santoso"
                            value="<?= $user_name ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="tel" name="phone" class="form-control" required placeholder="0812xxxxxx"
                            value="<?= $user_phone ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Mobil</label>
                        <select name="car_type" class="form-control">
                            <option value="Small (LCGC)">Small (Agya, Brio, dll)</option>
                            <option value="Medium (MPV/Sedan)">Medium (Avanza, Civic, dll)</option>
                            <option value="Large (SUV/Luxury)">Large (Pajero, Alphard, dll)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Paket Cuci</label>
                        <select name="package" class="form-control">
                            <option value="Regular Wash">Regular Wash - Rp 50.000</option>
                            <option value="Premium Wax">Premium Wax - Rp 100.000</option>
                            <option value="Complete Detailing">Complete Detailing - Rp 250.000</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="date" class="form-control" required
                                min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label">Jam</label>
                            <input type="time" name="time" class="form-control" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Konfirmasi Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>