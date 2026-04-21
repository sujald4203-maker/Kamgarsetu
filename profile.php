<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireWorker();
$wid = $_SESSION['worker_id'];
$worker = $conn->query("SELECT * FROM workers WHERE id=$wid")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = clean($_POST['full_name']);
    $city   = clean($_POST['city']);
    $addr   = clean($_POST['address']);
    $exp    = (int)$_POST['experience'];
    $rate   = (float)$_POST['daily_rate'];
    $bio    = clean($_POST['bio']);
    $avail  = isset($_POST['is_available']) ? 1 : 0;
    $aadhar = clean($_POST['aadhar_no']);
    $trade  = clean($_POST['trade']);

    // Password change
    $pass_sql = '';
    if (!empty($_POST['new_password'])) {
        $new_pass = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
        $pass_sql = ", password='$new_pass'";
    }

    $conn->query("UPDATE workers SET full_name='$name',city='$city',address='$addr',experience=$exp,daily_rate=$rate,bio='$bio',is_available=$avail,aadhar_no='$aadhar',trade='$trade' $pass_sql WHERE id=$wid");
    $_SESSION['worker_name'] = $name;
    setFlash('success','✅ Profile updated successfully!');
    redirect('worker/profile.php');
}
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title><?= t('profile') ?> – KamgarSetu</title>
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
      <a href="my_applications.php">📋 <?= t('my_applications') ?></a>
      <a href="profile.php" class="active">👤 <?= t('profile') ?></a>
    </nav>
  </div>
  <div class="dash-main">
    <?php getFlash(); ?>
    <div class="page-title">👤 <?= t('profile') ?></div>
    <div class="page-sub">Keep your profile updated to get more job opportunities</div>

    <!-- Profile Summary Card -->
    <div class="profile-card">
      <div class="profile-avatar"><?= strtoupper(substr($worker['full_name'],0,1)) ?></div>
      <div class="profile-info">
        <h3><?= $worker['full_name'] ?></h3>
        <p>📱 <?= $worker['mobile'] ?> &nbsp;|&nbsp; 🔧 <?= $worker['trade'] ?> &nbsp;|&nbsp; 📍 <?= $worker['city'] ?></p>
        <div class="profile-badges">
          <span class="tag <?= $worker['is_available']?'tag-open':'tag-closed' ?>"><?= $worker['is_available']?'✅ <?= t('available') ?>':'❌ <?= t('not_available') ?>' ?></span>
          <span class="tag <?= $worker['is_verified']?'tag-accepted':'tag-pending' ?>"><?= $worker['is_verified']?'✔️ <?= t('verified') ?>':'⏳ Not <?= t('verified') ?>' ?></span>
          <span class="tag tag-open">⭐ <?= number_format($worker['rating'],1) ?>/5</span>
          <?php if($worker['daily_rate']): ?><span class="tag tag-pending">💰 ₹<?= number_format($worker['daily_rate']) ?>/day</span><?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Edit Form -->
    <div style="background:var(--card);border-radius:20px;padding:30px;border:1px solid rgba(255,255,255,.06);max-width:700px">
      <form method="POST">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
          <div class="form-group">
            <label>FULL NAME *</label>
            <input type="text" name="full_name" value="<?= $worker['full_name'] ?>" required/>
          </div>
          <div class="form-group">
            <label>TRADE / SKILL *</label>
            <select name="trade" required>
              <?php foreach(['Plumber','Electrician','Kamgar','Painter','Carpenter','Mason','Welder','Gavandi','Other'] as $t): ?>
              <option <?= $worker['trade']==$t?'selected':'' ?>><?= $t ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>CITY *</label>
            <input type="text" name="city" value="<?= $worker['city'] ?>" required/>
          </div>
          <div class="form-group">
            <label>EXPERIENCE (Years)</label>
            <input type="number" name="experience" value="<?= $worker['experience'] ?>" min="0" max="50"/>
          </div>
          <div class="form-group">
            <label>DAILY RATE (₹)</label>
            <input type="number" name="daily_rate" value="<?= $worker['daily_rate'] ?>" min="0" step="50"/>
          </div>
          <div class="form-group">
            <label>AADHAR NUMBER</label>
            <input type="text" name="aadhar_no" value="<?= $worker['aadhar_no'] ?>" placeholder="XXXX XXXX XXXX" maxlength="14"/>
          </div>
        </div>

        <div class="form-group">
          <label>FULL ADDRESS</label>
          <input type="text" name="address" value="<?= $worker['address'] ?>" placeholder="House no, street, area..."/>
        </div>

        <div class="form-group">
          <label>BIO / ABOUT YOU</label>
          <textarea name="bio" rows="3" placeholder="Tell contractors about your skills and experience..."><?= $worker['bio'] ?></textarea>
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
            <input type="checkbox" name="is_available" <?= $worker['is_available']?'checked':'' ?> style="width:18px;height:18px;accent-color:var(--saffron)"/>
            <span>I am currently available for work</span>
          </label>
        </div>

        <div style="background:rgba(255,255,255,.03);border-radius:12px;padding:18px;margin-bottom:18px">
          <div style="font-family:'Baloo 2',sans-serif;font-weight:700;margin-bottom:12px">🔒 Change Password (optional)</div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group" style="margin-bottom:0">
              <label>NEW PASSWORD</label>
              <input type="password" name="new_password" placeholder="Leave blank to keep current"/>
            </div>
            <div class="form-group" style="margin-bottom:0">
              <label>CONFIRM PASSWORD</label>
              <input type="password" name="confirm_password" placeholder="Repeat new password"/>
            </div>
          </div>
        </div>

        <button type="submit" class="btn-card btn-worker">💾 <?= t('save') ?></button>
      </form>
    </div>
  </div>
</div>
</body></html>
