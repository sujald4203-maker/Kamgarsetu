<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireWorker();
$wid = $_SESSION['worker_id'];
$worker = $conn->query("SELECT * FROM workers WHERE id=$wid")->fetch_assoc();

$status_filter = isset($_GET['status']) ? clean($_GET['status']) : '';
$where = "a.worker_id=$wid";
if ($status_filter) $where .= " AND a.status='$status_filter'";

$apps = $conn->query("SELECT a.*,j.title,j.trade_required,j.city,j.daily_wage,j.duration_days,j.status as job_status,c.full_name as cname,c.mobile as cmobile FROM applications a JOIN jobs j ON a.job_id=j.id JOIN contractors c ON j.contractor_id=c.id WHERE $where ORDER BY a.applied_at DESC");
$total   = $conn->query("SELECT COUNT(*) c FROM applications WHERE worker_id=$wid")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) c FROM applications WHERE worker_id=$wid AND status='pending'")->fetch_assoc()['c'];
$accepted= $conn->query("SELECT COUNT(*) c FROM applications WHERE worker_id=$wid AND status='accepted'")->fetch_assoc()['c'];
$rejected= $conn->query("SELECT COUNT(*) c FROM applications WHERE worker_id=$wid AND status='rejected'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title><?= t('my_applications') ?> – KamgarSetu</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/>
</head>
<body>
<nav>
  <a href="../index.php" class="logo">Kamgar<span>Setu</span></a>
  <div class="nav-user">
    <?= langSwitcher('navbar') ?><span>👷 <?= $worker['full_name'] ?></span><a href="logout.php" class="nav-logout"><?= t('logout') ?></a></div>
</nav>
<div class="dash-wrap">
  <div class="sidebar">
    <div class="sidebar-logo">Kamgar<span>Setu</span></div>
    <nav>
      <a href="dashboard.php">🏠 <?= t('dashboard') ?></a>
      <a href="browse_jobs.php">🔍 <?= t('browse_jobs') ?></a>
      <a href="my_applications.php" class="active">📋 <?= t('my_applications') ?></a>
      <a href="profile.php">👤 <?= t('profile') ?></a>
    </nav>
  </div>
  <div class="dash-main">
    <?php getFlash(); ?>
    <div class="page-title">📋 <?= t('my_applications') ?></div>
    <div class="page-sub">Track all your job applications here</div>

    <div class="stat-cards">
      <div class="stat-card"><div class="stat-card-val" style="color:var(--saffron)"><?= $total ?></div><div class="stat-card-label">Total Applied</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--muted)"><?= $pending ?></div><div class="stat-card-label">Pending</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--green)"><?= $accepted ?></div><div class="stat-card-label">Accepted</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--danger)"><?= $rejected ?></div><div class="stat-card-label">Rejected</div></div>
    </div>

    <!-- Filter Buttons -->
    <div style="display:flex;gap:10px;margin-bottom:22px;flex-wrap:wrap">
      <?php foreach([''=> 'All','pending'=>'⏳ Pending','shortlisted'=>'⭐ Shortlisted','accepted'=>'✅ Accepted','rejected'=>'❌ Rejected'] as $k=>$v): ?>
      <a href="?status=<?= $k ?>" class="btn-card <?= $status_filter==$k?'btn-worker':'btn-outline-saffron' ?>" style="width:auto;padding:9px 18px"><?= $v ?></a>
      <?php endforeach; ?>
    </div>

    <?php if($apps->num_rows === 0): ?>
      <div style="text-align:center;padding:60px;color:var(--muted)">
        <div style="font-size:3rem;margin-bottom:14px">📭</div>
        <div style="font-size:1.1rem">No applications found.</div>
        <a href="browse_jobs.php" class="btn-card btn-worker" style="width:auto;padding:11px 26px;display:inline-block;margin-top:18px">Browse Jobs →</a>
      </div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>JOB TITLE</th><th>TRADE</th><th>CITY</th><th>WAGE/DAY</th><th>CONTRACTOR</th><th>MY WAGE</th><th>STATUS</th><th>APPLIED ON</th></tr></thead>
        <tbody>
        <?php $i=1; while($a=$apps->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><strong><?= $a['title'] ?></strong></td>
            <td><?= $a['trade_required'] ?></td>
            <td>📍 <?= $a['city'] ?></td>
            <td>₹<?= number_format($a['daily_wage']) ?></td>
            <td>
              <?= $a['cname'] ?>
              <?php if($a['status']==='accepted'): ?>
              <br/><small style="color:var(--green)">📞 <?= $a['cmobile'] ?></small>
              <?php endif; ?>
            </td>
            <td><?= $a['expected_wage'] ? '₹'.number_format($a['expected_wage']) : '—' ?></td>
            <td><span class="tag tag-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
            <td><?= date('d M Y', strtotime($a['applied_at'])) ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>
</body></html>
