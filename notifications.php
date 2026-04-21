<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireWorker();
$wid = $_SESSION['worker_id'];
$worker = $conn->query("SELECT * FROM workers WHERE id=$wid")->fetch_assoc();

// Mark all as read when page opens
$conn->query("UPDATE notifications SET is_read=1 WHERE user_type='worker' AND user_id=$wid");

// Get all notifications
$notifs = $conn->query("SELECT * FROM notifications WHERE user_type='worker' AND user_id=$wid ORDER BY created_at DESC LIMIT 50");
$notifArr = [];
if ($notifs) while ($n = $notifs->fetch_assoc()) $notifArr[] = $n;
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Notifications – KamgarSetu</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/>
</head>
<body>
<nav>
  <a href="../index.php" class="logo">Kamgar<span>Setu</span></a>
  <div class="nav-user">
    <?= langSwitcher('navbar') ?>
    <span>👷 <?= htmlspecialchars($worker['full_name']) ?></span>
    <a href="logout.php" class="nav-logout"><?= t('logout') ?></a>
  </div>
</nav>
<div class="dash-wrap">
  <div class="sidebar">
    <div class="sidebar-logo">Kamgar<span>Setu</span></div>
    <nav>
      <a href="dashboard.php">🏠 <?= t('dashboard') ?></a>
      <a href="browse_jobs.php">🔍 <?= t('browse_jobs') ?></a>
      <a href="my_applications.php">📋 <?= t('my_applications') ?></a>
      <a href="notifications.php" class="active">🔔 <?= t('notifications') ?></a>
      <a href="chat.php">💬 <?= t('messages') ?></a>
      <a href="profile.php">👤 <?= t('profile') ?></a>
    </nav>
  </div>
  <div class="dash-main">
    <div class="page-title">🔔 <?= t('notifications') ?></div>
    <div class="page-sub">All your alerts and updates</div>

    <?php if (empty($notifArr)): ?>
      <div style="text-align:center;padding:60px;background:var(--card);border-radius:16px;color:var(--muted);">
        <div style="font-size:3rem;margin-bottom:12px;">🔔</div>
        <div style="font-size:1.05rem;">><?= t('no_notifications') ?></div>
        <div style="font-size:.88rem;margin-top:6px;">You'll be notified when a contractor responds to your application</div>
      </div>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:12px;">
      <?php foreach ($notifArr as $n):
        $icon = '🔔';
        $color = 'var(--saffron)';
        if (strpos($n['message'],'accepted') !== false)    { $icon = '✅'; $color = 'var(--green)'; }
        elseif (strpos($n['message'],'rejected') !== false){ $icon = '❌'; $color = 'var(--danger)'; }
        elseif (strpos($n['message'],'shortlisted') !== false){ $icon = '⭐'; $color = 'var(--gold)'; }
        elseif (strpos($n['message'],'job') !== false)     { $icon = '💼'; $color = 'var(--saffron)'; }
      ?>
        <div style="background:var(--card);border-radius:14px;padding:18px 20px;border:1px solid rgba(255,255,255,.06);
                    display:flex;align-items:flex-start;gap:14px;border-left:4px solid <?= $color ?>;">
          <div style="font-size:1.6rem;flex-shrink:0;"><?= $icon ?></div>
          <div style="flex:1;">
            <div style="font-size:.95rem;line-height:1.5;margin-bottom:6px;"><?= htmlspecialchars($n['message']) ?></div>
            <div style="font-size:.75rem;color:var(--muted);">🕐 <?= date('d M Y, h:i A', strtotime($n['created_at'])) ?></div>
          </div>
          <?php if ($n['link']): ?>
          <a href="../<?= $n['link'] ?>" style="color:var(--saffron);font-size:.82rem;white-space:nowrap;text-decoration:underline;">View →</a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
</body></html>
