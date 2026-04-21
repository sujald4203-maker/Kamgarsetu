<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireContractor();
$cid  = $_SESSION['contractor_id'];
$cont = $conn->query("SELECT * FROM contractors WHERE id=$cid")->fetch_assoc();

// Accept / Reject / Shortlist application
if (isset($_GET['action']) && isset($_GET['app_id'])) {
    $app_id = (int)$_GET['app_id'];
    $action = clean($_GET['action']);
    $allowed = ['accepted','rejected','shortlisted','pending'];
    if (in_array($action, $allowed)) {
        // Make sure this app belongs to this contractor's job
        $check = $conn->query("SELECT a.id,a.worker_id,j.title FROM applications a JOIN jobs j ON a.job_id=j.id WHERE a.id=$app_id AND j.contractor_id=$cid")->fetch_assoc();
        if ($check) {
            $conn->query("UPDATE applications SET status='$action' WHERE id=$app_id");
            $msg = $action === 'accepted' ? "✅ Your application for \"{$check['title']}\" has been accepted! Contractor will contact you." : ($action==='shortlisted' ? "⭐ You have been shortlisted for \"{$check['title']}\"!" : "Your application for \"{$check['title']}\" was not selected this time.");
            $conn->query("INSERT INTO notifications (user_type,user_id,message) VALUES ('worker',{$check['worker_id']},'$msg')");
            setFlash('success', ucfirst($action).' successfully!');
        }
    }
    $redirect = isset($_GET['job_id']) ? 'contractor/applications.php?job_id='.(int)$_GET['job_id'] : 'contractor/applications.php';
    redirect($redirect);
}

$job_id = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;
$job    = null;
if ($job_id) {
    $job = $conn->query("SELECT * FROM jobs WHERE id=$job_id AND contractor_id=$cid")->fetch_assoc();
    if (!$job) { setFlash('error','Job not found.'); redirect('contractor/applications.php'); }
}

$where = "j.contractor_id=$cid";
if ($job_id) $where .= " AND a.job_id=$job_id";

$status_filter = isset($_GET['status']) ? clean($_GET['status']) : '';
if ($status_filter) $where .= " AND a.status='$status_filter'";

