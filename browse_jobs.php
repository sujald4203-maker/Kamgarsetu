<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireWorker();
$wid    = $_SESSION['worker_id'];
$worker = $conn->query("SELECT * FROM workers WHERE id=$wid")->fetch_assoc();

// Handle Apply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_job'])) {
    $job_id = (int)$_POST['job_id'];
    $note   = clean($_POST['cover_note'] ?? '');
    $wage   = (float)($_POST['expected_wage'] ?? 0);
    $exists = $conn->query("SELECT id FROM applications WHERE job_id=$job_id AND worker_id=$wid")->num_rows;
    if ($exists) {
        setFlash('error','⚠️ You already applied for this job!');
    } else {
        $conn->query("INSERT INTO applications (job_id,worker_id,cover_note,expected_wage) VALUES ($job_id,$wid,'$note',$wage)");
        $jobRow = $conn->query("SELECT j.contractor_id,j.title,c.full_name as cname FROM jobs j JOIN contractors c ON j.contractor_id=c.id WHERE j.id=$job_id")->fetch_assoc();
        if ($jobRow) {
            $msg = $conn->real_escape_string("📨 New application from ".$worker['full_name']." for: ".$jobRow['title']);
            $conn->query("INSERT INTO notifications (user_type,user_id,message,link) VALUES ('contractor',{$jobRow['contractor_id']},'$msg','applications.php')");
        }
        setFlash('success','✅ Application submitted successfully!');
    }
    header("Location: browse_jobs.php"); exit;
}

// Filters
$city   = isset($_GET['city'])  ? clean($_GET['city'])  : '';
$trade  = isset($_GET['trade']) ? clean($_GET['trade']) : '';
$search = isset($_GET['q'])     ? clean($_GET['q'])     : '';

$where = "j.status='open' AND j.is_approved=1";
if ($city)   $where .= " AND j.city LIKE '%$city%'";
if ($trade)  $where .= " AND j.trade_required='$trade'";
if ($search) $where .= " AND (j.title LIKE '%$search%' OR j.description LIKE '%$search%')";

