<?php
// login.php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_phone'] = $user['phone']; // Store for autofill

            header("Location: index.php");
            exit;
        } else {
            $error = "Email atau password salah.";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Member - CarWash</title>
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
            max-width: 400px;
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
                    <a href="register.php">Daftar</a>
                </div>
                <button id="theme-toggle" class="theme-toggle">🌙</button>
            </div>
        </div>
    </nav>

    <div class="auth-container" style="padding-top: 80px;">
        <div class="card auth-card animate-up visible">
            <div class="text-center mb-4">
                <h2>Selamat Datang</h2>
                <p>Masuk untuk mengelola booking Anda.</p>
            </div>

            <?php if ($error): ?>
                <div
                    style="background: #FF453A; color: white; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="email@contoh.com">
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
                </div>

                <div class="text-center mt-4">
                    <p style="font-size: 0.9rem;">Belum punya akun? <a href="register.php"
                            style="color: var(--primary-orange); text-decoration: none;">Daftar</a></p>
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