$apps = $conn->query("SELECT a.*,j.title as job_title,j.trade_required,j.city,j.daily_wage,w.full_name as wname,w.mobile as wmobile,w.trade as wtrade,w.city as wcity,w.experience,w.daily_rate,w.rating,w.is_verified FROM applications a JOIN jobs j ON a.job_id=j.id JOIN workers w ON a.worker_id=w.id WHERE $where ORDER BY a.applied_at DESC");
$total   = $conn->query("SELECT COUNT(*) c FROM applications a JOIN jobs j ON a.job_id=j.id WHERE j.contractor_id=$cid ".($job_id?"AND a.job_id=$job_id":''))->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) c FROM applications a JOIN jobs j ON a.job_id=j.id WHERE j.contractor_id=$cid AND a.status='pending' ".($job_id?"AND a.job_id=$job_id":''))->fetch_assoc()['c'];
$accepted= $conn->query("SELECT COUNT(*) c FROM applications a JOIN jobs j ON a.job_id=j.id WHERE j.contractor_id=$cid AND a.status='accepted' ".($job_id?"AND a.job_id=$job_id":''))->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Applications – KamgarSetu</title>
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
      <a href="my_jobs.php">📋 <?= t('my_jobs') ?></a>
      <a href="applications.php" class="active">👷 Applications</a>
      <a href="profile.php">👤 <?= t('profile') ?></a>
    </nav>
  </div>
  <div class="dash-main">
    <?php getFlash(); ?>
    <div class="page-title">👷 Worker Applications</div>
    <div class="page-sub"><?= $job ? 'Applicants for: <strong style="color:var(--saffron)">'.$job['title'].'</strong>' : 'All applications across your jobs' ?></div>

    <?php if($job_id): ?>
    <div style="margin-bottom:18px"><a href="applications.php" style="color:var(--muted);text-decoration:none">← Back to All Applications</a></div>
    <?php endif; ?>

    <div class="stat-cards">
      <div class="stat-card"><div class="stat-card-val" style="color:var(--saffron)"><?= $total ?></div><div class="stat-card-label">Total Applications</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--muted)"><?= $pending ?></div><div class="stat-card-label">Pending Review</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--green)"><?= $accepted ?></div><div class="stat-card-label">Accepted</div></div>
    </div>

    <!-- Filter -->
    <div style="display:flex;gap:10px;margin-bottom:22px;flex-wrap:wrap">
      <?php foreach([''=> 'All','pending'=>'⏳ Pending','shortlisted'=>'⭐ Shortlisted','accepted'=>'✅ Accepted','rejected'=>'❌ Rejected'] as $k=>$v): ?>
      <a href="?<?= $job_id?"job_id=$job_id&":'' ?>status=<?= $k ?>" class="btn-card <?= $status_filter==$k?'btn-contractor':'btn-outline-green' ?>" style="width:auto;padding:9px 18px"><?= $v ?></a>
      <?php endforeach; ?>
    </div>

    <?php if($apps->num_rows === 0): ?>
      <div style="text-align:center;padding:60px;color:var(--muted)">
        <div style="font-size:3rem;margin-bottom:14px">📭</div>
        <div>No applications found for this filter.</div>
      </div>
    <?php else: ?>
    <!-- Applications as Cards -->
    <div class="cards-grid">
    <?php while($a=$apps->fetch_assoc()): ?>
      <div class="job-card" style="border-left:4px solid <?= $a['status']==='accepted'?'var(--green)':($a['status']==='rejected'?'var(--danger)':($a['status']==='shortlisted'?'var(--gold)':'rgba(255,255,255,.1)')) ?>">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
          <div>
            <div style="font-family:'Baloo 2',sans-serif;font-weight:800;font-size:1.05rem"><?= $a['wname'] ?></div>
            <div style="font-size:.8rem;color:var(--muted)">📱 <?= $a['status']==='accepted' ? $a['wmobile'] : substr($a['wmobile'],0,5).'XXXXX' ?></div>
          </div>
          <span class="tag tag-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span>
        </div>
        <div style="font-size:.85rem;color:var(--muted);margin-bottom:12px;line-height:1.7">
          🔧 <?= $a['wtrade'] ?> &nbsp;|&nbsp; 📍 <?= $a['wcity'] ?><br/>
          💼 <?= $a['experience'] ?> yr exp &nbsp;|&nbsp; ⭐ <?= number_format($a['rating'],1) ?>/5<br/>
          💰 Wants: ₹<?= $a['expected_wage'] ? number_format($a['expected_wage']) : number_format($a['daily_rate']) ?>/day<br/>
          📋 For: <span style="color:var(--light)"><?= $a['job_title'] ?></span><br/>
          <?= $a['is_verified'] ? '<span style="color:var(--green)">✔️ <?= t('verified') ?> Worker</span>' : '<span style="color:var(--muted)">⏳ Not <?= t('verified') ?></span>' ?>
        </div>
        <?php if($a['cover_note']): ?>
        <div style="background:rgba(255,255,255,.03);border-radius:8px;padding:10px;margin-bottom:12px;font-size:.82rem;color:var(--muted);font-style:italic">
          "<?= $a['cover_note'] ?>"
        </div>
        <?php endif; ?>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <?php if($a['status']==='pending' || $a['status']==='shortlisted'): ?>
          <a href="?<?= $job_id?"job_id=$job_id&":'' ?>action=accepted&app_id=<?= $a['id'] ?>" class="btn-card btn-contractor btn-sm" onclick="return confirm('Accept this worker?')">✅ Accept</a>
          <?php if($a['status']==='pending'): ?>
          <a href="?<?= $job_id?"job_id=$job_id&":'' ?>action=shortlisted&app_id=<?= $a['id'] ?>" class="btn-card btn-admin btn-sm">⭐ Shortlist</a>
          <?php endif; ?>
          <a href="?<?= $job_id?"job_id=$job_id&":'' ?>action=rejected&app_id=<?= $a['id'] ?>" class="btn-card btn-danger btn-sm" onclick="return confirm('Reject this application?')">❌ Reject</a>
          <?php elseif($a['status']==='accepted'): ?>
          <div style="color:var(--green);font-weight:700;font-size:.88rem">✅ Accepted — Contact: <?= $a['wmobile'] ?></div>
          <?php endif; ?>
        </div>
        <div style="font-size:.75rem;color:var(--muted);margin-top:10px">Applied: <?= date('d M Y, h:i A',strtotime($a['applied_at'])) ?></div>
      </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
</div>
</body></html>
