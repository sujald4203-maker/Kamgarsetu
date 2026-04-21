<?php
// ─────────────────────────────────────────
//  KamgarSetu — Database Configuration
//  File: includes/config.php
// ─────────────────────────────────────────

define('DB_HOST',     'localhost');
define('DB_USER',     'root');
define('DB_PASS',     '');           // XAMPP default: empty password
define('DB_NAME',     'kamgarsetu');
define('SITE_NAME',   'KamgarSetu');
define('SITE_URL',    'http://localhost:8080/kamgarsetu');
define('UPLOAD_PATH', __DIR__ . '/../uploads/profiles/');

// Connect
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("<h2 style='color:red;font-family:sans-serif;padding:30px'>
         ❌ Database Connection Failed: " . $conn->connect_error . "<br>
         <small>Make sure XAMPP MySQL is running and you've imported database.sql</small>
         </h2>");
}
$conn->set_charset("utf8mb4");

// Session
if (session_status() === PHP_SESSION_NONE) session_start();

// Helper: Sanitize input
function clean($data) {
    global $conn;
    return htmlspecialchars(strip_tags(trim($conn->real_escape_string($data))));
}

// Helper: Redirect
function redirect($url) {
    header("Location: " . SITE_URL . "/" . $url);
    exit;
}

// Helper: Flash message
function setFlash($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $color = $f['type'] === 'success' ? '#00C896' : ($f['type'] === 'error' ? '#FF4757' : '#FF6B00');
        echo "<div style='background:{$color};color:#fff;padding:12px 20px;border-radius:10px;
              margin:10px 0;font-family:sans-serif;font-weight:600'>{$f['msg']}</div>";
    }
}

// Auth guards
function requireWorker() {
    if (!isset($_SESSION['worker_id'])) { header("Location: ../index.php"); exit; }
}
function requireContractor() {
    if (!isset($_SESSION['contractor_id'])) { header("Location: ../index.php"); exit; }
}
function requireAdmin() {
    if (!isset($_SESSION['admin_id'])) { header("Location: ../admin/login.php"); exit; }
}
?>
