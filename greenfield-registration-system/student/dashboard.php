<?php
// student/dashboard.php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_student();

$base        = '/greenfield-registration-system';
$page_title  = 'Dashboard — Greenfield Institute';
$page_role   = 'student';
$active_page = 'dashboard';

$student_id = $_SESSION['user_id'];
$year       = $_SESSION['year'];
$semester   = $_SESSION['semester'];
$first_name = explode(' ', $_SESSION['full_name'])[0];

// Registration settings
$reg = get_reg_settings($conn);
$is_open    = (bool)$reg['is_open'];
$close_date = $reg['close_date'];
$open_date  = $reg['open_date'];
$max_units  = $reg['max_units'];

// How many units has this student registered?
$res = $conn->prepare("SELECT COUNT(*) as c FROM registrations WHERE student_id = ?");
$res->bind_param("i", $student_id);
$res->execute();
$registered_count = $res->get_result()->fetch_assoc()['c'];

$slots_left    = max(0, $max_units - $registered_count);
$contact_hours = $registered_count * 45;
$progress_pct  = ($max_units > 0) ? round(($registered_count / $max_units) * 100, 1) : 0;

// Greeting by time of day
$hour = (int)date('G');
if ($hour < 12)      $greeting = 'Good morning';
elseif ($hour < 17)  $greeting = 'Good afternoon';
else                 $greeting = 'Good evening';

include '../includes/header.php';
?>

<!-- Page header -->
<div class="page-hdr">
  <div class="container">
    <div class="flex-between flex-wrap gap12">
      <div>
        <h1><?= $greeting ?>, <?= htmlspecialchars($first_name) ?> 👋</h1>
        <p>
          <?= htmlspecialchars($_SESSION['full_name']) ?> &middot;
          Year <?= $year ?> &middot; Semester <?= $semester ?> &middot;
          Academic Year <?= htmlspecialchars($reg['academic_year']) ?>
        </p>
      </div>
      <?php if ($is_open): ?>
        <span class="badge badge-open" style="font-size:.82rem;padding:6px 16px">🟢 Registration Open</span>
      <?php else: ?>
        <span class="badge badge-closed" style="font-size:.82rem;padding:6px 16px">🔴 Registration Closed</span>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="main-content">
