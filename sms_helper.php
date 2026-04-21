<?php
// ═══════════════════════════════════════════════════════
//  KamgarSetu — SMS Notification Helper
//  Uses Fast2SMS API (fast2sms.com) — Best for India
//
//  SETUP STEPS:
//  1. Register FREE at: https://www.fast2sms.com/
//  2. Go to Dev API → Copy your API Key
//  3. Replace FAST2SMS_API_KEY below with your actual key
// ═══════════════════════════════════════════════════════

define('FAST2SMS_API_KEY', 'vI6naisxWSEx5pIgkPEL8ySzzLFPR1E2cN9kQFbVxp0G29WBMAqZ66WbPeJE');   // ← CHANGE THIS

/**
 * Send SMS via Fast2SMS Quick SMS (no DLT template needed for testing)
 */
function sendSMS($mobile, $message) {
    $mobile = preg_replace('/^(\+91|91)/', '', trim($mobile));

    $url  = 'https://www.fast2sms.com/dev/bulkV2';
    $data = [
        'route'   => 'q',
        'message' => $message,
        'language'=> 'english',
        'flash'   => 0,
        'numbers' => $mobile,
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($data),
        CURLOPT_HTTPHEADER     => [
            'authorization: ' . FAST2SMS_API_KEY,
            'Content-Type: application/json',
        ],
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);

    $response = curl_exec($ch);
    $err      = curl_error($ch);
    curl_close($ch);

    if ($err) {
        error_log("[KamgarSetu SMS] cURL error for $mobile: $err");
        return false;
    }

    $result = json_decode($response, true);
    if (isset($result['return']) && $result['return'] === true) {
        error_log("[KamgarSetu SMS] Sent to $mobile OK.");
        return true;
    }

    error_log("[KamgarSetu SMS] Failed for $mobile. Response: $response");
    return false;
}

// ═══════════════════════════════════════════════════════
//  SMS 1 — Worker gets SMS when contractor ACCEPTS them
// ═══════════════════════════════════════════════════════
function notifyWorkerAccepted($conn, $worker_id, $worker_mobile, $job_title, $contractor_name, $contractor_mobile) {

    // SMS to Worker
    $sms = "KamgarSetu: Congratulations! Your application for \"{$job_title}\" has been ACCEPTED by {$contractor_name}. Contact them: {$contractor_mobile}. Best of luck!";
    sendSMS($worker_mobile, $sms);

    // In-app Notification
    $msg = $conn->real_escape_string(
        "✅ Your application for \"{$job_title}\" was accepted! Contact contractor {$contractor_name} at 📞 {$contractor_mobile}"
    );
    $conn->query("INSERT INTO notifications (user_type, user_id, message, link)
                  VALUES ('worker', {$worker_id}, '$msg', 'worker/my_applications.php')");
}

// ═══════════════════════════════════════════════════════
//  SMS 2 — Contractor gets SMS when admin APPROVES job
// ═══════════════════════════════════════════════════════
function notifyContractorJobApproved($conn, $contractor_id, $contractor_mobile, $job_title) {

    // SMS to Contractor
    $sms = "KamgarSetu: Great news! Your job \"{$job_title}\" has been APPROVED by admin and is now LIVE. Workers can now apply!";
    sendSMS($contractor_mobile, $sms);

    // In-app Notification
    $msg = $conn->real_escape_string("✅ Your job \"{$job_title}\" has been approved and is now live!");
    $conn->query("INSERT INTO notifications (user_type, user_id, message, link)
                  VALUES ('contractor', {$contractor_id}, '$msg', 'contractor/my_jobs.php')");
}

// ═══════════════════════════════════════════════════════
//  SMS 3 — Workers get SMS when a new matching job posts
// ═══════════════════════════════════════════════════════
function notifyWorkersNewJob($conn, $job_id) {
    $job = $conn->query("SELECT j.*, c.full_name as cname FROM jobs j JOIN contractors c ON j.contractor_id=c.id WHERE j.id=$job_id")->fetch_assoc();
    if (!$job) return 0;

    $trade = $job['trade_required'];
    $city  = $conn->real_escape_string($job['city']);
    $title = $conn->real_escape_string($job['title']);
    $wage  = number_format($job['daily_wage']);

    // Find matching workers (same trade OR same city, active & available)
    $workers = $conn->query("
        SELECT id, full_name, mobile, trade, city
        FROM workers
        WHERE is_active = 1
          AND is_available = 1
          AND (trade = '$trade' OR city LIKE '%$city%')
    ");

    if (!$workers) return 0;

    $notified = 0;
    while ($w = $workers->fetch_assoc()) {

        // SMS to each matching Worker
        $sms = "KamgarSetu: New Job! \"{$job['title']}\" - {$job['trade_required']} in {$job['city']} - Rs.{$wage}/day. Login to apply now: www.fast2sms.com";
        sendSMS($w['mobile'], $sms);

        // In-app Notification
        $msg = $conn->real_escape_string("🆕 New Job Alert! \"{$title}\" — {$job['trade_required']} in {$job['city']} — ₹{$wage}/day posted by {$job['cname']}");
        $conn->query("INSERT INTO notifications (user_type, user_id, message, link)
                      VALUES ('worker', {$w['id']}, '$msg', 'worker/browse_jobs.php')");
        $notified++;
    }
    return $notified;
}
?>