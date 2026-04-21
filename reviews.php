<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireContractor();
$cid = $_SESSION['contractor_id'];

// Submit review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $job_id    = (int)$_POST['job_id'];
    $worker_id = (int)$_POST['worker_id'];
    $rating    = max(1, min(5, (int)$_POST['rating']));
    $comment   = clean($_POST['comment']);

    // Check already reviewed
    $exists = $conn->query("SELECT id FROM reviews WHERE job_id=$job_id AND contractor_id=$cid")->num_rows;
    if (!$exists) {
        $conn->query("INSERT INTO reviews (job_id, worker_id, contractor_id, rating, comment)
                      VALUES ($job_id, $worker_id, $cid, $rating, '$comment')");
        // Update worker average rating
        $avg = $conn->query("SELECT AVG(rating) as avg FROM reviews WHERE worker_id=$worker_id")->fetch_assoc()['avg'];
        $conn->query("UPDATE workers SET rating=".round($avg,2).", total_jobs=total_jobs+1 WHERE id=$worker_id");
        // Notify worker
        $stars  = str_repeat('⭐', $rating);
        $notifMsg = $conn->real_escape_string("You received a $stars rating from a contractor! \"$comment\"");
        $conn->query("INSERT INTO notifications (user_type,user_id,message) VALUES ('worker',$worker_id,'$notifMsg')");
        setFlash('success', '✅ Review submitted! Worker has been rated.');
    } else {
        setFlash('error', '⚠️ You have already reviewed this job.');
    }
    redirect('contractor/reviews.php');
}