<div class="container" style="padding:1.5rem 1.25rem">

  <!-- Stat row -->
  <div class="grid4 mb16">
    <div class="stat-card">
      <div class="stat-label">Units Registered</div>
      <div class="stat-value"><?= $registered_count ?></div>
      <div class="stat-sub">of <?= $max_units ?> allowed</div>
    </div>
    <div class="stat-card gold">
      <div class="stat-label">Slots Left</div>
      <div class="stat-value"><?= $slots_left ?></div>
      <div class="stat-sub">still available</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Contact Hours</div>
      <div class="stat-value"><?= $contact_hours ?></div>
      <div class="stat-sub">hrs this semester</div>
    </div>
    <div class="stat-card gray">
      <div class="stat-label">Status</div>
      <div class="stat-value" style="font-size:1.1rem"><?= $is_open ? 'Open' : 'Closed' ?></div>
      <div class="stat-sub"><?= $is_open ? 'Register now' : 'Not accepting' ?></div>
    </div>
  </div>

  <div class="grid2 mb16">

    <!-- Progress card -->
    <div class="card">
      <div class="flex-between mb8">
        <div style="font-weight:700;font-size:.95rem">Registration Progress</div>
        <span class="badge badge-green"><?= $registered_count ?> / <?= $max_units ?> units</span>
      </div>
      <div class="progress-wrap">
        <div class="progress-labels"><span>0 units</span><span><?= $max_units ?> units max</span></div>
        <div class="progress-track"><div class="progress-fill" style="width:<?= $progress_pct ?>%"></div></div>
      </div>
      <div style="font-size:.78rem;color:var(--gray);margin-top:.6rem">
        <?php if ($registered_count === 0): ?>
          You haven't registered any units yet. Head over to Register Units to get started.
        <?php elseif ($slots_left === 0): ?>
          You've registered all <?= $max_units ?> units for this semester. 
        <?php else: ?>
          You've registered <?= $registered_count ?> of <?= $max_units ?> units. You can still add <?= $slots_left ?> more.
        <?php endif; ?>
      </div>
      <?php if ($is_open && $slots_left > 0): ?>
        <a href="<?= $base ?>/student/register_units.php" class="btn btn-primary btn-sm mt12">
          <i class="bi bi-journal-plus"></i> Register More Units
        </a>
      <?php endif; ?>
    </div>

    <!-- Countdown / status card -->
    <div class="card" style="text-align:center">
      <?php if ($is_open && $close_date): ?>
        <div style="font-weight:700;font-size:.95rem;margin-bottom:.85rem">Registration closes in</div>
        <div class="countdown" style="justify-content:center">
          <div class="cd-block"><div class="cd-num" id="cd-days">--</div><div class="cd-lbl">Days</div></div>
          <div class="cd-sep">:</div>
          <div class="cd-block"><div class="cd-num" id="cd-hours">--</div><div class="cd-lbl">Hours</div></div>
          <div class="cd-sep">:</div>
          <div class="cd-block"><div class="cd-num" id="cd-mins">--</div><div class="cd-lbl">Mins</div></div>
          <div class="cd-sep">:</div>
          <div class="cd-block"><div class="cd-num" id="cd-secs">--</div><div class="cd-lbl">Secs</div></div>
        </div>
        <div style="font-size:.75rem;color:var(--gray);margin-top:.75rem">
          Deadline: <?= date('d M Y \a\t g:i A', strtotime($close_date)) ?>
        </div>
        <script>
          const deadline = new Date("<?= $close_date ?>").getTime();
          function updateCountdown() {
            const now  = Date.now();
            const diff = deadline - now;
            if (diff <= 0) { document.getElementById('cd-days').textContent='00'; return; }
            const d = Math.floor(diff/86400000);
            const h = Math.floor((diff%86400000)/3600000);
            const m = Math.floor((diff%3600000)/60000);
            const s = Math.floor((diff%60000)/1000);
            const pad = n => String(n).padStart(2,'0');
            document.getElementById('cd-days').textContent  = pad(d);
            document.getElementById('cd-hours').textContent = pad(h);
            document.getElementById('cd-mins').textContent  = pad(m);
            document.getElementById('cd-secs').textContent  = pad(s);
          }
          updateCountdown();
          setInterval(updateCountdown, 1000);
        </script>

      <?php elseif (!$is_open && $open_date): ?>
        <div style="font-size:2rem;margin-bottom:.75rem">🔒</div>
        <div style="font-weight:700;font-size:.95rem;margin-bottom:.4rem">Registration is currently closed</div>
        <div style="font-size:.82rem;color:var(--gray)">Registration is expected to open on</div>
        <div style="font-size:1.05rem;font-weight:700;color:var(--g);margin-top:.4rem">
          <?= date('d F Y', strtotime($open_date)) ?>
        </div>
        <div style="font-size:.75rem;color:var(--gray);margin-top:.3rem">Check back then to register your units.</div>

      <?php else: ?>
        <div style="font-size:2rem;margin-bottom:.75rem">📋</div>
        <div style="font-weight:700;font-size:.95rem;margin-bottom:.4rem">Registration status</div>
        <div style="font-size:.82rem;color:var(--gray)">
          <?= $is_open ? 'Registration is currently open.' : 'Registration is currently closed. Check back later for updates.' ?>
        </div>
      <?php endif; ?>
    </div>

  </div>

  <!-- Quick actions -->
  <div class="section-label">Quick Actions</div>
  <div class="grid3">
    <a href="<?= $base ?>/student/register_units.php" class="qa-card">
      <div class="qa-icon"><i class="bi bi-journal-plus"></i></div>
      <div class="qa-label">Register Units</div>
      <div class="qa-sub">Browse and select this semester's units</div>
    </a>
    <a href="<?= $base ?>/student/registered_units.php" class="qa-card">
      <div class="qa-icon"><i class="bi bi-journal-check"></i></div>
      <div class="qa-label">My Registered Units</div>
      <div class="qa-sub">View everything you've registered so far</div>
    </a>
    <a href="<?= $base ?>/student/profile.php" class="qa-card">
      <div class="qa-icon"><i class="bi bi-person"></i></div>
      <div class="qa-label">My Profile</div>
      <div class="qa-sub">View your account and academic details</div>
    </a>
  </div>

</div>
</div>

<?php include '../includes/footer.php'; ?>