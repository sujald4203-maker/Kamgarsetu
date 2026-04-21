<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireContractor();
$cid = $_SESSION['contractor_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = clean($_POST['title']);
    $desc     = clean($_POST['description']);
    $trade    = clean($_POST['trade_required']);
    $city     = clean($_POST['city']);
    $loc      = clean($_POST['location']);
    $needed   = (int)$_POST['workers_needed'];
    $wage     = (float)$_POST['daily_wage'];
    $duration = (int)$_POST['duration_days'];
    $start    = clean($_POST['start_date']);
    $conn->query("INSERT INTO jobs (contractor_id,title,description,trade_required,city,location,workers_needed,daily_wage,duration_days,start_date) VALUES ($cid,'$title','$desc','$trade','$city','$loc',$needed,$wage,$duration,'$start')");
    $conn->query("UPDATE contractors SET total_posted=total_posted+1 WHERE id=$cid");
    setFlash('success','✅ Job posted! It will appear after admin approval.');
    redirect('contractor/my_jobs.php');
}
?><!DOCTYPE html>
<html lang="<?= $LANG ?>"><head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Post Job – KamgarSetu</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/></head><body>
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
      <a href="post_job.php" class="active">➕ <?= t('post_job') ?></a>
      <a href="my_jobs.php">📋 <?= t('my_jobs') ?></a>
      <a href="applications.php">👷 Applications</a>
      <a href="profile.php">👤 <?= t('profile') ?></a>
    </nav>
  </div>
  <div class="dash-main">
    <?php getFlash(); ?>
    <div class="page-title">➕ Post a New Job</div>
    <div class="page-sub">Fill in job details — it goes live after admin approval</div>
    <div style="background:var(--card);border-radius:20px;padding:32px;border:1px solid rgba(255,255,255,.06);max-width:700px">
      <form method="POST">
        <div class="form-group"><label>JOB TITLE *</label><input type="text" name="title" placeholder="e.g. Plumber needed for 2BHK flat" required/></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
          <div class="form-group"><label>TRADE REQUIRED *</label>
            <select name="trade_required" required>
              <option value="">Select trade</option>
              <?php foreach(['Plumber','Electrician','Kamgar','Painter','Carpenter','Mason','Welder','Gavandi','Other'] as $t): ?><option><?= $t ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group"><label>CITY *</label><input type="text" name="city" placeholder="e.g. Pune" required/></div>
        </div>
        <div class="form-group"><label>EXACT LOCATION / ADDRESS</label><input type="text" name="location" placeholder="Street, area, landmark"/></div>
        <div class="form-group"><label>JOB DESCRIPTION *</label><textarea name="description" placeholder="Describe the work in detail..." rows="5" required></textarea></div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
          <div class="form-group"><label>WORKERS NEEDED *</label><input type="number" name="workers_needed" min="1" value="1" required/></div>
          <div class="form-group"><label>DAILY WAGE (₹) *</label><input type="number" name="daily_wage" min="0" step="50" placeholder="500" required/></div>
          <div class="form-group"><label>DURATION (Days)</label><input type="number" name="duration_days" min="1" value="1"/></div>
        </div>
        <div class="form-group"><label>START DATE</label><input type="date" name="start_date" value="<?= date('Y-m-d') ?>"/></div>
        <div style="background:rgba(255,107,0,.08);border-radius:10px;padding:14px;margin-bottom:18px;font-size:.85rem;color:var(--muted)">
          ⚠️ Your job will be reviewed by admin before it goes live. Usually within a few hours.
        </div>
        <button type="submit" class="btn-card btn-contractor">Post Job →</button>
      </form>
    </div>
  </div>
</div>
</body></html>
