<?php
// ═══════════════════════════════════════════════════════
//  KamgarSetu — Admin Setup Script
//  Run this ONCE in browser: http://localhost/kamgarsetu/setup_admin.php
//  It will create/reset the admin account with correct password
// ═══════════════════════════════════════════════════════

require_once 'includes/config.php';

// You can change these before running
$username  = 'admin';
$password  = 'Admin@123';
$email     = 'admin@kamgarsetu.in';
$full_name = 'Super Admin';

// Generate correct bcrypt hash RIGHT HERE on your XAMPP server
$hashed = password_hash($password, PASSWORD_BCRYPT);

// Delete old admin if exists, then insert fresh
$conn->query("DELETE FROM admins WHERE username='$username'");
$result = $conn->query("INSERT INTO admins (username, email, password, full_name, role, is_active)
                        VALUES ('$username', '$email', '$hashed', '$full_name', 'superadmin', 1)");

if ($result) {
    echo "
    <html>
    <head>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #1A1A2E; color: #F0F4FF;
               display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .box { background: #0F3460; border-radius: 16px; padding: 40px; max-width: 420px;
               text-align: center; border: 1px solid rgba(255,107,0,.3); }
        h2 { color: #00C896; margin-bottom: 10px; }
        .cred { background: rgba(255,255,255,.05); border-radius: 10px; padding: 16px; margin: 20px 0; }
        .label { font-size: .8rem; color: #8892B0; margin-bottom: 4px; }
        .val { font-size: 1.1rem; font-weight: 700; color: #FF6B00; }
        a { display: inline-block; margin-top: 20px; padding: 12px 28px; background: #FF6B00;
            color: #fff; border-radius: 10px; text-decoration: none; font-weight: 700; }
        .warn { color: #FF4757; font-size: .82rem; margin-top: 14px; }
    </style>
    </head>
    <body>
    <div class='box'>
        <h2>✅ Admin Setup Complete!</h2>
        <p style='color:#8892B0'>Your admin account has been created successfully.</p>
        <div class='cred'>
            <div class='label'>USERNAME</div>
            <div class='val'>$username</div>
        </div>
        <div class='cred'>
            <div class='label'>PASSWORD</div>
            <div class='val'>$password</div>
        </div>
        <a href='index.php'>Go to Login Page →</a>
        <div class='warn'>⚠️ Delete this file (setup_admin.php) after use for security!</div>
    </div>
    </body>
    </html>
    ";
} else {
    echo "<h2 style='color:red;font-family:sans-serif;padding:30px'>❌ Error: " . $conn->error . "</h2>";
}
?>
