<?php
// setup.php

$host = 'localhost';
$username = 'root';
$password = ''; // Default Laragon password

try {
    // 1. Connect to MySQL Server (without selecting DB)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h1>CarWash Database Setup</h1>";

    // 2. Create Database
    echo "<p>⏳ Creating database 'carwash_booking'...</p>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS carwash_booking");
    echo "<p style='color: green;'>✅ Database created successfully.</p>";

    // 3. Select Database
    $pdo->exec("USE carwash_booking");

    // 4. Read SQL file
    $sqlFile = __DIR__ . '/sql/database.sql';
    if (file_exists($sqlFile)) {
        $sql = file_get_contents($sqlFile);

        // Remove the "CREATE DATABASE" and "USE" lines from sql file content if they exist, 
        // to avoid conflicts or just run it as is since we already switched context.
        // Actually, my sql file has 'CREATE DATABASE IF NOT EXISTS...' inside it too, 
        // but executing it via PDO::exec with multiple statements might require specific configuration 
        // or splitting statements.
        // Let's split by semicolon for safety in basic PDO usage.

        $statements = array_filter(array_map('trim', explode(';', $sql)));

        echo "<p>⏳ Importing tables...</p>";
        foreach ($statements as $stmt) {
            if (!empty($stmt)) {
                $pdo->exec($stmt);
            }
        }
        echo "<p style='color: green;'>✅ Tables imported successfully.</p>";

        echo "<hr>";
        echo "<h2>🎉 Setup Complete!</h2>";
        echo "<p>You can now delete this file and start using the website.</p>";
        echo "<a href='index.php' style='padding: 10px 20px; background: #FF7A00; color: white; text-decoration: none; border-radius: 5px;'>Go to Homepage</a>";
        echo " <a href='admin/login.php' style='padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;'>Go to Admin Panel</a>";

    } else {
        echo "<p style='color: red;'>❌ Error: SQL file not found at $sqlFile</p>";
    }

} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Connection Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in setup.php</p>";
}
?>