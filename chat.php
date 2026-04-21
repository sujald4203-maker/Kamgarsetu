<?php
require_once '../includes/config.php';
require_once '../includes/lang.php';
requireWorker();
$wid    = $_SESSION['worker_id'];
$worker = $conn->query("SELECT * FROM workers WHERE id=$wid")->fetch_assoc();

// Send message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_msg'])) {
    $job_id  = (int)$_POST['job_id'];
    $msg     = clean($_POST['message']);
    $recv_id = (int)$_POST['receiver_id'];
    if ($msg) {
        $conn->query("INSERT INTO messages (job_id, sender_type, sender_id, receiver_type, receiver_id, message)
                      VALUES ($job_id, 'worker', $wid, 'contractor', $recv_id, '$msg')");
        // Notify contractor
        $notifMsg = $conn->real_escape_string("💬 New message from " . $worker['full_name']);
        $conn->query("INSERT INTO notifications (user_type, user_id, message, link)
                      VALUES ('contractor', $recv_id, '$notifMsg', 'chat.php?job_id=$job_id')");
    }
    header("Location: chat.php?job_id=$job_id");
    exit;
}

// Get accepted jobs (worker can only chat for accepted jobs)
$acceptedJobs = $conn->query("
    SELECT a.id as app_id, j.id as job_id, j.title, c.id as contractor_id,
           c.full_name as contractor_name, c.company_name,
           (SELECT COUNT(*) FROM messages WHERE job_id=j.id AND sender_type='contractor' AND is_read=0) as unread
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN contractors c ON j.contractor_id = c.id
    WHERE a.worker_id = $wid AND a.status = 'accepted'
    ORDER BY j.created_at DESC
");
$acceptedArr = [];
if ($acceptedJobs) while ($r = $acceptedJobs->fetch_assoc()) $acceptedArr[] = $r;

// Active chat
$active_job_id = isset($_GET['job_id']) ? (int)$_GET['job_id'] : ($acceptedArr[0]['job_id'] ?? 0);
$activeJob = null;
$chatMessages = [];

if ($active_job_id) {
    foreach ($acceptedArr as $aj) {
        if ($aj['job_id'] == $active_job_id) { $activeJob = $aj; break; }
    }
    if ($activeJob) {
        // Mark contractor messages as read
        $conn->query("UPDATE messages SET is_read=1 WHERE job_id=$active_job_id AND sender_type='contractor' AND receiver_id=$wid");
        $msgs = $conn->query("SELECT * FROM messages WHERE job_id=$active_job_id ORDER BY sent_at ASC LIMIT 100");
        if ($msgs) while ($m = $msgs->fetch_assoc()) $chatMessages[] = $m;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Messages – KamgarSetu</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Hind:wght@300;400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css"/>
<style>
.chat-wrap { display:flex; gap:0; background:var(--card); border-radius:16px; overflow:hidden; border:1px solid rgba(255,255,255,.06); height:520px; }
.chat-list { width:260px; border-right:1px solid rgba(255,255,255,.07); overflow-y:auto; flex-shrink:0; }
.chat-list-title { padding:16px; font-family:'Baloo 2',sans-serif; font-weight:800; font-size:.95rem; border-bottom:1px solid rgba(255,255,255,.07); }
.chat-item { padding:14px 16px; cursor:pointer; border-bottom:1px solid rgba(255,255,255,.04); transition:background .2s; text-decoration:none; display:block; }
.chat-item:hover,.chat-item.active { background:rgba(255,107,0,.08); }
.chat-item .ci-name { font-weight:700; font-size:.9rem; color:var(--light); }
.chat-item .ci-job  { font-size:.75rem; color:var(--muted); margin-top:3px; }
.chat-item .ci-unread { background:var(--saffron); color:#fff; border-radius:50%; width:18px; height:18px; font-size:.7rem; display:flex; align-items:center; justify-content:center; font-weight:800; }
.chat-main { flex:1; display:flex; flex-direction:column; }
.chat-header { padding:14px 18px; border-bottom:1px solid rgba(255,255,255,.07); display:flex; align-items:center; gap:12px; }
.chat-avatar { width:38px; height:38px; border-radius:50%; background:var(--green); display:flex; align-items:center; justify-content:center; font-weight:800; color:#fff; font-size:.95rem; flex-shrink:0; }
.chat-body { flex:1; overflow-y:auto; padding:16px; display:flex; flex-direction:column; gap:10px; }
.msg-bubble { max-width:70%; padding:10px 14px; border-radius:14px; font-size:.88rem; line-height:1.5; }
.msg-sent { background:var(--saffron); color:#fff; align-self:flex-end; border-bottom-right-radius:4px; }
.msg-recv { background:rgba(255,255,255,.07); color:var(--light); align-self:flex-start; border-bottom-left-radius:4px; }
.msg-time { font-size:.68rem; opacity:.6; margin-top:4px; }
.chat-footer { padding:12px 16px; border-top:1px solid rgba(255,255,255,.07); display:flex; gap:10px; }
.chat-footer input { flex:1; padding:10px 14px; background:rgba(255,255,255,.06); border:1.5px solid rgba(255,255,255,.1); border-radius:10px; color:var(--light); font-family:'Hind',sans-serif; font-size:.92rem; outline:none; }
.chat-footer input:focus { border-color:var(--saffron); }
</style>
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
      <a href="dashboard.php">🏠 Dashboard</a>
      <a href="browse_jobs.php">🔍 <?= t('browse_jobs') ?></a>
      <a href="my_applications.php">📋 <?= t('my_applications') ?></a>
      <a href="notifications.php">🔔 Notifications</a>
      <a href="chat.php" class="active">💬 Messages</a>
      <a href="profile.php">👤 <?= t('profile') ?></a>
    </nav>
  </div>
  <div class="dash-main">
    <div class="page-title">💬 Messages</div>
    <div class="page-sub">Chat with contractors for your accepted jobs</div>

    <?php if (empty($acceptedArr)): ?>
      <div style="text-align:center;padding:60px;background:var(--card);border-radius:16px;color:var(--muted);">
        <div style="font-size:3rem;margin-bottom:12px;">💬</div>
        <div style="font-size:1.05rem;">No chats available yet</div>
        <div style="font-size:.88rem;margin-top:6px;">Chat opens only after a contractor <strong>accepts</strong> your application</div>
        <a href="my_applications.php" class="btn-card btn-worker" style="width:auto;padding:10px 24px;display:inline-block;margin-top:16px;">View Applications →</a>
      </div>
    <?php else: ?>
    <div class="chat-wrap">
      <!-- Chat List -->
      <div class="chat-list">
        <div class="chat-list-title">💬 Conversations</div>
        <?php foreach ($acceptedArr as $aj): ?>
        <a href="chat.php?job_id=<?= $aj['job_id'] ?>"
           class="chat-item <?= $active_job_id==$aj['job_id']?'active':'' ?>">
          <div style="display:flex;justify-content:space-between;align-items:center;">
            <div class="ci-name"><?= htmlspecialchars($aj['contractor_name']) ?></div>
            <?php if ($aj['unread'] > 0): ?>
              <div class="ci-unread"><?= $aj['unread'] ?></div>
            <?php endif; ?>
          </div>
          <div class="ci-job">📋 <?= htmlspecialchars(substr($aj['title'],0,30)) ?>...</div>
          <div style="font-size:.72rem;color:var(--green);margin-top:3px;">✅ Accepted</div>
        </a>
        <?php endforeach; ?>
      </div>

      <!-- Chat Main -->
      <?php if ($activeJob): ?>
      <div class="chat-main">
        <div class="chat-header">
          <div class="chat-avatar"><?= strtoupper(substr($activeJob['contractor_name'],0,1)) ?></div>
          <div>
            <div style="font-family:'Baloo 2',sans-serif;font-weight:800;"><?= htmlspecialchars($activeJob['contractor_name']) ?></div>
            <div style="font-size:.78rem;color:var(--muted);">📋 <?= htmlspecialchars($activeJob['title']) ?></div>
          </div>
        </div>

        <div class="chat-body" id="chatBody">
          <?php if (empty($chatMessages)): ?>
            <div style="text-align:center;color:var(--muted);margin:auto;font-size:.9rem;">
              Say hello! 👋 Start the conversation.
            </div>
          <?php endif; ?>
          <?php foreach ($chatMessages as $m):
            $isMine = ($m['sender_type'] === 'worker' && $m['sender_id'] == $wid);
          ?>
            <div style="display:flex;flex-direction:column;align-items:<?= $isMine?'flex-end':'flex-start' ?>;">
              <div class="msg-bubble <?= $isMine?'msg-sent':'msg-recv' ?>">
                <?= htmlspecialchars($m['message']) ?>
                <div class="msg-time"><?= date('h:i A', strtotime($m['sent_at'])) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="chat-footer">
          <form method="POST" style="display:flex;gap:10px;flex:1;">
            <input type="hidden" name="send_msg" value="1"/>
            <input type="hidden" name="job_id" value="<?= $activeJob['job_id'] ?>"/>
            <input type="hidden" name="receiver_id" value="<?= $activeJob['contractor_id'] ?>"/>
            <input type="text" name="message" placeholder="Type your message..." autocomplete="off" required/>
            <button type="submit" class="btn-card btn-worker" style="width:auto;padding:10px 20px;">Send ➤</button>
          </form>
        </div>
      </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</div>
<script>
  // Auto scroll to bottom of chat
  var cb = document.getElementById('chatBody');
  if (cb) cb.scrollTop = cb.scrollHeight;
</script>
</body></html>
