<?php
// student/register_units.php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_student();

$base        = '/greenfield-registration-system';
$page_title  = 'Register Units — Greenfield Institute';
$page_role   = 'student';
$active_page = 'register';

$student_id = $_SESSION['user_id'];
$year       = $_SESSION['year'];
$semester   = $_SESSION['semester'];

$reg      = get_reg_settings($conn);
$is_open  = (bool)$reg['is_open'];
$max_units= $reg['max_units'];

// Handle AJAX/POST unit submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unit_ids'])) {
    if (!$is_open) {
        echo json_encode(['success' => false, 'message' => 'Registration is currently closed.']);
        exit();
    }

    $unit_ids = $_POST['unit_ids']; // array of int
    $errors   = [];
    $inserted = 0;

    // Current registered count
    $cnt_res = $conn->prepare("SELECT COUNT(*) as c FROM registrations WHERE student_id = ?");
    $cnt_res->bind_param("i", $student_id);
    $cnt_res->execute();
    $current_count = $cnt_res->get_result()->fetch_assoc()['c'];

    if (($current_count + count($unit_ids)) > $max_units) {
        echo json_encode(['success' => false, 'message' => "You can only register up to $max_units units in total."]);
        exit();
    }

    $ins = $conn->prepare("INSERT IGNORE INTO registrations (student_id, unit_id) VALUES (?, ?)");
    foreach ($unit_ids as $uid) {
        $uid = intval($uid);
        $ins->bind_param("ii", $student_id, $uid);
        $ins->execute();
        $inserted += $ins->affected_rows;
    }

    echo json_encode(['success' => true, 'inserted' => $inserted, 'message' => "$inserted unit(s) registered successfully!"]);
    exit();
}

// Fetch all units for this student's year + semester
$units_res = $conn->prepare("SELECT * FROM units WHERE year = ? AND semester = ? ORDER BY unit_code ASC");
$units_res->bind_param("ii", $year, $semester);
$units_res->execute();
$all_units = $units_res->get_result()->fetch_all(MYSQLI_ASSOC);

// Which units has this student already registered?
$reg_res = $conn->prepare("SELECT unit_id FROM registrations WHERE student_id = ?");
$reg_res->bind_param("i", $student_id);
$reg_res->execute();
$reg_rows = $reg_res->get_result()->fetch_all(MYSQLI_ASSOC);
$registered_ids = array_column($reg_rows, 'unit_id');

$registered_count = count($registered_ids);
$slots_left       = max(0, $max_units - $registered_count);
$progress_pct     = ($max_units > 0) ? round(($registered_count / $max_units) * 100, 1) : 0;

include '../includes/header.php';
?>

<div class="page-hdr">
  <div class="container">
    <h1>Register Units</h1>
    <p>Year <?= $year ?> &middot; Semester <?= $semester ?> &middot; Select up to <?= $max_units ?> units &middot; 45 contact hours each</p>
  </div>
</div>

<div class="main-content">
<div class="container" style="padding:1.25rem">

<?php if (!$is_open): ?>
  <!-- Registration closed state -->
  <div class="alert alert-error mb16" style="font-size:.9rem">
    <i class="bi bi-lock"></i>
    <div>
      <strong>Registration is currently closed.</strong><br>
      <span style="font-size:.82rem">
        <?php if ($reg['open_date']): ?>
          Registration is expected to open on <?= date('d F Y', strtotime($reg['open_date'])) ?>. Check back then.
        <?php else: ?>
          Your administrator hasn't set an opening date yet. Check back later.
        <?php endif; ?>
      </span>
    </div>
  </div>
<?php else: ?>
  <!-- Registration open banner + countdown -->
  <div class="alert alert-success mb12" style="justify-content:space-between;flex-wrap:wrap;gap:.5rem">
    <span>
      <i class="bi bi-unlock"></i>
      Registration is open until <strong><?= $reg['close_date'] ? date('d M Y \a\t g:i A', strtotime($reg['close_date'])) : 'further notice' ?></strong>
    </span>
    <?php if ($reg['close_date']): ?>
    <div class="countdown" id="mini-countdown">
      <div class="cd-block" style="min-width:44px;padding:.35rem .5rem"><div class="cd-num" style="font-size:1.1rem" id="mc-d">--</div><div class="cd-lbl">D</div></div>
      <div class="cd-sep" style="font-size:.9rem">:</div>
      <div class="cd-block" style="min-width:44px;padding:.35rem .5rem"><div class="cd-num" style="font-size:1.1rem" id="mc-h">--</div><div class="cd-lbl">H</div></div>
      <div class="cd-sep" style="font-size:.9rem">:</div>
      <div class="cd-block" style="min-width:44px;padding:.35rem .5rem"><div class="cd-num" style="font-size:1.1rem" id="mc-m">--</div><div class="cd-lbl">M</div></div>
    </div>
    <script>
      const dl2 = new Date("<?= $reg['close_date'] ?>").getTime();
      function mc(){
        const diff=dl2-Date.now();
        if(diff<=0)return;
        document.getElementById('mc-d').textContent=String(Math.floor(diff/86400000)).padStart(2,'0');
        document.getElementById('mc-h').textContent=String(Math.floor((diff%86400000)/3600000)).padStart(2,'0');
        document.getElementById('mc-m').textContent=String(Math.floor((diff%3600000)/60000)).padStart(2,'0');
      }mc();setInterval(mc,60000);
    </script>
    <?php endif; ?>
  </div>
