<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireAdmin();

// Stats
$totalWorkers = $conn->query("SELECT COUNT(*) c FROM workers")->fetch_assoc()['c'];
$totalContrs  = $conn->query("SELECT COUNT(*) c FROM contractors")->fetch_assoc()['c'];
$totalJobs    = $conn->query("SELECT COUNT(*) c FROM jobs")->fetch_assoc()['c'];
$openJobs     = $conn->query("SELECT COUNT(*) c FROM jobs WHERE status='open'")->fetch_assoc()['c'];
$totalApps    = $conn->query("SELECT COUNT(*) c FROM applications")->fetch_assoc()['c'];
$acceptedApps = $conn->query("SELECT COUNT(*) c FROM applications WHERE status='accepted'")->fetch_assoc()['c'];
$totalReviews = $conn->query("SELECT COUNT(*) c FROM reviews")->fetch_assoc()['c'];
$avgRating    = $conn->query("SELECT ROUND(AVG(rating),1) r FROM reviews")->fetch_assoc()['r'];

// Workers by trade
$tradeData = []; $tradeLabels = [];
$r = $conn->query("SELECT trade, COUNT(*) cnt FROM workers GROUP BY trade ORDER BY cnt DESC");
if ($r) while ($row=$r->fetch_assoc()) { $tradeLabels[] = $row['trade']; $tradeData[] = $row['cnt']; }

// Jobs by trade
$jobTradeData = []; $jobTradeLabels = [];
$r = $conn->query("SELECT trade_required, COUNT(*) cnt FROM jobs GROUP BY trade_required ORDER BY cnt DESC");
if ($r) while ($row=$r->fetch_assoc()) { $jobTradeLabels[] = $row['trade_required']; $jobTradeData[] = $row['cnt']; }

// Workers by city
$cityData = []; $cityLabels = [];
$r = $conn->query("SELECT city, COUNT(*) cnt FROM workers GROUP BY city ORDER BY cnt DESC LIMIT 8");
if ($r) while ($row=$r->fetch_assoc()) { $cityLabels[] = $row['city']; $cityData[] = $row['cnt']; }

// Applications by status
$appStatus = []; $appLabels = [];
$r = $conn->query("SELECT status, COUNT(*) cnt FROM applications GROUP BY status");
if ($r) while ($row=$r->fetch_assoc()) { $appLabels[] = ucfirst($row['status']); $appStatus[] = $row['cnt']; }

// Monthly registrations (last 6 months) - workers
$monthlyWorkers = []; $monthLabels = [];
for ($i=5; $i>=0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $label = date('M Y', strtotime("-$i months"));
    $cnt   = $conn->query("SELECT COUNT(*) c FROM workers WHERE DATE_FORMAT(created_at,'%Y-%m')='$month'")->fetch_assoc()['c'];
    $monthLabels[]    = $label;
    $monthlyWorkers[] = $cnt;
}
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Reports – KamgarSetu Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<style>
  .chart-card { background:var(--card); border-radius:16px; padding:24px; border:1px solid rgba(255,255,255,.06); }
  .chart-title { font-family:'Baloo 2',sans-serif; font-weight:800; margin-bottom:18px; font-size:1rem; }
  .charts-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(340px,1fr)); gap:22px; margin-bottom:22px; }
</style>
</head>
<body>
<nav>
  <a href="../index.php" class="logo">Kamgar<span>Setu</span></a>
  <div class="nav-user">
    <?= langSwitcher('navbar') ?><span class="dot-live"></span><span>🛡️ <?= $_SESSION['admin_name'] ?></span><a href="logout.php" class="nav-logout"><?= t('logout') ?></a></div>