$result = $conn->query("
    SELECT j.id, j.title, j.description, j.trade_required, j.city, j.location,
           j.workers_needed, j.daily_wage, j.duration_days, j.start_date, j.created_at,
           c.id AS cid, c.full_name AS cname, c.company_name, c.is_verified AS c_verified,
           (SELECT COUNT(*) FROM applications WHERE job_id=j.id) AS app_count,
           (SELECT COUNT(*) FROM applications WHERE job_id=j.id AND worker_id=$wid) AS applied
    FROM jobs j INNER JOIN contractors c ON j.contractor_id=c.id
    WHERE $where ORDER BY j.created_at DESC
");
$jobs = [];
if ($result) while ($r=$result->fetch_assoc()) $jobs[] = $r;

$cityRes = $conn->query("SELECT DISTINCT city FROM jobs WHERE status='open' AND is_approved=1 ORDER BY city");
$cities = [];
if ($cityRes) while ($r=$cityRes->fetch_assoc()) $cities[] = $r['city'];

$trades = ['Plumber','Electrician','Kamgar','Painter','Carpenter','Mason','Welder','Gavandi','Other'];
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Browse Jobs – KamgarSetu</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/>
</head>
<body>

<nav>
  <a href="../index.php" class="logo">Kamgar<span>Setu</span></a>
  <div class="nav-user">
    <?= langSwitcher('navbar') ?>
    <span>👷 <?= htmlspecialchars($worker['full_name']) ?></span>
    <a href="logout.php" class="nav-logout"><?= t('logout') ?></a>
  </div>
</nav>

<div class="dash-wrap">
  <div class="sidebar">
    <div class="sidebar-logo">Kamgar<span>Setu</span></div>
    <nav>
      <a href="dashboard.php">🏠 <?= t('dashboard') ?></a>
      <a href="browse_jobs.php" class="active">🔍 <?= t('browse_jobs') ?></a>
      <a href="my_applications.php">📋 <?= t('applications') ?></a>
      <a href="notifications.php">🔔 <?= t('notifications') ?></a>
      <a href="chat.php">💬 <?= t('messages') ?></a>
      <a href="profile.php">👤 <?= t('profile') ?></a>
    </nav>
  </div>

  <div class="dash-main">
    <?php getFlash(); ?>

    <div class="page-title">🔍 <?= t('browse_jobs') ?></div>
    <div class="page-sub"><?= count($jobs) ?> job(s) available — posted by verified contractors</div>

    <!-- SEARCH BAR -->
    <form method="GET" style="display:flex;gap:10px;margin-bottom:22px;flex-wrap:wrap;align-items:flex-end;">
      <div style="flex:2;min-width:180px;">
        <label style="display:block;font-size:.72rem;color:var(--muted);margin-bottom:5px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;"><?= t('search') ?></label>
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Job title, trade, description..."
          style="width:100%;padding:10px 14px;background:rgba(255,255,255,.05);border:1.5px solid var(--border);border-radius:10px;color:var(--light);font-family:'Hind',sans-serif;font-size:.92rem;outline:none;"/>
      </div>
      <div style="flex:1;min-width:140px;">
        <label style="display:block;font-size:.72rem;color:var(--muted);margin-bottom:5px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;"><?= t('city') ?></label>
        <select name="city" style="width:100%;padding:10px 14px;background:rgba(255,255,255,.05);border:1.5px solid var(--border);border-radius:10px;color:var(--light);font-family:'Hind',sans-serif;outline:none;">
          <option value=""><?= t('all_cities') ?></option>
          <?php foreach($cities as $c): ?>
            <option value="<?= htmlspecialchars($c) ?>" <?= $city===$c?'selected':'' ?>><?= htmlspecialchars($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="flex:1;min-width:140px;">
        <label style="display:block;font-size:.72rem;color:var(--muted);margin-bottom:5px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;"><?= t('trade') ?></label>
        <select name="trade" style="width:100%;padding:10px 14px;background:rgba(255,255,255,.05);border:1.5px solid var(--border);border-radius:10px;color:var(--light);font-family:'Hind',sans-serif;outline:none;">
          <option value=""><?= t('all_trades') ?></option>
          <?php foreach($trades as $t): ?>
            <option value="<?= $t ?>" <?= $trade===$t?'selected':'' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="display:flex;gap:8px;align-self:flex-end;">
        <button type="submit" class="btn-card btn-worker btn-sm" style="padding:10px 20px;">🔍 Search</button>
        <a href="browse_jobs.php" class="btn-card btn-outline-saffron btn-sm" style="padding:10px 16px;"><?= t('reset') ?></a>
      </div>
    </form>

    <!-- TRADE FILTER PILLS -->
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:22px;">
      <a href="?city=<?= urlencode($city) ?>&q=<?= urlencode($search) ?>"
         style="padding:6px 14px;border-radius:20px;font-size:.78rem;font-weight:700;text-decoration:none;
                background:<?= $trade===''?'var(--saffron)':'rgba(255,255,255,.06)' ?>;
                color:<?= $trade===''?'#fff':'var(--muted)' ?>;
                border:1px solid <?= $trade===''?'var(--saffron)':'var(--border)' ?>;">
        <?= t('all_trades') ?>
      </a>
      <?php foreach($trades as $t):
        $cnt = $conn->query("SELECT COUNT(*) c FROM jobs WHERE status='open' AND is_approved=1 AND trade_required='$t'")->fetch_assoc()['c'];
        if (!$cnt) continue;
      ?>
      <a href="?trade=<?= urlencode($t) ?>&city=<?= urlencode($city) ?>&q=<?= urlencode($search) ?>"
         style="padding:6px 14px;border-radius:20px;font-size:.78rem;font-weight:700;text-decoration:none;
                background:<?= $trade===$t?'var(--saffron)':'rgba(255,255,255,.06)' ?>;
                color:<?= $trade===$t?'#fff':'var(--muted)' ?>;
                border:1px solid <?= $trade===$t?'var(--saffron)':'var(--border)' ?>;">
        <?= $t ?> <span style="opacity:.7">(<?= $cnt ?>)</span>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- JOB LIST -->
    <?php if (empty($jobs)): ?>
      <div style="text-align:center;padding:60px;background:var(--card);border-radius:var(--radius-lg);color:var(--muted);">
        <div style="font-size:3rem;margin-bottom:12px;">🔍</div>
        <div style="font-size:1rem;margin-bottom:6px;"><?= t('no_jobs') ?></div>
        <div style="font-size:.86rem;">Try different filters or check back later</div>
        <a href="browse_jobs.php" class="btn-card btn-worker" style="width:auto;padding:10px 24px;display:inline-block;margin-top:16px;"><?= t('clear_filters') ?></a>
      </div>
    <?php else: ?>

      <?php foreach($jobs as $j): ?>
      <!-- JOB CARD FULL WIDTH -->
     <div class="job-card-full" onclick="openApply(
    <?= $j['id'] ?>,
    '<?= addslashes(htmlspecialchars($j['title'])) ?>',
    <?= (float)$j['daily_wage'] ?>,
    '<?= addslashes(htmlspecialchars($j['cname'])) ?>',
    '<?= addslashes(htmlspecialchars($j['company_name'] ?? '')) ?>',
    '<?= addslashes(htmlspecialchars($j['trade_required'])) ?>',
    '<?= addslashes(htmlspecialchars($j['city'])) ?>',
    <?= (int)$j['duration_days'] ?>,
    <?= (int)$j['workers_needed'] ?>,
    '<?= $j['start_date'] ? date('d M Y', strtotime($j['start_date'])) : '' ?>',
    <?= (int)$j['app_count'] ?>,
    '<?= addslashes(htmlspecialchars(substr($j['description'],0,300))) ?>',
    '<?= $j['applied'] ? '1' : '0' ?>',
    '<?= date('d M Y', strtotime($j['created_at'])) ?>',
    '<?= $j['c_verified'] ? '1' : '0' ?>'
  )">
  <?php if($j['applied']): ?><div class="applied-banner">✅ Already Applied — tap to view</div><?php endif; ?>
  <div class="jcf-top">
          <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;">
            <div class="jcf-title"><?= htmlspecialchars($j['title']) ?></div>
            <?php if($j['applied']): ?>
              <span class="tag tag-accepted" style="flex-shrink:0;">✅ Applied</span>
            <?php else: ?>
              <span class="tag tag-open" style="flex-shrink:0;"><?= htmlspecialchars($j['trade_required']) ?></span>
            <?php endif; ?>
          </div>

          <!-- Tags row -->
          <div class="jcf-tags">
            <span class="tag tag-open">🔧 <?= htmlspecialchars($j['trade_required']) ?></span>
            <span class="tag tag-pending">📍 <?= htmlspecialchars($j['city']) ?><?= $j['location']?' – '.htmlspecialchars($j['location']):'' ?></span>
            <span class="tag" style="background:var(--gold-light);color:var(--gold);">💰 ₹<?= number_format((float)$j['daily_wage']) ?>/day</span>
            <span class="tag" style="background:rgba(255,255,255,.06);color:var(--muted);">⏱️ <?= $j['duration_days'] ?> day(s)</span>
            <span class="tag" style="background:rgba(255,255,255,.06);color:var(--muted);">👷 Need <?= $j['workers_needed'] ?></span>
          </div>

          <!-- Description -->
          <div class="jcf-desc">
            <?= htmlspecialchars(substr($j['description'],0,200)) ?><?= strlen($j['description'])>200?'...':'' ?>
          </div>

          <!-- Meta -->
          <div class="jcf-meta" style="margin-top:10px;margin-bottom:0;">
            📅 Start: <?= $j['start_date']?date('d M Y',strtotime($j['start_date'])):'Flexible' ?>
            &nbsp;·&nbsp;
            📨 <?= $j['app_count'] ?> application(s)
            &nbsp;·&nbsp;
            🕐 Posted <?= date('d M Y',strtotime($j['created_at'])) ?>
          </div>
        </div>

        <!-- BOTTOM SECTION — Contractor + Apply -->
        <div class="jcf-bottom">
          <!-- Contractor who posted -->
          <div class="jcf-contractor">
            <div class="jcf-avatar"><?= strtoupper(substr($j['cname'],0,1)) ?></div>
            <div>
              <div class="jcf-cname">
                <?= htmlspecialchars($j['cname']) ?>
                <?php if($j['c_verified']): ?><span style="color:var(--green);font-size:.72rem;"> ✔️ <?= t('verified') ?></span><?php endif; ?>
              </div>
              <div class="jcf-cmeta">🏢 <?= $j['company_name']?htmlspecialchars($j['company_name']):'<?= t('individual') ?>' ?></div>
            </div>
          </div>

          <!-- Apply button -->
          <?php if($j['applied']): ?>
            <div style="display:flex;align-items:center;gap:10px;">
              <span class="tag tag-accepted">✅ <?= t('already_applied') ?></span>
              <a href="my_applications.php" style="color:var(--muted);font-size:.8rem;text-decoration:underline;"><?= t('check_status') ?></a>
            </div>
          <?php else: ?>
            <button class="btn-card btn-worker btn-sm" style="padding:10px 22px;"
  onclick="openApply(
    <?= $j['id'] ?>,
    '<?= addslashes(htmlspecialchars($j['title'])) ?>',
    <?= (float)$j['daily_wage'] ?>,
    '<?= addslashes(htmlspecialchars($j['cname'])) ?>',
    '<?= addslashes(htmlspecialchars($j['company_name'] ?? '')) ?>',
    '<?= addslashes(htmlspecialchars($j['trade_required'])) ?>',
    '<?= addslashes(htmlspecialchars($j['city'])) ?>',
    <?= (int)$j['duration_days'] ?>,
    <?= (int)$j['workers_needed'] ?>,
    '<?= $j['start_date'] ? date('d M Y', strtotime($j['start_date'])) : '' ?>',
    <?= (int)$j['app_count'] ?>,
    '<?= addslashes(htmlspecialchars(substr($j['description'],0,300))) ?>',
    '<?= $j['applied'] ? '1' : '0' ?>',
    '<?= date('d M Y', strtotime($j['created_at'])) ?>',
    '<?= $j['c_verified'] ? '1' : '0' ?>'
  )">
  <?= t('apply_now') ?>
