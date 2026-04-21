<?php
require_once 'includes/config.php';
require_once 'includes/lang.php';

if (isset($_SESSION['worker_id']))     redirect('worker/dashboard.php');
if (isset($_SESSION['contractor_id'])) redirect('contractor/dashboard.php');
if (isset($_SESSION['admin_id']))      redirect('admin/dashboard.php');

$error = '';

// ── Login ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['register'])) {
    $role = clean($_POST['role'] ?? '');
    if ($role === 'worker') {
        $mobile = clean($_POST['mobile']);
        $pass   = $_POST['password'];
        $row = $conn->query("SELECT * FROM workers WHERE mobile='$mobile' AND is_active=1")->fetch_assoc();
        if ($row && password_verify($pass, $row['password'])) {
            $_SESSION['worker_id']   = $row['id'];
            $_SESSION['worker_name'] = $row['full_name'];
            redirect('worker/dashboard.php');
        } else { $error = "❌ Invalid mobile or password."; }
    } elseif ($role === 'contractor') {
        $email = clean($_POST['email']);
        $pass  = $_POST['password'];
        $row = $conn->query("SELECT * FROM contractors WHERE (email='$email' OR mobile='$email') AND is_active=1")->fetch_assoc();
        if ($row && password_verify($pass, $row['password'])) {
            $_SESSION['contractor_id']   = $row['id'];
            $_SESSION['contractor_name'] = $row['full_name'];
            redirect('contractor/dashboard.php');
        } else { $error = "❌ Invalid email/mobile or password."; }
    } elseif ($role === 'admin') {
        $uname = clean($_POST['username']);
        $pass  = $_POST['password'];
        $adminCount = $conn->query("SELECT COUNT(*) c FROM admins")->fetch_assoc()['c'];
        if ($adminCount == 0) {
            $error = "⚠️ No admin account. Run <a href='setup_admin.php' style='color:var(--gold)'>setup_admin.php</a> first.";
        } else {
            $row = $conn->query("SELECT * FROM admins WHERE username='$uname' AND is_active=1")->fetch_assoc();
            if ($row && password_verify($pass, $row['password'])) {
                $_SESSION['admin_id']   = $row['id'];
                $_SESSION['admin_name'] = $row['full_name'];
                $conn->query("UPDATE admins SET last_login=NOW() WHERE id={$row['id']}");
                redirect('admin/dashboard.php');
            } else {
                $error = "❌ Wrong username or password. <a href='setup_admin.php' style='color:var(--gold)'>Reset?</a>";
            }
        }
    }
}

// ── Register ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $role  = clean($_POST['role']);
    $name  = clean($_POST['reg_name']);
    $mob   = clean($_POST['reg_mobile']);
    $city  = clean($_POST['reg_city']);
    $pass  = password_hash($_POST['reg_password'], PASSWORD_BCRYPT);
    if ($role === 'worker') {
        $trade = clean($_POST['trade']);
        $exists = $conn->query("SELECT id FROM workers WHERE mobile='$mob'")->num_rows;
        if ($exists) { $error = "⚠️ Mobile already registered!"; }
        else {
            $conn->query("INSERT INTO workers (full_name,mobile,password,trade,city) VALUES ('$name','$mob','$pass','$trade','$city')");
            setFlash('success','✅ Account created! Please login.');
            redirect('index.php');
        }
    } elseif ($role === 'contractor') {
        $email = clean($_POST['reg_email']);
        $comp  = clean($_POST['company']);
        $exists = $conn->query("SELECT id FROM contractors WHERE mobile='$mob' OR email='$email'")->num_rows;
        if ($exists) { $error = "⚠️ Mobile/Email already registered!"; }
        else {
            $conn->query("INSERT INTO contractors (full_name,mobile,email,password,company_name,city) VALUES ('$name','$mob','$email','$pass','$comp','$city')");
            setFlash('success','✅ Contractor account created! Please login.');
            redirect('index.php');
        }
    }
}

// Stats
$wCount = $conn->query("SELECT COUNT(*) as c FROM workers WHERE is_active=1")->fetch_assoc()['c'];
$cCount = $conn->query("SELECT COUNT(*) as c FROM contractors WHERE is_active=1")->fetch_assoc()['c'];
$jCount = $conn->query("SELECT COUNT(*) as c FROM jobs WHERE status='open' AND is_approved=1")->fetch_assoc()['c'];

