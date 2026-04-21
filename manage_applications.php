<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireAdmin();

$status = isset($_GET['status']) ? clean($_GET['status']) : '';
$where  = "1=1";
if ($status) $where .= " AND a.status='$status'";

$apps = $conn->query("SELECT a.*,j.title as job_title,j.city,j.trade_required,w.full_name as wname,w.mobile as wmobile,w.trade as wtrade,c.full_name as cname FROM applications a JOIN jobs j ON a.job_id=j.id JOIN workers w ON a.worker_id=w.id JOIN contractors c ON j.contractor_id=c.id WHERE $where ORDER BY a.applied_at DESC LIMIT 100");
$counts = [
    'total'       => $conn->query("SELECT COUNT(*) c FROM applications")->fetch_assoc()['c'],
    'pending'     => $conn->query("SELECT COUNT(*) c FROM applications WHERE status='pending'")->fetch_assoc()['c'],
    'accepted'    => $conn->query("SELECT COUNT(*) c FROM applications WHERE status='accepted'")->fetch_assoc()['c'],
    'rejected'    => $conn->query("SELECT COUNT(*) c FROM applications WHERE status='rejected'")->fetch_assoc()['c'],
    'shortlisted' => $conn->query("SELECT COUNT(*) c FROM applications WHERE status='shortlisted'")->fetch_assoc()['c'],
];
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title><?= t('manage_applications') ?> – KamgarSetu Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/>
</head>
<body>
<nav>
  <a href="../index.php" class="logo">Kamgar<span>Setu</span></a>
  <div class="nav-user">
    <?= langSwitcher('navbar') ?><span>🛡️ <?= $_SESSION['admin_name'] ?></span><a href="logout.php" class="nav-logout"><?= t('logout') ?></a></div>
</nav>
<div class="dash-wrap">
  <div class="sidebar">
    <div class="sidebar-logo">Admin<span>Panel</span></div>
    <nav>
      <a href="dashboard.php">🏠 Dashboard</a>
      <a href="manage_workers.php">👷 Workers</a>
      <a href="manage_contractors.php">🏗️ Contractors</a>
      <a href="manage_jobs.php">📋 Jobs</a>
      <a href="manage_applications.php" class="active">📨 Applications</a>
      <a href="reports.php">📊 Reports</a>
    </nav>
  </div>
  <div class="dash-main">
    <div class="page-title">📨 All Applications</div>
    <div class="page-sub">Overview of all worker applications across the portal</div>

    <div class="stat-cards">
      <div class="stat-card"><div class="stat-card-val" style="color:var(--saffron)"><?= $counts['total'] ?></div><div class="stat-card-label">Total</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--muted)"><?= $counts['pending'] ?></div><div class="stat-card-label">Pending</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--gold)"><?= $counts['shortlisted'] ?></div><div class="stat-card-label">Shortlisted</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--green)"><?= $counts['accepted'] ?></div><div class="stat-card-label">Accepted</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--danger)"><?= $counts['rejected'] ?></div><div class="stat-card-label">Rejected</div></div>
    </div>

    <div style="display:flex;gap:10px;margin-bottom:22px;flex-wrap:wrap">
      <?php foreach([''=> 'All','pending'=>'⏳ Pending','shortlisted'=>'⭐ Shortlisted','accepted'=>'✅ Accepted','rejected'=>'❌ Rejected'] as $k=>$v): ?>
      <a href="?status=<?= $k ?>" class="btn-card <?= $status==$k?'btn-admin':'btn-outline-saffron' ?>" style="width:auto;padding:9px 18px"><?= $v ?></a>
      <?php endforeach; ?>
    </div>

    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>JOB TITLE</th><th>WORKER</th><th>TRADE</th><th>CONTRACTOR</th><th>CITY</th><th>EXPECTED WAGE</th><th>STATUS</th><th>APPLIED ON</th></tr></thead>
        <tbody>
        <?php $i=1; while($a=$apps->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= $a['job_title'] ?></td>
            <td><?= $a['wname'] ?><br/><small style="color:var(--muted)"><?= $a['wmobile'] ?></small></td>
            <td><?= $a['wtrade'] ?></td>
            <td><?= $a['cname'] ?></td>
            <td>📍 <?= $a['city'] ?></td>
            <td><?= $a['expected_wage'] ? '₹'.number_format($a['expected_wage']) : '—' ?></td>
            <td><span class="tag tag-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
            <td><?= date('d M Y',strtotime($a['applied_at'])) ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body></html>
