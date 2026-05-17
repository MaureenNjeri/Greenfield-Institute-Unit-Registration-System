<?php
// admin/dashboard.php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_admin();

$base        = '/greenfield-registration-system';
$page_title  = 'Admin Dashboard — Greenfield Institute';
$page_role   = 'admin';
$active_page = 'dashboard';

$reg = get_reg_settings($conn);

// ── Handle POST actions ───────────────────────────────────
$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'toggle_status') {
        $new_status = ($_POST['new_status'] === '1') ? 1 : 0;
        $stmt = $conn->prepare("UPDATE registration_settings SET is_open = ?, updated_at = NOW() WHERE id = 1");
        $stmt->bind_param("i", $new_status);
        $stmt->execute();
        $success = $new_status ? 'Registration is now open. Students can register units.' : 'Registration is now closed.';
        $reg = get_reg_settings($conn); // refresh
    }

    if ($action === 'save_dates') {
        $open_date    = $_POST['open_date']    ?? '';
        $close_date   = $_POST['close_date']   ?? '';
        $acad_year    = trim($_POST['academic_year'] ?? '');
        $max_units    = intval($_POST['max_units'] ?? 8);

        if (!$open_date || !$close_date) {
            $error = 'Please fill in both opening and closing dates.';
        } elseif (strtotime($close_date) <= strtotime($open_date)) {
            $error = 'The closing date must be after the opening date.';
        } else {
            $stmt = $conn->prepare("UPDATE registration_settings SET open_date = ?, close_date = ?, academic_year = ?, max_units = ?, updated_at = NOW() WHERE id = 1");
            $stmt->bind_param("sssi", $open_date, $close_date, $acad_year, $max_units);
            $stmt->execute();
            $success = 'Registration settings saved successfully.';
            $reg = get_reg_settings($conn);

            // Write to XML for XML integration requirement
            $xml_path = '../assets/xml/settings.xml';
            $xml = new SimpleXMLElement('<registration_settings/>');
            $xml->addChild('is_open',       $reg['is_open']);
            $xml->addChild('open_date',     $reg['open_date']);
            $xml->addChild('close_date',    $reg['close_date']);
            $xml->addChild('academic_year', $reg['academic_year']);
            $xml->addChild('max_units',     $reg['max_units']);
            $xml->addChild('updated_at',    date('Y-m-d H:i:s'));
            $xml->asXML($xml_path);
        }
    }
}

// ── Stats ─────────────────────────────────────────────────
$total_students     = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$total_units        = $conn->query("SELECT COUNT(*) as c FROM units")->fetch_assoc()['c'];
$total_registrations= $conn->query("SELECT COUNT(*) as c FROM registrations")->fetch_assoc()['c'];

// Students who have registered at least 1 unit
$stud_reg = $conn->query("SELECT COUNT(DISTINCT student_id) as c FROM registrations")->fetch_assoc()['c'];
$not_yet  = $total_students - $stud_reg;