// Translations for JS (passed as JSON)
$jsLang = [
  'register_worker'     => ['en'=>'Register as Worker 👷',      'mr'=>'कामगार म्हणून नोंदणी करा 👷',    'hi'=>'कामगार के रूप में पंजीकरण 👷'],
  'register_contractor' => ['en'=>'Register as Contractor 🏗️', 'mr'=>'कंत्राटदार म्हणून नोंदणी करा 🏗️','hi'=>'ठेकेदार के रूप में पंजीकरण 🏗️'],
  'free_worker_acc'     => ['en'=>'Create a free worker account.','mr'=>'मोफत कामगार खाते तयार करा.','hi'=>'मुफ्त कामगार खाता बनाएं।'],
  'reg_contractor_desc' => ['en'=>'Register to post jobs and hire workers.','mr'=>'नोकऱ्या पोस्ट करण्यासाठी आणि कामगार नियुक्त करण्यासाठी नोंदणी करा.','hi'=>'नौकरियाँ पोस्ट करने और कामगार नियुक्त करने के लिए पंजीकरण करें।'],
  'create_account'      => ['en'=>'Create Account',              'mr'=>'खाते तयार करा',                   'hi'=>'खाता बनाएं'],
];
$jsLangJson = json_encode(array_map(fn($v) => $v[$LANG] ?? $v['en'], $jsLang));
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title><?= t('site_name') ?> – <?= t('login') ?></title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="css/style.css"/>
</head>
<body>

<!-- Language Switcher — fixed top right -->
<div class="lang-top-bar"><?= langSwitcher('navbar') ?></div>

<!-- NAV -->
<nav>
  <div class="logo">Kamgar<span>Setu</span></div>
  <div class="nav-links">
    <a href="index.php" class="active"><?= t('login') ?></a>
    <a href="#jobs"><?= t('browse_jobs') ?></a>
  </div>
</nav>

<!-- HERO -->
<div class="hero">
  <div class="badge">🇮🇳 <?= strtoupper(t('site_name')) ?></div>
  <?php if($LANG === 'mr'): ?>
    <h1><span>कामगारांना</span> कंत्राटदारांशी जोडणारा</h1>
    <p>प्लंबर, इलेक्ट्रिशियन, मजूर आणि बरेच काही — तुमच्या शहरात लगेच शोधा.</p>
  <?php elseif($LANG === 'hi'): ?>
    <h1><span>कामगारों</span> को ठेकेदारों से जोड़ता</h1>
    <p>प्लंबर, इलेक्ट्रीशियन, मजदूर और बहुत कुछ — आपके शहर में तुरंत खोजें।</p>
  <?php else: ?>
    <h1>Connecting <span>Kaamgars</span><br/>with Contractors</h1>
    <p>Find skilled plumbers, electricians, labourers & more — instantly in your city.</p>
  <?php endif; ?>
</div>

<!-- STATS -->
<div class="stats-strip">
  <div class="stat"><div class="stat-num"><?= $wCount ?>+</div><div class="stat-lbl"><?= t('workers') ?></div></div>
  <div class="stat"><div class="stat-num"><?= $cCount ?>+</div><div class="stat-lbl"><?= t('contractor_col') ?></div></div>
  <div class="stat"><div class="stat-num"><?= $jCount ?></div><div class="stat-lbl"><?= t('open_jobs') ?></div></div>
  <div class="stat"><div class="stat-num">18</div><div class="stat-lbl"><?= t('city') ?></div></div>
</div>

