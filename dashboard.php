<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireWorker();
$wid    = $_SESSION['worker_id'];
$worker = $conn->query("SELECT * FROM workers WHERE id=$wid")->fetch_assoc();

$unreadNotifs = $conn->query("SELECT COUNT(*) c FROM notifications WHERE user_type='worker' AND user_id=$wid AND is_read=0")->fetch_assoc()['c'];
$unreadMsgs   = $conn->query("SELECT COUNT(*) c FROM messages WHERE receiver_type='worker' AND receiver_id=$wid AND is_read=0")->fetch_assoc()['c'];

$allOpenJobs = $conn->query("SELECT COUNT(*) c FROM jobs WHERE status='open' AND is_approved=1")->fetch_assoc()['c'];
$myApps      = $conn->query("SELECT COUNT(*) c FROM applications WHERE worker_id=$wid")->fetch_assoc()['c'];
$accepted    = $conn->query("SELECT COUNT(*) c FROM applications WHERE worker_id=$wid AND status='accepted'")->fetch_assoc()['c'];
$pending     = $conn->query("SELECT COUNT(*) c FROM applications WHERE worker_id=$wid AND status='pending'")->fetch_assoc()['c'];

$result = $conn->query("
    SELECT j.id, j.title, j.trade_required, j.city, j.workers_needed,
           j.duration_days, j.daily_wage, j.start_date, j.created_at,
           c.full_name AS contractor_name, c.company_name, c.is_verified AS c_verified,
           (SELECT COUNT(*) FROM applications WHERE job_id=j.id AND worker_id=$wid) AS already_applied
    FROM jobs j
    INNER JOIN contractors c ON j.contractor_id = c.id
    WHERE j.status='open' AND j.is_approved=1
    ORDER BY j.created_at DESC
    LIMIT 6
");
$jobs = [];
if ($result) while ($r = $result->fetch_assoc()) $jobs[] = $r;

$appResult = $conn->query("
    SELECT a.status, a.applied_at, j.title, j.trade_required, j.city, j.daily_wage,
           c.full_name AS contractor_name
    FROM applications a
    JOIN jobs j ON a.job_id=j.id
    JOIN contractors c ON j.contractor_id=c.id
    WHERE a.worker_id=$wid
    ORDER BY a.applied_at DESC LIMIT 5
");
$myAppsArr = [];
if ($appResult) while ($r = $appResult->fetch_assoc()) $myAppsArr[] = $r;
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title><?= t('dashboard') ?> – KamgarSetu</title>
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
  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="sidebar-logo">Kamgar<span>Setu</span></div>
    <nav>
      <a href="dashboard.php" class="active">🏠 <?= t('dashboard') ?></a>
      <a href="browse_jobs.php">🔍 <?= t('browse_jobs') ?></a>
      <a href="my_applications.php">📋 <?= t('applications') ?></a>
      <a href="notifications.php">
        🔔 <?= t('notifications') ?>
        <?php if($unreadNotifs > 0): ?>
          <span style="background:var(--danger);color:#fff;border-radius:20px;padding:1px 7px;font-size:.68rem;margin-left:auto;"><?= $unreadNotifs ?></span>
        <?php endif; ?>
      </a>
      <a href="chat.php">
        💬 <?= t('messages') ?>
        <?php if($unreadMsgs > 0): ?>
          <span style="background:var(--green);color:#fff;border-radius:20px;padding:1px 7px;font-size:.68rem;margin-left:auto;"><?= $unreadMsgs ?></span>
        <?php endif; ?>
      </a>
      <a href="profile.php">👤 <?= t('profile') ?></a>
      <a href="logout.php">🚪 <?= t('logout') ?></a>
    </nav>
    <?= langSwitcher('sidebar') ?>
  </div>

  <!-- MAIN -->
  <div class="dash-main">
    <?php getFlash(); ?>

    <!-- Profile Card -->
    <div class="profile-card">
      <div class="profile-avatar"><?= strtoupper(substr($worker['full_name'],0,1)) ?></div>
      <div class="profile-info">
        <h2><?= t('hello') ?>, <?= htmlspecialchars($worker['full_name']) ?>! 👋</h2>
        <p><?= t('trade') ?>: <strong><?= t($worker['trade']) ?></strong> &nbsp;|&nbsp;
           <?= t('city') ?>: <strong><?= htmlspecialchars($worker['city']) ?></strong> &nbsp;|&nbsp;
           <?= t('rating') ?>: <strong>⭐ <?= number_format($worker['rating'],1) ?></strong></p>
        <span class="badge <?= $worker['is_available'] ? 'badge-green' : 'badge-red' ?>">
          <?= $worker['is_available'] ? t('available') : t('not_available') ?>
        </span>
        <?php if($worker['is_verified']): ?>
          <span class="badge badge-blue">✓ <?= t('verified') ?></span>
        <?php endif; ?>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="stat-cards">
      <div class="stat-card"><div class="stat-num"><?= $allOpenJobs ?></div><div class="stat-label"><?= t('open_jobs') ?></div></div>
      <div class="stat-card"><div class="stat-num"><?= $myApps ?></div><div class="stat-label"><?= t('applied') ?></div></div>
      <div class="stat-card"><div class="stat-num"><?= $accepted ?></div><div class="stat-label"><?= t('accepted') ?></div></div>
      <div class="stat-card"><div class="stat-num"><?= $pending ?></div><div class="stat-label"><?= t('pending') ?></div></div>
    </div>

    <!-- Available Jobs -->
    <h2 class="section-title"><?= t('available_jobs') ?></h2>
    <?php if (empty($jobs)): ?>
      <p class="empty-msg"><?= t('no_jobs') ?></p>
    <?php else: ?>
    <div class="cards-grid">
      <?php foreach ($jobs as $job): ?>
      <div class="job-card">
        <div class="job-card-header">
          <span class="trade-pill"><?= t($job['trade_required']) ?></span>
          <span class="job-city">📍 <?= htmlspecialchars($job['city']) ?></span>
        </div>
        <h3 class="job-title"><?= htmlspecialchars($job['title']) ?></h3>
        <div class="job-meta">
          <span>💰 ₹<?= number_format($job['daily_wage']) ?> <?= t('per_day') ?></span>
          <span>📅 <?= $job['duration_days'] ?> <?= t('days') ?></span>
          <span>👥 <?= $job['workers_needed'] ?> <?= t('workers_needed') ?></span>
        </div>
        <div class="contractor-info">
          <?= t('posted_by') ?>: <strong><?= htmlspecialchars($job['contractor_name']) ?></strong>
          <?php if($job['c_verified']): ?><span class="verified-badge">✓ <?= t('verified') ?></span><?php endif; ?>
        </div>
        <?php if ($job['already_applied']): ?>
          <button class="btn btn-muted" disabled>✅ <?= t('already_applied') ?></button>
        <?php else: ?>
          <button class="btn btn-primary" onclick="openApply(<?= $job['id'] ?>, '<?= addslashes($job['title']) ?>', <?= $job['daily_wage'] ?>)">
            <?= t('apply_now') ?>
          </button>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <p style="margin-top:14px"><a href="browse_jobs.php" class="btn btn-outline"><?= t('browse_jobs') ?> →</a></p>
    <?php endif; ?>

    <!-- Recent Applications -->
    <?php if (!empty($myAppsArr)): ?>
    <h2 class="section-title" style="margin-top:32px"><?= t('my_applications') ?></h2>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr>
          <th><?= t('job_title') ?></th>
          <th><?= t('trade') ?></th>
          <th><?= t('city') ?></th>
          <th><?= t('daily_wage') ?></th>
          <th><?= t('status') ?></th>
          <th><?= t('date') ?></th>
        </tr></thead>
        <tbody>
          <?php foreach ($myAppsArr as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['title']) ?></td>
            <td><?= t($a['trade_required']) ?></td>
            <td><?= htmlspecialchars($a['city']) ?></td>
            <td>₹<?= number_format($a['daily_wage']) ?></td>
            <td><span class="status-badge status-<?= $a['status'] ?>"><?= t($a['status']) ?></span></td>
            <td><?= date('d M Y', strtotime($a['applied_at'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Apply Modal -->
<div id="applyModal" class="modal-overlay" style="display:none">
  <div class="modal-box">
    <h3 id="modalJobTitle"><?= t('apply_for_job') ?></h3>
    <form method="POST" action="my_applications.php">
      <input type="hidden" name="job_id" id="modalJobId"/>
      <label><?= t('expected_wage') ?></label>
      <input type="number" name="expected_wage" id="modalWage" required min="100"/>
      <label><?= t('cover_note') ?></label>
      <textarea name="cover_note" rows="4" placeholder="<?= t('cover_placeholder') ?>"></textarea>
      <div style="display:flex;gap:10px;margin-top:14px">
        <button type="submit" name="apply" class="btn btn-primary"><?= t('submit_application') ?></button>
        <button type="button" class="btn btn-outline" onclick="document.getElementById('applyModal').style.display='none'"><?= t('cancel') ?></button>
      </div>
    </form>
  </div>
</div>

<script>
function openApply(jobId, jobTitle, wage) {
  document.getElementById('modalJobId').value = jobId;
  document.getElementById('modalJobTitle').textContent = jobTitle;
  document.getElementById('modalWage').value = wage;
  document.getElementById('applyModal').style.display = 'flex';
}
document.getElementById('applyModal').addEventListener('click', function(e){
  if(e.target === this) this.style.display = 'none';
});
</script>
</body>
</html>