// Recent registrations
$recent = $conn->query("
    SELECT s.full_name, u.unit_code, r.registered_at
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN units u    ON r.unit_id    = u.id
    ORDER BY r.registered_at DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

$is_open = (bool)$reg['is_open'];
include '../includes/header.php';
?>

<div class="page-hdr">
  <div class="container">
    <div class="flex-between flex-wrap gap12">
      <div>
        <h1>Admin Dashboard</h1>
        <p>Academic Year <?= htmlspecialchars($reg['academic_year']) ?> &mdash; Full system overview</p>
      </div>
      <div class="avatar av-md av-admin"><?= htmlspecialchars(get_initials($_SESSION['full_name'])) ?></div>
    </div>
  </div>
</div>

<div class="main-content">
<div class="container" style="padding:1.25rem">

  <?php if ($success): ?>
    <div class="alert alert-success mb16"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error mb16"><i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <!-- Stats -->
  <div class="grid4 mb16">
    <div class="stat-card">
      <div class="stat-label">Total Students</div>
      <div class="stat-value"><?= $total_students ?></div>
      <div class="stat-sub">registered accounts</div>
    </div>
    <div class="stat-card gold">
      <div class="stat-label">Total Units</div>
      <div class="stat-value"><?= $total_units ?></div>
      <div class="stat-sub">across all years</div>
    </div>
    <div class="stat-card blue">
      <div class="stat-label">Total Registrations</div>
      <div class="stat-value"><?= $total_registrations ?></div>
      <div class="stat-sub">unit selections made</div>
    </div>
    <div class="stat-card red">
      <div class="stat-label">Yet to Register</div>
      <div class="stat-value"><?= max(0, $not_yet) ?></div>
      <div class="stat-sub">students pending</div>
    </div>
  </div>

  <!-- Registration control panel -->
  <div class="<?= $is_open ? 'reg-panel' : 'reg-panel closed-panel' ?> mb16">
    <div class="flex-between flex-wrap gap12">
      <div>
        <div style="font-weight:700;font-size:1rem;margin-bottom:.25rem">
          Registration Control Panel
        </div>
        <div style="font-size:.8rem;color:var(--gray)">
          <?php if ($reg['open_date'] && $reg['close_date']): ?>
            Opens: <?= date('d M Y, g:i A', strtotime($reg['open_date'])) ?>
            &nbsp;&middot;&nbsp;
            Closes: <?= date('d M Y, g:i A', strtotime($reg['close_date'])) ?>
          <?php else: ?>
            Dates not set yet. Use the form below to configure.
          <?php endif; ?>
        </div>
      </div>
      <div class="flex gap12 flex-wrap">
        <?php if ($is_open): ?>
          <span class="badge badge-open" style="font-size:.82rem;padding:6px 16px">🟢 Currently Open</span>
          <form method="POST" style="margin:0">
            <input type="hidden" name="action" value="toggle_status"/>
            <input type="hidden" name="new_status" value="0"/>
            <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Close registration? Students will no longer be able to register units.')">
              <i class="bi bi-lock"></i> Close Registration
            </button>
          </form>
        <?php else: ?>
          <span class="badge badge-closed" style="font-size:.82rem;padding:6px 16px">🔴 Currently Closed</span>
          <form method="POST" style="margin:0">
            <input type="hidden" name="action" value="toggle_status"/>
            <input type="hidden" name="new_status" value="1"/>
            <button class="btn btn-primary btn-sm" type="submit">
              <i class="bi bi-unlock"></i> Open Registration
            </button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="grid2 mb16">

    <!-- Date settings -->
    <div class="card">
      <div style="font-weight:700;margin-bottom:1rem">Set Registration Window</div>
      <form method="POST">
        <input type="hidden" name="action" value="save_dates"/>
        <div class="form-group">
          <label class="form-label">Opening Date &amp; Time</label>
          <input class="form-input" type="datetime-local" name="open_date"
                 value="<?= $reg['open_date'] ? date('Y-m-d\TH:i', strtotime($reg['open_date'])) : '' ?>"/>
          <div class="form-hint">When students can start registering</div>
        </div>
        <div class="form-group">
          <label class="form-label">Closing Date &amp; Time</label>
          <input class="form-input" type="datetime-local" name="close_date"
                 value="<?= $reg['close_date'] ? date('Y-m-d\TH:i', strtotime($reg['close_date'])) : '' ?>"/>
          <div class="form-hint">Registration deadline shown on student countdown</div>
        </div>
        <div class="grid2" style="gap:.75rem">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label">Academic Year</label>
            <input class="form-input" type="text" name="academic_year" value="<?= htmlspecialchars($reg['academic_year']) ?>" placeholder="e.g. 2024/2025"/>
          </div>
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label">Max Units / Student</label>
            <input class="form-input" type="number" name="max_units" value="<?= $reg['max_units'] ?>" min="1" max="20"/>
          </div>
        </div>
        <div style="margin-bottom:.85rem"></div>
        <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-save"></i> Save Settings</button>
      </form>
    </div>

    <!-- Recent registrations -->
    <div class="card">
      <div class="flex-between mb12">
        <span style="font-weight:700">Recent Registrations</span>
        <a href="<?= $base ?>/admin/view_registrations.php" class="btn btn-outline btn-sm">View All →</a>
      </div>
      <?php if (empty($recent)): ?>
        <div style="font-size:.82rem;color:var(--gray);text-align:center;padding:1rem">No registrations yet.</div>
      <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:.5rem">
          <?php foreach ($recent as $r): ?>
            <div class="flex-between">
              <div class="flex gap8">
                <div class="avatar av-sm"><?= htmlspecialchars(get_initials($r['full_name'])) ?></div>
                <div>
                  <div style="font-size:.8rem;font-weight:600"><?= htmlspecialchars($r['full_name']) ?></div>
                  <div style="font-size:.7rem;color:var(--gray)"><?= htmlspecialchars($r['unit_code']) ?></div>
                </div>
              </div>
              <span style="font-size:.7rem;color:var(--gray)">
                <?= $r['registered_at'] ? date('d M', strtotime($r['registered_at'])) : 'N/A' ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

  </div>

  <!-- Quick actions -->
  <div class="section-label">Quick Actions</div>
  <div class="grid3">
    <a href="<?= $base ?>/admin/manage_units.php" class="qa-card">
      <div class="qa-icon"><i class="bi bi-journal-text"></i></div>
      <div class="qa-label">Manage Units</div>
      <div class="qa-sub">Add, edit, or remove units by year and semester</div>
    </a>
    <a href="<?= $base ?>/admin/view_registrations.php" class="qa-card">
      <div class="qa-icon"><i class="bi bi-people"></i></div>
      <div class="qa-label">View Registrations</div>
      <div class="qa-sub">See all student unit registrations</div>
    </a>
    <div class="qa-card" style="cursor:default;opacity:.6">
      <div class="qa-icon" style="background:var(--golds);color:var(--gold)"><i class="bi bi-bar-chart"></i></div>
      <div class="qa-label">Reports</div>
      <div class="qa-sub">Coming soon</div>
    </div>
  </div>

</div>
</div>

<?php include '../includes/footer.php'; ?>