<!-- LOGIN SECTION -->
<section class="login-section">
  <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
  <?php getFlash(); ?>

  <div class="section-title">
    <?php
      echo $LANG==='mr' ? 'तुमचे पोर्टल निवडा' :
          ($LANG==='hi' ? 'अपना पोर्टल चुनें'   : 'Choose Your Portal');
    ?>
  </div>

  <div class="login-grid">

    <!-- WORKER -->
    <div class="login-card card-worker">
      <div class="card-icon">👷</div>
      <div class="card-title"><?= t('worker_login') ?></div>
      <div class="card-desc">
        <?= $LANG==='mr' ? 'प्लंबर, इलेक्ट्रिशियन, रंगारी, सुतार आणि बरेच काही' :
           ($LANG==='hi' ? 'प्लंबर, इलेक्ट्रीशियन, पेंटर, बढ़ई और बहुत कुछ'     :
                           'Plumber, Electrician, Labour, Painter, Carpenter & more') ?>
      </div>
      <form method="POST">
        <input type="hidden" name="role" value="worker"/>
        <div class="form-group">
          <label><?= strtoupper(t('mobile')) ?></label>
          <input type="tel" name="mobile" placeholder="<?= t('mobile') ?>" maxlength="10" required/>
        </div>
        <div class="form-group">
          <label><?= strtoupper(t('password')) ?></label>
          <input type="password" name="password" placeholder="<?= t('password') ?>" required/>
        </div>
        <button type="submit" class="btn-card btn-worker">
          <?= $LANG==='mr' ? 'कामगार म्हणून लॉगिन करा →' :
             ($LANG==='hi' ? 'कामगार के रूप में लॉगिन करें →' : 'Login as Worker →') ?>
        </button>
      </form>
      <div class="divider">
        <?= $LANG==='mr' ? 'किंवा' : ($LANG==='hi' ? 'या' : 'OR') ?>
      </div>
      <button class="btn-card btn-outline-saffron" onclick="openModal('worker')">
        <?= $LANG==='mr' ? 'नवीन कामगार? मोफत नोंदणी करा' :
           ($LANG==='hi' ? 'नया कामगार? मुफ्त पंजीकरण करें' : 'New Worker? Register Free') ?>
      </button>
    </div>

    <!-- CONTRACTOR -->
    <div class="login-card card-contractor">
      <div class="card-icon">🏗️</div>
      <div class="card-title"><?= t('contractor_login') ?></div>
      <div class="card-desc">
        <?= $LANG==='mr' ? 'नोकऱ्या पोस्ट करा, कामगार नियुक्त करा, प्रकल्प व्यवस्थापित करा' :
           ($LANG==='hi' ? 'नौकरियाँ पोस्ट करें, कामगार नियुक्त करें, परियोजनाएँ प्रबंधित करें' :
                           'Post jobs, hire skilled workers, manage your projects') ?>
      </div>
      <form method="POST">
        <input type="hidden" name="role" value="contractor"/>
        <div class="form-group">
          <label><?= strtoupper(t('email')) ?> / <?= strtoupper(t('mobile')) ?></label>
          <input type="text" name="email" placeholder="<?= t('email') ?> / <?= t('mobile') ?>" required/>
        </div>
        <div class="form-group">
          <label><?= strtoupper(t('password')) ?></label>
          <input type="password" name="password" placeholder="<?= t('password') ?>" required/>
        </div>
        <button type="submit" class="btn-card btn-contractor">
          <?= $LANG==='mr' ? 'कंत्राटदार म्हणून लॉगिन करा →' :
             ($LANG==='hi' ? 'ठेकेदार के रूप में लॉगिन करें →' : 'Login as Contractor →') ?>
        </button>
      </form>
      <div class="divider">
        <?= $LANG==='mr' ? 'किंवा' : ($LANG==='hi' ? 'या' : 'OR') ?>
      </div>
      <button class="btn-card btn-outline-green" onclick="openModal('contractor')">
        <?= $LANG==='mr' ? 'नवीन कंत्राटदार? नोंदणी करा' :
           ($LANG==='hi' ? 'नया ठेकेदार? पंजीकरण करें' : 'New Contractor? Register') ?>
      </button>
    </div>

    <!-- ADMIN -->
    <div class="login-card card-admin">
      <div class="card-icon">🛡️</div>
      <div class="card-title"><?= t('admin_login') ?></div>
      <div class="card-desc">
        <?= $LANG==='mr' ? 'वापरकर्ते व्यवस्थापित करा, यादी मंजूर करा, पोर्टल नियंत्रण करा' :
           ($LANG==='hi' ? 'उपयोगकर्ता प्रबंधित करें, लिस्टिंग अनुमोदित करें, पोर्टल नियंत्रण करें' :
                           'Manage users, approve listings, oversee portal') ?>
      </div>
      <form method="POST">
        <input type="hidden" name="role" value="admin"/>
        <div class="form-group">
          <label><?= strtoupper(t('username')) ?></label>
          <input type="text" name="username" placeholder="<?= t('username') ?>" required/>
        </div>
        <div class="form-group">
          <label><?= strtoupper(t('password')) ?></label>
          <input type="password" name="password" placeholder="<?= t('password') ?>" required/>
        </div>
        <button type="submit" class="btn-card btn-admin">
          <?= $LANG==='mr' ? 'अॅडमिन पॅनेल उघडा →' :
             ($LANG==='hi' ? 'एडमिन पैनल खोलें →' : 'Enter Admin Panel →') ?>
        </button>
      </form>
      <div style="text-align:center;margin-top:10px;font-size:.8rem;color:#8892b0">
        <?= $LANG==='mr' ? 'पहिल्यांदा?' : ($LANG==='hi' ? 'पहली बार?' : 'First time?') ?>
        <a href="setup_admin.php" style="color:var(--gold)">setup_admin.php</a>
      </div>
    </div>

  </div>
</section>

