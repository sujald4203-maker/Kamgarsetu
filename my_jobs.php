<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireContractor();
$cid  = $_SESSION['contractor_id'];
$cont = $conn->query("SELECT * FROM contractors WHERE id=$cid")->fetch_assoc();

// Close / Delete job
if (isset($_GET['close'])) {
    $id = (int)$_GET['close'];
    $conn->query("UPDATE jobs SET status='closed' WHERE id=$id AND contractor_id=$cid");
    setFlash('success','Job closed successfully.');
    redirect('contractor/my_jobs.php');
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM jobs WHERE id=$id AND contractor_id=$cid");
    setFlash('success','🗑️ Job deleted.');
    redirect('contractor/my_jobs.php');
}

$filter = isset($_GET['filter']) ? clean($_GET['filter']) : '';
$where  = "contractor_id=$cid";
if ($filter) $where .= " AND status='$filter'";

$jobs = $conn->query("SELECT j.*,(SELECT COUNT(*) FROM applications WHERE job_id=j.id) as app_count FROM jobs j WHERE $where ORDER BY j.created_at DESC");
$total  = $conn->query("SELECT COUNT(*) c FROM jobs WHERE contractor_id=$cid")->fetch_assoc()['c'];
$open   = $conn->query("SELECT COUNT(*) c FROM jobs WHERE contractor_id=$cid AND status='open'")->fetch_assoc()['c'];
$closed = $conn->query("SELECT COUNT(*) c FROM jobs WHERE contractor_id=$cid AND status='closed'")->fetch_assoc()['c'];
$pend   = $conn->query("SELECT COUNT(*) c FROM jobs WHERE contractor_id=$cid AND is_approved=0 AND status!='cancelled'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title><?= t('my_jobs') ?> – KamgarSetu</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/>
</head>
<body>
<nav>
  <a href="../index.php" class="logo">Kamgar<span>Setu</span></a>
  <div class="nav-user">
    <?= langSwitcher('navbar') ?><span>🏗️ <?= $cont['full_name'] ?></span><a href="logout.php" class="nav-logout"><?= t('logout') ?></a></div>
</nav>
<div class="dash-wrap">
  <div class="sidebar">
    <div class="sidebar-logo">Kamgar<span>Setu</span></div>
    <nav>
      <a href="dashboard.php">🏠 <?= t('dashboard') ?></a>
      <a href="post_job.php">➕ <?= t('post_job') ?></a>
      <a href="my_jobs.php" class="active">📋 <?= t('my_jobs') ?></a>
      <a href="applications.php">👷 Applications</a>
      <a href="profile.php">👤 <?= t('profile') ?></a>
    </nav>
  </div>
  <div class="dash-main">
    <?php getFlash(); ?>
    <div class="page-title">📋 <?= t('my_jobs') ?></div>
    <div class="page-sub">All jobs you have posted</div>

    <div class="stat-cards">
      <div class="stat-card"><div class="stat-card-val" style="color:var(--saffron)"><?= $total ?></div><div class="stat-card-label">Total Posted</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--green)"><?= $open ?></div><div class="stat-card-label">Open / Active</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--danger)"><?= $pend ?></div><div class="stat-card-label">Pending Approval</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--muted)"><?= $closed ?></div><div class="stat-card-label">Closed</div></div>
    </div>

    <!-- Filter -->
    <div style="display:flex;gap:10px;margin-bottom:22px;flex-wrap:wrap;align-items:center">
      <?php foreach([''=> 'All','open'=>'✅ Open','closed'=>'Closed','cancelled'=>'Cancelled'] as $k=>$v): ?>
      <a href="?filter=<?= $k ?>" class="btn-card <?= $filter==$k?'btn-contractor':'btn-outline-green' ?>" style="width:auto;padding:9px 18px"><?= $v ?></a>
      <?php endforeach; ?>
      <a href="post_job.php" class="btn-card btn-contractor" style="width:auto;padding:9px 20px;margin-left:auto">➕ Post New Job</a>
    </div>

    <?php if($jobs->num_rows === 0): ?>
      <div style="text-align:center;padding:60px;color:var(--muted)">
        <div style="font-size:3rem;margin-bottom:14px">📭</div>
        <div><?= t('no_jobs') ?>.</div>
        <a href="post_job.php" class="btn-card btn-contractor" style="width:auto;padding:11px 26px;display:inline-block;margin-top:18px">Post Your First Job →</a>
      </div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>JOB TITLE</th><th>TRADE</th><th>CITY</th><th>WORKERS NEEDED</th><th>WAGE/DAY</th><th>DURATION</th><th>APPLICATIONS</th><th>STATUS</th><th>APPROVED</th><th>POSTED</th><th>ACTIONS</th></tr></thead>
        <tbody>
        <?php $i=1; while($j=$jobs->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><strong><?= $j['title'] ?></strong></td>
            <td><?= $j['trade_required'] ?></td>
            <td>📍 <?= $j['city'] ?></td>
            <td><?= $j['workers_needed'] ?></td>
            <td>₹<?= number_format($j['daily_wage']) ?></td>
            <td><?= $j['duration_days'] ?> days</td>
            <td><a href="applications.php?job_id=<?= $j['id'] ?>" style="color:var(--saffron);font-weight:700"><?= $j['app_count'] ?> apps</a></td>
            <td><span class="tag tag-<?= $j['status'] ?>"><?= ucfirst($j['status']) ?></span></td>
            <td><span class="tag <?= $j['is_approved']?'tag-yes':'tag-no' ?>"><?= $j['is_approved']?'✅ Yes':'⏳ Pending' ?></span></td>
            <td><?= date('d M Y',strtotime($j['created_at'])) ?></td>
            <td style="display:flex;gap:6px;flex-wrap:wrap">
              <a href="applications.php?job_id=<?= $j['id'] ?>" class="btn-card btn-contractor btn-sm">👷 Apps</a>
              <?php if($j['status']==='open'): ?>
              <a href="?close=<?= $j['id'] ?>" class="btn-card btn-admin btn-sm" onclick="return confirm('Close this job?')">Close</a>
              <?php endif; ?>
              <a href="?delete=<?= $j['id'] ?>" class="btn-card btn-danger btn-sm" onclick="return confirm('Delete this job?')">🗑️</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>
</body></html>
