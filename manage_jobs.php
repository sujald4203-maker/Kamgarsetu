<?php
require_once '../includes/config.php';
require_once '../includes/sms_helper.php';   // ← Added SMS helper
requireAdmin();

if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $conn->query("UPDATE jobs SET is_approved=1, status='open' WHERE id=$id");
    $j = $conn->query("SELECT j.*, c.mobile as cmobile FROM jobs j JOIN contractors c ON j.contractor_id=c.id WHERE j.id=$id")->fetch_assoc();

    // SMS 2 — Contractor gets SMS + in-app notification
    notifyContractorJobApproved($conn, $j['contractor_id'], $j['cmobile'], $j['title']);

    // SMS 3 — Matching workers get SMS + in-app notification
    $count = notifyWorkersNewJob($conn, $id);

    setFlash('success', "✅ Job approved and is now live! 🔔 $count worker(s) notified.");
    redirect('admin/manage_jobs.php');
}
if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $conn->query("UPDATE jobs SET status='cancelled' WHERE id=$id");
    setFlash('success','🚫 Job rejected.');
    redirect('admin/manage_jobs.php');
}
if (isset($_GET['close'])) {
    $id = (int)$_GET['close'];
    $conn->query("UPDATE jobs SET status='closed' WHERE id=$id");
    setFlash('success','Job closed.');
    redirect('admin/manage_jobs.php');
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM jobs WHERE id=$id");
    setFlash('success','🗑️ Job deleted.');
    redirect('admin/manage_jobs.php');
}

$filter = isset($_GET['filter']) ? clean($_GET['filter']) : '';
$where  = "1=1";
if ($filter === 'pending') $where = "is_approved=0 AND status!='cancelled'";
elseif ($filter === 'open')     $where = "status='open' AND is_approved=1";
elseif ($filter === 'closed')   $where = "status='closed'";
elseif ($filter === 'cancelled') $where = "status='cancelled'";

$jobs = $conn->query("SELECT j.*,c.full_name as cname,c.company_name,(SELECT COUNT(*) FROM applications WHERE job_id=j.id) as app_count FROM jobs j JOIN contractors c ON j.contractor_id=c.id WHERE $where ORDER BY j.created_at DESC");
?><!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Manage Jobs – KamgarSetu Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/></head><body>
<nav>
  <a href="../index.php" class="logo">Kamgar<span>Setu</span></a>
  <div class="nav-user"><span>🛡️ <?= $_SESSION['admin_name'] ?></span><a href="logout.php" class="nav-logout">Logout</a></div>
</nav>
<div class="dash-wrap">
  <div class="sidebar">
    <div class="sidebar-logo">Admin<span>Panel</span></div>
    <nav>
      <a href="dashboard.php">🏠 Dashboard</a>
      <a href="manage_workers.php">👷 Workers</a>
      <a href="manage_contractors.php">🏗️ Contractors</a>
      <a href="manage_jobs.php" class="active">📋 Jobs</a>
      <a href="manage_applications.php">📨 Applications</a>
      <a href="reports.php">📊 Reports</a>
    </nav>
  </div>
  <div class="dash-main">
    <?php getFlash(); ?>
    <div class="page-title">📋 Manage Jobs</div>
    <div class="page-sub">Approve, reject or manage all job listings</div>

    <div style="display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap">
      <?php foreach([''=> 'All Jobs','pending'=>'⏳ Pending','open'=>'✅ Open','closed'=>'Closed','cancelled'=>'Cancelled'] as $k=>$v): ?>
      <a href="?filter=<?= $k ?>" class="btn-card <?= $filter==$k?'btn-admin':'btn-outline-saffron' ?>" style="width:auto;padding:9px 18px"><?= $v ?></a>
      <?php endforeach; ?>
    </div>

    <div class="table-wrap">
      <div class="table-head"><div class="table-title">Jobs (<?= $jobs->num_rows ?>)</div></div>
      <div style="overflow-x:auto">
      <table>
        <thead><tr><th>#</th><th>TITLE</th><th>CONTRACTOR</th><th>TRADE</th><th>CITY</th><th>WAGE</th><th>APPS</th><th>STATUS</th><th>APPROVED</th><th>POSTED</th><th>ACTIONS</th></tr></thead>
        <tbody>
        <?php $i=1; while($j=$jobs->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><strong><?= $j['title'] ?></strong></td>
            <td><?= $j['cname'] ?><br/><small style="color:var(--muted)"><?= $j['company_name'] ?></small></td>
            <td><?= $j['trade_required'] ?></td>
            <td>📍 <?= $j['city'] ?></td>
            <td>₹<?= number_format($j['daily_wage']) ?>/day</td>
            <td><?= $j['app_count'] ?></td>
            <td><span class="tag tag-<?= $j['status'] ?>"><?= ucfirst($j['status']) ?></span></td>
            <td><span class="tag <?= $j['is_approved']?'tag-yes':'tag-no' ?>"><?= $j['is_approved']?'✅ Yes':'⏳ No' ?></span></td>
            <td><?= date('d M y',strtotime($j['created_at'])) ?></td>
            <td style="display:flex;gap:5px;flex-wrap:wrap">
              <?php if(!$j['is_approved'] && $j['status']!='cancelled'): ?>
              <a href="?approve=<?= $j['id'] ?>" class="btn-card btn-contractor btn-sm">✅ Approve</a>
              <a href="?reject=<?= $j['id'] ?>" class="btn-card btn-danger btn-sm">❌ Reject</a>
              <?php elseif($j['status']==='open'): ?>
              <a href="?close=<?= $j['id'] ?>" class="btn-card btn-admin btn-sm">Close</a>
              <?php endif; ?>
              <a href="?delete=<?= $j['id'] ?>" class="btn-card btn-danger btn-sm" onclick="return confirm('Delete job?')">🗑️</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
      </div>
    </div>
  </div>
</div>
</body></html>