// Completed jobs eligible for review (accepted applications)
$eligibleJobs = $conn->query("
    SELECT a.worker_id, j.id as job_id, j.title, j.city, j.trade_required,
           w.full_name as worker_name, w.trade, w.rating as current_rating,
           (SELECT id FROM reviews WHERE job_id=j.id AND contractor_id=$cid) as already_reviewed
    FROM applications a
    JOIN jobs j ON a.job_id=j.id
    JOIN workers w ON a.worker_id=w.id
    WHERE j.contractor_id=$cid AND a.status='accepted'
    ORDER BY j.created_at DESC
");
$eligArr = [];
if ($eligibleJobs) while ($r=$eligibleJobs->fetch_assoc()) $eligArr[] = $r;

// Past reviews given by this contractor
$pastReviews = $conn->query("
    SELECT r.*, w.full_name as worker_name, j.title as job_title
    FROM reviews r
    JOIN workers w ON r.worker_id=w.id
    JOIN jobs j ON r.job_id=j.id
    WHERE r.contractor_id=$cid
    ORDER BY r.created_at DESC
");
$pastArr = [];
if ($pastReviews) while ($r=$pastReviews->fetch_assoc()) $pastArr[] = $r;
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title><?= t('rate_worker') ?>s – KamgarSetu</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/>
<style>
.star-rating { display:flex; gap:6px; flex-direction:row-reverse; justify-content:flex-end; }
.star-rating input { display:none; }
.star-rating label { font-size:2rem; cursor:pointer; color:#444; transition:color .15s; }
.star-rating label:hover,.star-rating label:hover~label,
.star-rating input:checked~label { color:var(--gold); }
</style>
</head>
<body>
<nav>
  <a href="../index.php" class="logo">Kamgar<span>Setu</span></a>
  <div class="nav-user">
    <?= langSwitcher('navbar') ?><span>🏗️ <?= $_SESSION['contractor_name'] ?></span><a href="logout.php" class="nav-logout"><?= t('logout') ?></a></div>
</nav>
<div class="dash-wrap">
  <div class="sidebar">
    <div class="sidebar-logo">Kamgar<span>Setu</span></div>
    <nav>
      <a href="dashboard.php">🏠 <?= t('dashboard') ?></a>
      <a href="post_job.php">➕ <?= t('post_job') ?></a>
      <a href="my_jobs.php">📋 <?= t('my_jobs') ?></a>
      <a href="applications.php">👷 Applications</a>
      <a href="chat.php">💬 <?= t('messages') ?></a>
      <a href="reviews.php" class="active">⭐ <?= t('rate_worker') ?>s</a>
      <a href="notifications.php">🔔 <?= t('notifications') ?></a>
      <a href="profile.php">👤 <?= t('profile') ?></a>
    </nav>
  </div>
  <div class="dash-main">
    <?php getFlash(); ?>
    <div class="page-title">⭐ <?= t('rate_worker') ?>s</div>
    <div class="page-sub">Rate workers you have accepted — helps other contractors too</div>

    <!-- Pending Reviews -->
    <?php $pending = array_filter($eligArr, fn($e) => !$e['already_reviewed']); ?>
    <?php if (!empty($pending)): ?>
    <div style="margin-bottom:28px;">
      <div style="font-family:'Baloo 2',sans-serif;font-weight:800;font-size:1.05rem;margin-bottom:14px;color:var(--saffron);">
        ⏳ Pending Reviews (<?= count($pending) ?>)
      </div>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;">
      <?php foreach ($pending as $j): ?>
        <div style="background:var(--card);border-radius:14px;padding:20px;border:1px solid rgba(255,107,0,.2);">
          <div style="font-family:'Baloo 2',sans-serif;font-weight:800;margin-bottom:6px;"><?= htmlspecialchars($j['worker_name']) ?></div>
          <div style="font-size:.83rem;color:var(--muted);margin-bottom:14px;">
            🔧 <?= $j['trade'] ?> &nbsp;|&nbsp; 📋 <?= htmlspecialchars(substr($j['title'],0,35)) ?>...<br/>
            Current Rating: <?= $j['current_rating'] > 0 ? str_repeat('⭐',round($j['current_rating'])).' ('.number_format($j['current_rating'],1).')' : 'No rating yet' ?>
          </div>
          <form method="POST">
            <input type="hidden" name="submit_review" value="1"/>
            <input type="hidden" name="job_id" value="<?= $j['job_id'] ?>"/>
            <input type="hidden" name="worker_id" value="<?= $j['worker_id'] ?>"/>
            <div style="margin-bottom:12px;">
              <div style="font-size:.78rem;color:var(--muted);margin-bottom:6px;font-weight:600;letter-spacing:.5px;">YOUR RATING *</div>
              <div class="star-rating">
                <?php for ($s=5;$s>=1;$s--): ?>
                <input type="radio" name="rating" id="star<?= $s ?>_<?= $j['job_id'] ?>" value="<?= $s ?>" <?= $s==5?'checked':'' ?>>
                <label for="star<?= $s ?>_<?= $j['job_id'] ?>">★</label>
                <?php endfor; ?>
              </div>
            </div>
            <div style="margin-bottom:12px;">
              <textarea name="comment" rows="2" placeholder="Write your review... (optional)"
                style="width:100%;padding:10px;background:rgba(255,255,255,.05);border:1.5px solid rgba(255,255,255,.1);border-radius:8px;color:var(--light);font-family:'Hind',sans-serif;font-size:.88rem;outline:none;resize:none;"></textarea>
            </div>
            <button type="submit" class="btn-card btn-contractor" style="padding:10px;"><?= t('submit_rating') ?> ⭐</button>
          </form>
        </div>
      <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Past Reviews -->
    <?php if (!empty($pastArr)): ?>
    <div style="font-family:'Baloo 2',sans-serif;font-weight:800;font-size:1.05rem;margin-bottom:14px;">📝 Reviews You Gave</div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>WORKER</th><th>JOB</th><th>RATING</th><th>COMMENT</th><th>DATE</th></tr></thead>
        <tbody>
        <?php foreach ($pastArr as $r): ?>
          <tr>
            <td><strong><?= htmlspecialchars($r['worker_name']) ?></strong></td>
            <td><?= htmlspecialchars($r['job_title']) ?></td>
            <td><?= str_repeat('⭐',$r['rating']) ?> (<?= $r['rating'] ?>/5)</td>
            <td><?= $r['comment'] ? htmlspecialchars($r['comment']) : '<span style="color:var(--muted)">—</span>' ?></td>
            <td><?= date('d M Y',strtotime($r['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>

    <?php if (empty($eligArr)): ?>
      <div style="text-align:center;padding:60px;background:var(--card);border-radius:16px;color:var(--muted);">
        <div style="font-size:3rem;margin-bottom:12px;">⭐</div>
        <div>No workers to rate yet. Accept workers first to rate them.</div>
      </div>
    <?php endif; ?>
  </div>
</div>
</body></html>
