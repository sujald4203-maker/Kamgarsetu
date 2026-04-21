<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireAdmin();

if (isset($_GET['verify'])) {
    $id = (int)$_GET['verify'];
    $v = $conn->query("SELECT is_verified FROM contractors WHERE id=$id")->fetch_assoc();
    $nv = $v['is_verified'] ? 0 : 1;
    $conn->query("UPDATE contractors SET is_verified=$nv WHERE id=$id");
    setFlash('success', $nv ? '✅ Contractor verified!' : '⚠️ Contractor unverified.');
    redirect('admin/manage_contractors.php');
}
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $v = $conn->query("SELECT is_active FROM contractors WHERE id=$id")->fetch_assoc();
    $na = $v['is_active'] ? 0 : 1;
    $conn->query("UPDATE contractors SET is_active=$na WHERE id=$id");
    setFlash('success', $na ? '✅ Contractor activated.' : '🚫 Contractor deactivated.');
    redirect('admin/manage_contractors.php');
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM contractors WHERE id=$id");
    setFlash('success','🗑️ Contractor deleted.');
    redirect('admin/manage_contractors.php');
}

$search = isset($_GET['q']) ? clean($_GET['q']) : '';
$where  = "1=1";
if ($search) $where .= " AND (full_name LIKE '%$search%' OR mobile LIKE '%$search%' OR email LIKE '%$search%' OR company_name LIKE '%$search%')";

$contrs = $conn->query("SELECT c.*,(SELECT COUNT(*) FROM jobs WHERE contractor_id=c.id) as job_count FROM contractors c WHERE $where ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title><?= t('manage_contractors') ?> – KamgarSetu Admin</title>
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
      <a href="manage_contractors.php" class="active">🏗️ Contractors</a>
      <a href="manage_jobs.php">📋 Jobs</a>
      <a href="manage_applications.php">📨 Applications</a>
      <a href="reports.php">📊 Reports</a>
    </nav>
  </div>
  <div class="dash-main">
    <?php getFlash(); ?>
    <div class="page-title">🏗️ <?= t('manage_contractors') ?></div>
    <div class="page-sub">Verify and manage all contractor accounts</div>

    <form method="GET" style="display:flex;gap:12px;margin-bottom:22px">
      <input type="text" name="q" value="<?= $search ?>" placeholder="Search by name, mobile, email, company..." style="flex:1;padding:11px 14px;background:rgba(255,255,255,.05);border:1.5px solid rgba(255,255,255,.1);border-radius:10px;color:var(--light);font-family:'Hind',sans-serif;outline:none"/>
      <button type="submit" class="btn-card btn-admin" style="width:auto;padding:11px 22px">🔍 Search</button>
      <a href="manage_contractors.php" class="btn-card btn-outline-saffron" style="width:auto;padding:11px 18px"><?= t('reset') ?></a>
    </form>

    <div class="table-wrap">
      <div class="table-head"><div class="table-title">All Contractors (<?= $contrs->num_rows ?>)</div></div>
      <div style="overflow-x:auto">
      <table>
        <thead><tr><th>#</th><th>NAME</th><th>COMPANY</th><th>MOBILE</th><th>EMAIL</th><th>CITY</th><th>JOBS POSTED</th><th>VERIFIED</th><th>ACTIVE</th><th>JOINED</th><th>ACTIONS</th></tr></thead>
        <tbody>
        <?php $i=1; while($c=$contrs->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><strong><?= $c['full_name'] ?></strong></td>
            <td><?= $c['company_name'] ?: '—' ?></td>
            <td><?= $c['mobile'] ?></td>
            <td><?= $c['email'] ?></td>
            <td>📍 <?= $c['city'] ?></td>
            <td><?= $c['job_count'] ?></td>
            <td><span class="tag <?= $c['is_verified']?'tag-yes':'tag-no' ?>"><?= $c['is_verified']?'Yes':'No' ?></span></td>
            <td><span class="tag <?= $c['is_active']?'tag-active':'tag-inactive' ?>"><?= $c['is_active']?'Yes':'No' ?></span></td>
            <td><?= date('d M y',strtotime($c['created_at'])) ?></td>
            <td style="display:flex;gap:6px;flex-wrap:wrap">
              <a href="?verify=<?= $c['id'] ?>" class="btn-card btn-contractor btn-sm"><?= $c['is_verified']?'Unverify':'Verify' ?></a>
              <a href="?toggle=<?= $c['id'] ?>" class="btn-card btn-admin btn-sm"><?= $c['is_active']?'Disable':'Enable' ?></a>
              <a href="?delete=<?= $c['id'] ?>" class="btn-card btn-danger btn-sm" onclick="return confirm('Delete contractor?')">🗑️</a>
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