<?php endif; ?>

  <!-- Selection counter bar -->
  <div class="card-sm flex-between mb12" id="counter-bar">
    <div>
      <span style="font-weight:700;font-size:.95rem" id="sel-counter"><?= $registered_count ?> / <?= $max_units ?> units registered</span>
      <span style="font-size:.75rem;color:var(--gray);margin-left:.75rem"><?= $contact_hours = $registered_count * 45 ?> contact hours &middot; <?= $slots_left ?> slots remaining</span>
    </div>
    <div class="flex gap8">
      <div class="progress-track" style="width:120px"><div class="progress-fill" id="sel-bar" style="width:<?= $progress_pct ?>%"></div></div>
      <?php if ($is_open): ?>
        <button class="btn btn-primary btn-sm" id="submit-btn" onclick="submitSelection()" disabled>
          <i class="bi bi-check-circle"></i> Submit Selection
        </button>
      <?php endif; ?>
    </div>
  </div>

  <!-- Flash message area -->
  <div id="flash-msg" style="display:none" class="alert mb12"></div>
  <div class="alert alert-warning mb12" id="max-warning" style="display:none">
    <i class="bi bi-exclamation-triangle"></i> You've reached the maximum of <?= $max_units ?> units. Deselect one before adding another.
  </div>

  <!-- Unit cards -->
  <?php if (empty($all_units)): ?>
    <div class="card">
      <div class="empty-state">
        <span class="ei"><i class="bi bi-journal-x"></i></span>
        <p>No units are available for your year and semester right now.</p>
        <p style="font-size:.78rem;color:var(--gray)">Your admin may not have added units yet. Check back later.</p>
      </div>
    </div>
  <?php else: ?>
    <div class="grid-auto" id="unit-cards-grid">
      <?php foreach ($all_units as $unit):
        $uid        = $unit['id'];
        $is_reg     = in_array($uid, $registered_ids);
        $card_class = $is_reg ? 'unit-card registered' : 'unit-card';
      ?>
        <div class="<?= $card_class ?>"
             <?= !$is_reg ? "onclick=\"toggleUnit(this, $uid)\" data-uid=\"$uid\"" : '' ?>>
          <div class="unit-check"><?= $is_reg ? '✓' : '' ?></div>
          <div class="uc-code"><?= htmlspecialchars($unit['unit_code']) ?></div>
          <div class="uc-name"><?= htmlspecialchars($unit['unit_name']) ?></div>
          <div class="uc-meta"><i class="bi bi-person"></i> <?= htmlspecialchars($unit['lecturer'] ?: 'TBA') ?></div>
          <div class="flex gap6 mt8">
            <div class="uc-hours"><i class="bi bi-clock"></i> 45 hrs</div>
            <?php if ($is_reg): ?>
              <span class="badge badge-green" style="font-size:.65rem">Already Registered</span>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
const MAX         = <?= $max_units ?>;
const alreadyReg  = <?= $registered_count ?>; // from DB
let selectedIds   = [];

function toggleUnit(card, uid) {
  if (!<?= $is_open ? 'true' : 'false' ?>) return;
  const isSelected = card.classList.contains('selected');

  if (!isSelected && (selectedIds.length + alreadyReg) >= MAX) {
    document.getElementById('max-warning').style.display = 'flex';
    return;
  }
  document.getElementById('max-warning').style.display = 'none';

  card.classList.toggle('selected');
  const check = card.querySelector('.unit-check');

  if (card.classList.contains('selected')) {
    selectedIds.push(uid);
    check.textContent = '✓';
    check.style.background  = 'var(--g)';
    check.style.borderColor = 'var(--g)';
    check.style.color       = '#fff';
  } else {
    selectedIds = selectedIds.filter(id => id !== uid);
    check.textContent = '';
    check.style.background  = '#fff';
    check.style.borderColor = 'var(--grayl)';
    check.style.color       = 'transparent';
  }

  updateCounter();
}

function updateCounter() {
  const total = selectedIds.length + alreadyReg;
  const pct   = (total / MAX) * 100;
  document.getElementById('sel-counter').textContent = `${total} / ${MAX} units selected`;
  document.getElementById('sel-bar').style.width     = pct + '%';
  const btn = document.getElementById('submit-btn');
  if (btn) btn.disabled = selectedIds.length === 0;
}

function submitSelection() {
  if (selectedIds.length === 0) return;
  const btn = document.getElementById('submit-btn');
  btn.disabled = true;
  btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting…';

  const formData = new FormData();
  selectedIds.forEach(id => formData.append('unit_ids[]', id));

  fetch(window.location.href, { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
      const flash = document.getElementById('flash-msg');
      flash.style.display = 'flex';
      if (data.success) {
        flash.className = 'alert alert-success mb12';
        flash.innerHTML = `<i class="bi bi-check-circle"></i> ${data.message} Refreshing…`;
        setTimeout(() => location.reload(), 1800);
      } else {
        flash.className = 'alert alert-error mb12';
        flash.innerHTML = `<i class="bi bi-exclamation-circle"></i> ${data.message}`;
        btn.disabled    = false;
        btn.innerHTML   = '<i class="bi bi-check-circle"></i> Submit Selection';
      }
    })
    .catch(() => {
      const flash = document.getElementById('flash-msg');
      flash.style.display = 'flex';
      flash.className     = 'alert alert-error mb12';
      flash.innerHTML     = '<i class="bi bi-exclamation-circle"></i> Something went wrong. Please try again.';
      btn.disabled        = false;
      btn.innerHTML       = '<i class="bi bi-check-circle"></i> Submit Selection';
    });
}
</script>