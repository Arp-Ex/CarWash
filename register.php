<?php
// register.php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Password tidak cocok.";
    } else {
        try {
            // Check email
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->rowCount() > 0) {
                $error = "Email sudah terdaftar.";
            } else {
                // Insert
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password_hash) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$name, $email, $phone, $hash])) {
                    $success = "Registrasi berhasil! Silakan login.";
                    // Optional: Auto login
                } else {
                    $error = "Gagal mendaftar.";
                }
            }
        } catch (PDOException $e) {
            $error = "System Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - CarWash</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-card {
            width: 100%;
            max-width: 450px;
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
                    <a href="login.php">Login</a>
                </div>
                <button id="theme-toggle" class="theme-toggle">🌙</button>
            </div>
        </div>
    </nav>

    <div class="auth-container" style="padding-top: 80px;">
        <div class="card auth-card animate-up visible">
            <div class="text-center mb-4">
                <h2>Buat Akun</h2>
                <p>Bergabung untuk kemudahan booking.</p>
            </div>

            <?php if ($error): ?>
                <div
                    style="background: #FF453A; color: white; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div
                    style="background: #32D74B; color: white; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <?= $success ?> <a href="login.php" style="color: white; font-weight: bold;">Login disini</a>.
                </div>
                <script>setTimeout(() => wind o w.location.href = 'login.php', 2000);</script>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required placeholder="Nama Anda">
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="email@contoh.com">
                </div>

                <div class="form-group">
                    <label class="form-label">No. WhatsApp</label>
                    <input type="tel" name="phone" class="form-control" required placeholder="08123xxx">
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar Sekarang</button>
                </div>

                <div class="text-center mt-4">
                    <p style="font-size: 0.9rem;">Sudah punya akun? <a href="login.php"
                            style="color: var(--primary-orange); text-decoration: none;">Login</a></p>
                    <a href="index.php"
                        style="color: var(--text-secondary); text-decoration: none; font-size: 0.9rem;">&larr; Kembali
                        ke Beranda</a>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>