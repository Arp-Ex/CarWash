<?php
// admin/dashboard.php
session_start();
require_once '../config/database.php';

// Cek Login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $id = $_POST['booking_id'];

        if ($_POST['action'] === 'update_status') {
            $status = $_POST['status'];
            $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
            $stmt->execute([$id]);
        }

        header("Location: dashboard.php");
        exit;
    }

    // Handle Logout
    if (isset($_POST['logout'])) {
        session_destroy();
        header("Location: login.php");
        exit;
    }
}

// Fetch Bookings
try {
    $stmt = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC");
    $bookings = $stmt->fetchAll();

    // Calculate Statistics
    $total_bookings = count($bookings);
    $pending_bookings = 0;
    $total_revenue = 0;

    foreach ($bookings as $b) {
        if ($b['status'] == 'pending')
            $pending_bookings++;

        // Simple revenue logic based on package name
        if ($b['status'] == 'completed') {
            if (strpos($b['wash_package'], 'Regular') !== false)
                $total_revenue += 50000;
            elseif (strpos($b['wash_package'], 'Premium') !== false)
                $total_revenue += 100000;
            elseif (strpos($b['wash_package'], 'Complete') !== false)
                $total_revenue += 250000;
        }
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Helper function for WhatsApp
function format_wa($phone)
{
    $phone = preg_replace('/[^0-9]/', '', $phone);
    if (substr($phone, 0, 1) == '0') {
        $phone = '62' . substr($phone, 1);
    }
    return $phone;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CarWash</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--bg-card);
            padding: 20px;
            border-radius: 16px;
            box-shadow: var(--shadow);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-color);
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--bg-card);
            border-radius: 16px;
            overflow: hidden;
        }

        th,
        td {
            text-align: left;
            padding: 16px;
            vertical-align: middle;
        }

        th {
            background-color: rgba(128, 128, 128, 0.1);
            font-weight: 600;
        }

        tr:not(:last-child) {
            border-bottom: 1px solid rgba(128, 128, 128, 0.1);
        }

        .action-btn {
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 5px;
            color: white;
            transition: opacity 0.2s;
        }

        .action-btn:hover {
            opacity: 0.8;
        }

        .btn-wa {
            background: #25D366;
        }

        .btn-print {
            background: #007AFF;
        }

        .btn-delete {
            background: #FF453A;
        }

        .status-select {
            padding: 6px;
            border-radius: 8px;
            border: 1px solid rgba(128, 128, 128, 0.2);
            background: var(--bg-color);
            color: var(--text-color);
            cursor: pointer;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container nav-container">
            <div class="d-flex align-center">
                <button id="mobile-menu-btn" class="mobile-menu-btn">☰</button>
                <a href="dashboard.php" class="logo">Admin<span>Panel</span></a>
            </div>
            <div class="d-flex align-center">
                <!-- Mobile Menu (in nav-links) -->
                <div class="nav-links d-lg-none">
                    <div style="padding: 10px 0; border-bottom: 1px solid rgba(128,128,128,0.1); margin-bottom: 10px;">
                        Hi, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>
                    </div>
                    <?php if (isset($error)) {
                        echo "<div style='color:red;'>$error</div>";
                    } ?>
                    <form method="POST" style="margin: 0; width: 100%;">
                        <button type="submit" name="logout"
                            style="background:none; border:none; color: #FF453A; font-size: 18px; cursor: pointer; display: block; width: 100%; text-align: center; padding: 10px;">Logout</button>
                    </form>
                </div>

                <!-- Desktop Menu -->
                <div class="desktop-menu">
                    <span style="margin-right: 20px;">Hi, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
                    <form method="POST" style="margin: 0;">
                        <button type="submit" name="logout" class="btn btn-secondary"
                            style="padding: 8px 20px; font-size: 14px;">Logout</button>
                    </form>
                </div>

                <button id="theme-toggle" class="theme-toggle" style="margin-left: 20px;">🌙</button>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 100px; padding-bottom: 60px;">

        <!-- Stats Row -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Booking</div>
                <div class="stat-value"><?= $total_bookings ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Perlu Diproses</div>
                <div class="stat-value" style="color: #FFD60A;"><?= $pending_bookings ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Estimasi Pendapatan</div>
                <div class="stat-value" style="color: #32D74B;">Rp <?= number_format($total_revenue, 0, ',', '.') ?>
                </div>
            </div>
        </div>

        <div class="dashboard-header">
            <div>
                <h2>Daftar Booking Terbaru</h2>
            </div>
        </div>

        <div class="card table-responsive" style="padding: 0;">
            <table>
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Pelanggan</th>
                        <th>Paket & Mobil</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="6" class="text-center" style="padding: 40px;">Belum ada booking masuk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td>#<?= $booking['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($booking['customer_name']) ?></strong><br>
                                    <span
                                        style="font-size: 0.85rem; color: var(--text-secondary);"><?= htmlspecialchars($booking['phone_number']) ?></span>
                                </td>
                                <td>
                                    <?= htmlspecialchars($booking['wash_package']) ?><br>
                                    <span style="font-size: 0.85rem; color: var(--text-secondary);">Using:
                                        <?= htmlspecialchars($booking['car_type']) ?></span>
                                </td>
                                <td>
                                    <?= date('d M', strtotime($booking['booking_date'])) ?><br>
                                    <span
                                        style="font-weight: 600;"><?= date('H:i', strtotime($booking['booking_time'])) ?></span>
                                </td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                        <input type="hidden" name="action" value="update_status">
                                        <select name="status" class="status-select" onchange="this.form.submit()">
                                            <option value="pending" <?= $booking['status'] == 'pending' ? 'selected' : '' ?>>🟡
                                                Pending</option>
                                            <option value="confirmed" <?= $booking['status'] == 'confirmed' ? 'selected' : '' ?>>🔵
                                                Confirmed</option>
                                            <option value="completed" <?= $booking['status'] == 'completed' ? 'selected' : '' ?>>🟢
                                                Completed</option>
                                            <option value="cancelled" <?= $booking['status'] == 'cancelled' ? 'selected' : '' ?>>🔴
                                                Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td style="white-space: nowrap;">
                                    <a href="https://wa.me/<?= format_wa($booking['phone_number']) ?>?text=Halo Kak <?= urlencode($booking['customer_name']) ?>, booking cuci mobil Anda sudah kami terima."
                                        target="_blank" class="action-btn btn-wa" title="Chat WhatsApp">
                                        💬
                                    </a>
                                    <a href="print_invoice.php?id=<?= $booking['id'] ?>" target="_blank"
                                        class="action-btn btn-print" title="Cetak Struk">
                                        🖨️
                                    </a>
                                    <form method="POST" onsubmit="return confirm('Hapus booking ini?');"
                                        style="display: inline;">
                                        <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button type="submit" class="action-btn btn-delete" title="Hapus">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>

</html>