</nav>
<div class="dash-wrap">
  <div class="sidebar">
    <div class="sidebar-logo">Admin<span>Panel</span></div>
    <nav>
      <a href="dashboard.php">🏠 Dashboard</a>
      <a href="manage_workers.php">👷 Workers</a>
      <a href="manage_contractors.php">🏗️ Contractors</a>
      <a href="manage_jobs.php">📋 Jobs</a>
      <a href="manage_applications.php">📨 Applications</a>
      <a href="reports.php" class="active">📊 Reports</a>
    </nav>
  </div>
  <div class="dash-main">
    <div class="page-title">📊 Reports & Analytics</div>
    <div class="page-sub">Visual overview of portal performance</div>

    <!-- Summary Stats -->
    <div class="stat-cards">
      <div class="stat-card"><div class="stat-card-val" style="color:var(--saffron)"><?= $totalWorkers ?></div><div class="stat-card-label">👷 Workers</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--green)"><?= $totalContrs ?></div><div class="stat-card-label">🏗️ Contractors</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--gold)"><?= $totalJobs ?></div><div class="stat-card-label">📋 Total Jobs</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--green)"><?= $openJobs ?></div><div class="stat-card-label">✅ Open Jobs</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--saffron)"><?= $totalApps ?></div><div class="stat-card-label">📨 Applications</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--green)"><?= $acceptedApps ?></div><div class="stat-card-label">🤝 Accepted</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--gold)"><?= $totalReviews ?></div><div class="stat-card-label">⭐ Reviews</div></div>
      <div class="stat-card"><div class="stat-card-val" style="color:var(--gold)"><?= $avgRating ?: 'N/A' ?></div><div class="stat-card-label">Avg Rating</div></div>
    </div>

    <div class="charts-grid">
      <!-- Workers by Trade - Bar Chart -->
      <div class="chart-card">
        <div class="chart-title">👷 Workers by Trade</div>
        <canvas id="workerTradeChart" height="220"></canvas>
      </div>

      <!-- Jobs by Trade - Doughnut -->
      <div class="chart-card">
        <div class="chart-title">📋 Jobs by Trade</div>
        <canvas id="jobTradeChart" height="220"></canvas>
      </div>

      <!-- Monthly Worker Registrations - Line -->
      <div class="chart-card">
        <div class="chart-title">📈 Worker Registrations (Last 6 Months)</div>
        <canvas id="monthlyChart" height="220"></canvas>
      </div>

      <!-- Application Status - Pie -->
      <div class="chart-card">
        <div class="chart-title">📨 Application Status Breakdown</div>
        <canvas id="appStatusChart" height="220"></canvas>
      </div>

      <!-- Workers by City - Horizontal Bar -->
      <div class="chart-card" style="grid-column:1/-1">
        <div class="chart-title">📍 Workers by City</div>
        <canvas id="cityChart" height="120"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
Chart.defaults.color = '#8892B0';
Chart.defaults.font.family = "'Hind', sans-serif";

const colors = ['#FF6B00','#00C896','#FFD700','#FF4757','#7B68EE','#00B4D8','#F72585','#4CC9F0'];

// Workers by Trade — Bar
new Chart(document.getElementById('workerTradeChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($tradeLabels) ?>,
    datasets: [{ label: 'Workers', data: <?= json_encode($tradeData) ?>,
      backgroundColor: colors, borderRadius: 8, borderSkipped: false }]
  },
  options: { plugins:{ legend:{display:false} }, scales:{ x:{grid:{color:'rgba(255,255,255,.04)'}}, y:{grid:{color:'rgba(255,255,255,.04)'},ticks:{stepSize:1}} } }
});

// Jobs by Trade — Doughnut
new Chart(document.getElementById('jobTradeChart'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($jobTradeLabels) ?>,
    datasets: [{ data: <?= json_encode($jobTradeData) ?>, backgroundColor: colors, borderWidth:2, borderColor:'#0F3460' }]
  },
  options: { plugins:{ legend:{position:'right', labels:{color:'#8892B0',padding:14,font:{size:12}}} }, cutout:'65%' }
});

// Monthly Registrations — Line
new Chart(document.getElementById('monthlyChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode($monthLabels) ?>,
    datasets: [{ label: 'New Workers', data: <?= json_encode($monthlyWorkers) ?>,
      borderColor:'#FF6B00', backgroundColor:'rgba(255,107,0,.1)', tension:.4, fill:true,
      pointBackgroundColor:'#FF6B00', pointRadius:5 }]
  },
  options: { plugins:{ legend:{display:false} }, scales:{ x:{grid:{color:'rgba(255,255,255,.04)'}}, y:{grid:{color:'rgba(255,255,255,.04)'},ticks:{stepSize:1}} } }
});

// Application Status — Pie
new Chart(document.getElementById('appStatusChart'), {
  type: 'pie',
  data: {
    labels: <?= json_encode($appLabels) ?>,
    datasets: [{ data: <?= json_encode($appStatus) ?>, backgroundColor:['#FFD700','#7B68EE','#00C896','#FF4757'], borderWidth:2, borderColor:'#0F3460' }]
  },
  options: { plugins:{ legend:{position:'right', labels:{color:'#8892B0',padding:14}} } }
});

// Workers by City — Horizontal Bar
new Chart(document.getElementById('cityChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($cityLabels) ?>,
    datasets: [{ label: 'Workers', data: <?= json_encode($cityData) ?>,
      backgroundColor:'rgba(0,200,150,.7)', borderRadius:6, borderSkipped:false }]
  },
  options: {
    indexAxis: 'y',
    plugins:{ legend:{display:false} },
    scales:{ x:{grid:{color:'rgba(255,255,255,.04)'},ticks:{stepSize:1}}, y:{grid:{color:'rgba(255,255,255,.04)'}} }
  }
});
</script>
</body></html>
