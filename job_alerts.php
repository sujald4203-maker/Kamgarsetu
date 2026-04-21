<?php
// ═══════════════════════════════════════════════════════
//  KamgarSetu — Job Alert Notification Helper
//  Called automatically when admin approves a job
//  Sends browser notifications to matching workers
// ═══════════════════════════════════════════════════════

function sendJobAlertToWorkers($conn, $job_id) {
    // Get job details
    $job = $conn->query("SELECT j.*, c.full_name as cname FROM jobs j JOIN contractors c ON j.contractor_id=c.id WHERE j.id=$job_id")->fetch_assoc();
    if (!$job) return;

    $trade = $job['trade_required'];
    $city  = $conn->real_escape_string($job['city']);
    $title = $conn->real_escape_string($job['title']);
    $wage  = number_format($job['daily_wage']);

    // Find ALL matching workers (same trade OR same city) who are available
    $workers = $conn->query("
        SELECT id, full_name, mobile, trade, city
        FROM workers
        WHERE is_active = 1
          AND is_available = 1
          AND (trade = '$trade' OR city LIKE '%$city%')
    ");

    if (!$workers) return;

    $notified = 0;
    while ($w = $workers->fetch_assoc()) {
        $msg = $conn->real_escape_string(
            "🆕 New Job Alert! \"$title\" — {$job['trade_required']} in {$job['city']} — ₹{$wage}/day posted by {$job['cname']}"
        );
        // Insert notification for each matching worker
        $conn->query("
            INSERT INTO notifications (user_type, user_id, message, link)
            VALUES ('worker', {$w['id']}, '$msg', 'worker/browse_jobs.php')
        ");
        $notified++;
    }
    return $notified;
}
?>