</button>
          <?php endif; ?>
        </div>

      </div>
      <?php endforeach; ?>

    <?php endif; ?>
  </div>
</div>

<!-- APPLY MODAL -->
<!-- JOB DETAIL + APPLY MODAL -->
<div class="modal-overlay" id="applyModal">
  <div class="modal">
    <!-- Header -->
    <div class="modal-header">
      <div class="modal-icon">🔧</div>
      <div class="modal-header-text">
        <h3 id="modalJobTitle">Job Title</h3>
        <div class="modal-sub" id="modalPostedDate"></div>
      </div>
      <button class="modal-close" onclick="closeApply()">✕</button>
    </div>

    <div class="modal-body">
      <!-- Wage badge -->
      <div class="modal-wage-badge" id="modalWage">₹0/day</div>

      <!-- Info grid -->
      <div class="modal-info-grid">
        <div class="modal-info-item">
          <div class="modal-info-label">🔧 Trade</div>
          <div class="modal-info-val" id="modalTrade">—</div>
        </div>
        <div class="modal-info-item">
          <div class="modal-info-label">📍 Location</div>
          <div class="modal-info-val" id="modalCity">—</div>
        </div>
        <div class="modal-info-item">
          <div class="modal-info-label">⏱️ Duration</div>
          <div class="modal-info-val" id="modalDuration">—</div>
        </div>
        <div class="modal-info-item">
          <div class="modal-info-label">👷 Workers Needed</div>
          <div class="modal-info-val" id="modalWorkers">—</div>
        </div>
        <div class="modal-info-item">
          <div class="modal-info-label">📅 Start Date</div>
          <div class="modal-info-val" id="modalStart">—</div>
        </div>
        <div class="modal-info-item">
          <div class="modal-info-label">📨 Applications</div>
          <div class="modal-info-val" id="modalApps">—</div>
        </div>
      </div>

      <!-- Description -->
      <div style="font-size:.72rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">Job Description</div>
      <div class="modal-desc-box" id="modalDesc">—</div>

      <!-- Contractor row -->
      <div class="modal-contractor-row">
        <div class="c-av" id="modalContractorAv">?</div>
        <div>
          <div style="font-weight:700;font-size:.9rem;" id="modalContractorName">—</div>
          <div style="font-size:.76rem;color:var(--green);" id="modalContractorCo">—</div>
        </div>
        <div id="modalVerifiedBadge" style="margin-left:auto;"></div>
      </div>

      <!-- Apply form -->
      <div id="applyFormWrap">
        <div style="border-top:1px solid var(--border);padding-top:18px;margin-top:4px;">
          <div style="font-size:.78rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px;">Submit Your Application</div>
          <form method="POST" action="browse_jobs.php">
            <input type="hidden" name="apply_job" value="1"/>
            <input type="hidden" name="job_id" id="applyJobId"/>
            <div class="form-group">
              <label>Your Expected Daily Wage (₹)</label>
              <input type="number" name="expected_wage" id="applyWage" placeholder="e.g. 650" min="0"/>
            </div>
            <div class="form-group">
              <label>Cover Note <span style="font-weight:400;text-transform:none;letter-spacing:0;opacity:.6;">(optional)</span></label>
              <textarea name="cover_note" rows="3" placeholder="Tell the contractor about your experience and skills..."></textarea>
            </div>
            <div style="background:var(--green-light);border:1px solid rgba(0,200,150,.2);border-radius:10px;padding:10px 14px;margin-bottom:16px;font-size:.82rem;color:var(--green);display:flex;align-items:center;gap:8px;">
              ✅ Your application goes directly to the contractor.
            </div>
            <button type="submit" class="btn-card btn-worker"><?= t('submit_application') ?> →</button>
          </form>
        </div>
      </div>

      <!-- Already applied state -->
      <div id="alreadyAppliedWrap" style="display:none;border-top:1px solid var(--border);padding-top:18px;margin-top:4px;">
        <div style="background:var(--green-light);border:1px solid rgba(0,200,150,.25);border-radius:12px;padding:16px 18px;text-align:center;">
          <div style="font-size:1.6rem;margin-bottom:6px;">✅</div>
          <div style="font-weight:700;color:var(--green);margin-bottom:4px;"><?= t('already_applied') ?></div>
          <div style="font-size:.82rem;color:var(--muted);margin-bottom:12px;">You've already submitted an application for this job.</div>
          <a href="my_applications.php" class="btn-card btn-outline-green btn-sm" style="width:auto;padding:8px 20px;display:inline-flex;"><?= t('check_status') ?> →</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function openApply(id, title, wage, cname, company, trade, city, duration, workers, start, apps, desc, applied, postedDate, cverified) {
  document.getElementById('applyJobId').value = id;
  document.getElementById('modalJobTitle').textContent = title;
  document.getElementById('modalPostedDate').textContent = '🕐 Posted ' + postedDate;
  document.getElementById('modalWage').textContent = '₹' + parseInt(wage).toLocaleString('en-IN') + ' / day';
  document.getElementById('modalTrade').textContent = trade;
  document.getElementById('modalCity').textContent = city;
  document.getElementById('modalDuration').textContent = duration + ' day(s)';
  document.getElementById('modalWorkers').textContent = workers;
  document.getElementById('modalStart').textContent = start || 'Flexible';
  document.getElementById('modalApps').textContent = apps + ' applied';
  document.getElementById('modalDesc').textContent = desc;
  document.getElementById('applyWage').value = wage;
  var cn = cname || '?';
  document.getElementById('modalContractorAv').textContent = cn.charAt(0).toUpperCase();
  document.getElementById('modalContractorName').textContent = cn;
  document.getElementById('modalContractorCo').textContent = company ? '🏢 ' + company : '';
  document.getElementById('modalVerifiedBadge').innerHTML = cverified == '1'
    ? '<span class="tag tag-accepted" style="font-size:.72rem;">✔️ Verified</span>' : '';

  if (applied == '1') {
    document.getElementById('applyFormWrap').style.display = 'none';
    document.getElementById('alreadyAppliedWrap').style.display = 'block';
  } else {
    document.getElementById('applyFormWrap').style.display = 'block';
    document.getElementById('alreadyAppliedWrap').style.display = 'none';
  }
  document.getElementById('applyModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeApply() {
  document.getElementById('applyModal').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('applyModal').addEventListener('click', function(e) { if(e.target===this) closeApply(); });
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeApply(); });
</script>
</body>
</html>
