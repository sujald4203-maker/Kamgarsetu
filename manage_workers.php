<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireAdmin();

// Actions
if (isset($_GET['verify'])) {
    $id = (int)$_GET['verify'];
    $w  = $conn->query("SELECT is_verified FROM workers WHERE id=$id")->fetch_assoc();
    $v  = $w['is_verified'] ? 0 : 1;
    $conn->query("UPDATE workers SET is_verified=$v WHERE id=$id");
    setFlash('success', $v ? '✅ Worker verified!' : '⚠️ Worker unverified.');
    redirect('admin/manage_workers.php');
}
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $w  = $conn->query("SELECT is_active FROM workers WHERE id=$id")->fetch_assoc();
    $a  = $w['is_active'] ? 0 : 1;
    $conn->query("UPDATE workers SET is_active=$a WHERE id=$id");
    setFlash('success', $a ? '✅ Worker activated.' : '🚫 Worker deactivated.');
    redirect('admin/manage_workers.php');
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM workers WHERE id=$id");
    setFlash('success','🗑️ Worker deleted.');
    redirect('admin/manage_workers.php');
}

$search = isset($_GET['q']) ? clean($_GET['q']) : '';
$trade  = isset($_GET['trade']) ? clean($_GET['trade']) : '';
$where  = "1=1";
if ($search) $where .= " AND (full_name LIKE '%$search%' OR mobile LIKE '%$search%' OR city LIKE '%$search%')";
if ($trade)  $where .= " AND trade='$trade'";

$workers = $conn->query("SELECT * FROM workers WHERE $where ORDER BY created_at DESC");
?><!DOCTYPE html>
<html lang="<?= $LANG ?>"><head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title><?= t('manage_workers') ?> – KamgarSetu Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/></head><body>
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
      <a href="manage_workers.php" class="active">👷 Workers</a>
      <a href="manage_contractors.php">🏗️ Contractors</a>
      <a href="manage_jobs.php">📋 Jobs</a>
      <a href="manage_applications.php">📨 Applications</a>
      <a href="reports.php">📊 Reports</a>
    </nav>
  </div>
  <div class="dash-main">
    <?php getFlash(); ?>
    <div class="page-title">👷 <?= t('manage_workers') ?></div>
    <div class="page-sub">Verify, activate/deactivate and manage all workers</div>

    <form method="GET" style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap">
      <input type="text" name="q" value="<?= $search ?>" placeholder="Search by name, mobile, city..." style="flex:2;min-width:200px;padding:11px 14px;background:rgba(255,255,255,.05);border:1.5px solid rgba(255,255,255,.1);border-radius:10px;color:var(--light);font-family:'Hind',sans-serif;outline:none"/>
      <select name="trade" style="flex:1;min-width:160px;padding:11px 14px;background:rgba(255,255,255,.05);border:1.5px solid rgba(255,255,255,.1);border-radius:10px;color:var(--light);font-family:'Hind',sans-serif;">
        <option value=""><?= t('all_trades') ?></option>
        <?php foreach(['Plumber','Electrician','Kamgar','Painter','Carpenter','Mason','Welder','Gavandi','Other'] as $t): ?>
        <option <?= $trade==$t?'selected':'' ?>><?= $t ?></option><?php endforeach; ?>
      </select>
      <button type="submit" class="btn-card btn-worker" style="width:auto;padding:11px 22px">🔍 Search</button>
      <a href="manage_workers.php" class="btn-card btn-outline-saffron" style="width:auto;padding:11px 18px"><?= t('reset') ?></a>
    </form>

    <div class="table-wrap">
      <div class="table-head">
        <div class="table-title">All Workers (<?= $workers->num_rows ?>)</div>
      </div>
      <div style="overflow-x:auto">
      <table>
        <thead><tr><th>#</th><th>NAME</th><th>MOBILE</th><th>TRADE</th><th>CITY</th><th>EXP</th><th>RATE/DAY</th><th>RATING</th><th>VERIFIED</th><th>ACTIVE</th><th>JOINED</th><th>ACTIONS</th></tr></thead>
        <tbody>
        <?php $i=1; while($w=$workers->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><strong><?= $w['full_name'] ?></strong></td>
            <td><?= $w['mobile'] ?></td>
            <td><?= $w['trade'] ?></td>
            <td><?= $w['city'] ?></td>
            <td><?= $w['experience'] ?>yr</td>
            <td>₹<?= number_format($w['daily_rate']) ?></td>
            <td>⭐ <?= number_format($w['rating'],1) ?></td>
            <td><span class="tag <?= $w['is_verified']?'tag-yes':'tag-no' ?>"><?= $w['is_verified']?'Yes':'No' ?></span></td>
            <td><span class="tag <?= $w['is_active']?'tag-active':'tag-inactive' ?>"><?= $w['is_active']?'Yes':'No' ?></span></td>
            <td><?= date('d M y',strtotime($w['created_at'])) ?></td>
            <td style="display:flex;gap:6px;flex-wrap:wrap">
              <a href="?verify=<?= $w['id'] ?>" class="btn-card btn-contractor btn-sm"><?= $w['is_verified']?'Unverify':'Verify' ?></a>
              <a href="?toggle=<?= $w['id'] ?>" class="btn-card btn-admin btn-sm"><?= $w['is_active']?'Disable':'Enable' ?></a>
              <a href="?delete=<?= $w['id'] ?>" class="btn-card btn-danger btn-sm" onclick="return confirm('Delete this worker?')"><?= t('delete') ?></a>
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
