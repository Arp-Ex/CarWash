<?php
// admin/print_invoice.php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die("Access Denied");
}

$id = $_GET['id'] ?? null;
if (!$id)
    die("Booking ID required");

try {
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
    $stmt->execute([$id]);
    $booking = $stmt->fetch();
} catch (PDOException $e) {
    die("Error");
}

if (!$booking)
    die("Booking not found");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $booking['id'] ?></title>
    <style>
        body {
            font-family: monospace;
            padding: 20px;
            max-width: 300px;
            margin: 0 auto;
            color: #000;
        }

        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .total {
            border-top: 2px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h2 style="margin:0;">CARWASH</h2>
        <p style="margin:0;">Jalan Raya No. 123<br>Telp: 0812-3456-7890</p>
    </div>

    <div class="item">
        <span>ID Booking:</span>
        <span>#<?= $booking['id'] ?></span>
    </div>
    <div class="item">
        <span>Tanggal:</span>
        <span><?= $booking['booking_date'] ?></span>
    </div>
    <div class="item">
        <span>Pelanggan:</span>
        <span><?= substr($booking['customer_name'], 0, 15) ?></span>
    </div>

    <br>

    <div class="item">
        <span><?= $booking['wash_package'] ?></span>
    </div>
    <div class="item" style="font-size: 10px; color: #555;">
        <span><?= $booking['car_type'] ?></span>
    </div>

    <div class="total item">
        <span>TOTAL</span>
        <span>
            <?php
            // Simple price logic for display
            if (strpos($booking['wash_package'], 'Regular') !== false)
                echo "Rp 50.000";
            elseif (strpos($booking['wash_package'], 'Premium') !== false)
                echo "Rp 100.000";
            elseif (strpos($booking['wash_package'], 'Complete') !== false)
                echo "Rp 250.000";
            else
                echo "Rp -";
            ?>
        </span>
    </div>

    <div class="footer">
        <p>Terima Kasih atas Kunjungan Anda!</p>
    </div>

    <button onclick="window.print()" class="no-print"
        style="width:100%; padding: 10px; margin-top: 20px; cursor: pointer;">Cetak Struk</button>

    <script>
        window.onload = function () { window.print(); }
    </script>
</body>

</html>