<!-- REGISTRATION MODAL -->
<div class="modal-overlay" id="regModal">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <h3 id="modalTitle"><?= t('register') ?></h3>
    <p id="modalDesc">
      <?= $LANG==='mr' ? 'मोफत खाते तयार करा' : ($LANG==='hi' ? 'मुफ्त खाता बनाएं' : 'Create your free account') ?>
    </p>
    <form method="POST">
      <input type="hidden" name="register" value="1"/>
      <input type="hidden" name="role" id="modalRole" value="worker"/>
      <div class="form-group">
        <label><?= strtoupper(t('full_name')) ?></label>
        <input type="text" name="reg_name" placeholder="<?= t('full_name') ?>" required/>
      </div>
      <div class="form-group">
        <label><?= strtoupper(t('mobile')) ?></label>
        <input type="tel" name="reg_mobile" placeholder="<?= t('mobile') ?>" maxlength="10" required/>
      </div>
      <div class="form-group" id="emailGroup" style="display:none">
        <label><?= strtoupper(t('email')) ?></label>
        <input type="email" name="reg_email" placeholder="<?= t('email') ?>"/>
      </div>
      <div class="form-group" id="tradeGroup">
        <label><?= strtoupper(t('trade')) ?></label>
        <select name="trade">
          <option value="">
            <?= $LANG==='mr' ? '-- व्यवसाय निवडा --' : ($LANG==='hi' ? '-- व्यवसाय चुनें --' : '-- Select trade --') ?>
          </option>
          <?php foreach(['Plumber','Electrician','Kamgar','Painter','Carpenter','Mason','Welder','Gavandi','Other'] as $tr): ?>
          <option value="<?= $tr ?>"><?= t($tr) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group" id="companyGroup" style="display:none">
        <label><?= strtoupper(t('company')) ?></label>
        <input type="text" name="company" placeholder="<?= t('company') ?>"/>
      </div>
      <div class="form-group">
        <label><?= strtoupper(t('city')) ?></label>
        <input type="text" name="reg_city" placeholder="<?= t('city') ?>" required/>
      </div>
      <div class="form-group">
        <label><?= strtoupper(t('password')) ?></label>
        <input type="password" name="reg_password" placeholder="<?= t('password') ?>" required/>
      </div>
      <button type="submit" class="btn-card btn-worker" id="regSubmitBtn">
        <?= $LANG==='mr' ? 'खाते तयार करा' : ($LANG==='hi' ? 'खाता बनाएं' : 'Create Account') ?>
      </button>
    </form>
  </div>
</div>

<!-- JOB CATEGORIES -->
<section id="jobs" style="padding:50px 40px;max-width:1100px;margin:0 auto">
  <div class="section-title">
    <?= $LANG==='mr' ? 'व्यवसायानुसार शोधा' : ($LANG==='hi' ? 'व्यवसाय के अनुसार खोजें' : 'Browse by Trade') ?>
  </div>
  <div class="cat-grid">
    <?php
    $trades = ['Plumber'=>'🔧','Electrician'=>'⚡','Kamgar'=>'🏗️','Painter'=>'🎨','Carpenter'=>'🪚','Mason'=>'🧱','Welder'=>'🛠️','Gavandi'=>'🪴'];
    foreach($trades as $trade => $emoji):
      $cnt = $conn->query("SELECT COUNT(*) as c FROM workers WHERE trade='$trade' AND is_active=1")->fetch_assoc()['c'];
      if(!$cnt) continue;
    ?>
    <div class="cat-card">
      <div class="cat-emoji"><?= $emoji ?></div>
      <div class="cat-name"><?= t($trade) ?></div>
      <div class="cat-count"><?= $cnt ?> <?= t('workers') ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<footer>
  <strong><?= t('site_name') ?></strong> — <?= t('tagline') ?><br/>
  <small>© 2025 KamgarSetu.</small>
</footer>

<script>
const L = <?= $jsLangJson ?>;
function openModal(type) {
  document.getElementById('modalRole').value      = type;
  document.getElementById('tradeGroup').style.display   = type==='worker'     ? 'block' : 'none';
  document.getElementById('companyGroup').style.display = type==='contractor' ? 'block' : 'none';
  document.getElementById('emailGroup').style.display   = type==='contractor' ? 'block' : 'none';
  document.getElementById('modalTitle').textContent = type==='worker' ? L.register_worker : L.register_contractor;
  document.getElementById('modalDesc').textContent  = type==='worker' ? L.free_worker_acc : L.reg_contractor_desc;
  document.getElementById('regSubmitBtn').className = 'btn-card ' + (type==='worker' ? 'btn-worker' : 'btn-contractor');
  document.getElementById('regModal').classList.add('open');
}
function closeModal() { document.getElementById('regModal').classList.remove('open'); }
document.getElementById('regModal').onclick = function(e){ if(e.target===this) closeModal(); }
</script>
</body>
</html>
