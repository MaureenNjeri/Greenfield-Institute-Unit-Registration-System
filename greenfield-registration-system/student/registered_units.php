<?php
// student/registered_units.php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_student();

$base        = '/greenfield-registration-system';
$page_title  = 'My Registered Units — Greenfield Institute';
$page_role   = 'student';
$active_page = 'my_units';

$student_id     = $_SESSION['user_id'];
$year           = $_SESSION['year'];
$semester       = $_SESSION['semester'];
$student_number = $_SESSION['student_number'];
$reg            = get_reg_settings($conn);

// Fetch registered units with unit details
$stmt = $conn->prepare("
    SELECT u.unit_code, u.unit_name, u.lecturer, u.credit_hours, r.registered_at
    FROM registrations r
    JOIN units u ON r.unit_id = u.id
    WHERE r.student_id = ?
    ORDER BY u.unit_code ASC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$my_units = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$unit_count    = count($my_units);
$contact_hours = $unit_count * 45;
$max_units     = $reg['max_units'];
$slots_left    = max(0, $max_units - $unit_count);

include '../includes/header.php';
?>

<div class="page-hdr">
  <div class="container">
    <div class="flex-between flex-wrap gap12">
      <div>
        <h1>My Registered Units</h1>
        <p>Year <?= $year ?> &middot; Semester <?= $semester ?> &middot; Academic Year <?= htmlspecialchars($reg['academic_year']) ?></p>
      </div>
      <?php if ($unit_count > 0): ?>
        <button class="btn btn-gold no-print" onclick="window.print()">
          <i class="bi bi-printer"></i> Print Receipt
        </button>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="main-content">
<div class="container" style="padding:1.25rem">

  <!-- Stats -->
  <div class="grid3 mb16">
    <div class="stat-card">
      <div class="stat-label">Units Registered</div>
      <div class="stat-value"><?= $unit_count ?></div>
      <div class="stat-sub">of <?= $max_units ?> allowed</div>
    </div>
    <div class="stat-card gold">
      <div class="stat-label">Total Contact Hours</div>
      <div class="stat-value"><?= $contact_hours ?></div>
      <div class="stat-sub">45 hrs × <?= $unit_count ?> units</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Slots Remaining</div>
      <div class="stat-value"><?= $slots_left ?></div>
      <div class="stat-sub"><?= $slots_left > 0 ? 'can still add more' : 'fully registered' ?></div>
    </div>
  </div>

  <?php if (empty($my_units)): ?>
    <div class="card">
      <div class="empty-state">
        <span class="ei"><i class="bi bi-journal-x"></i></span>
        <p>You haven't registered for any units yet.</p>
        <a class="btn btn-primary btn-sm" href="<?= $base ?>/student/register_units.php">
          <i class="bi bi-journal-plus"></i> Browse Available Units
        </a>
      </div>
    </div>

  <?php else: ?>

    <!-- Unit list -->
    <div style="display:flex;flex-direction:column;gap:.65rem;margin-bottom:1rem">
      <?php foreach ($my_units as $i => $u):
        $accent = $i % 3 === 2 ? 'var(--gold)' : 'var(--g)';
        $badge  = $i % 3 === 2 ? 'badge-gold'  : 'badge-green';
      ?>
        <div class="card-sm flex" style="gap:.75rem">
          <div style="width:5px;border-radius:4px;background:<?= $accent ?>;align-self:stretch;flex-shrink:0"></div>
          <div style="flex:1">
            <div class="flex-between flex-wrap gap8">
              <div class="flex gap8">
                <span class="badge <?= $badge ?>"><?= htmlspecialchars($u['unit_code']) ?></span>
                <span style="font-weight:700;font-size:.92rem"><?= htmlspecialchars($u['unit_name']) ?></span>
              </div>
              <div class="flex gap6">
                <span class="badge badge-gray"><?= $u['credit_hours'] ?> Credit Hrs</span>
                <span class="badge badge-gold">45 Contact Hrs</span>
              </div>
            </div>
            <div style="font-size:.75rem;color:var(--gray);margin-top:.3rem">
              <i class="bi bi-person"></i> <?= htmlspecialchars($u['lecturer'] ?: 'TBA') ?>
              &nbsp;&middot;&nbsp;
              <i class="bi bi-calendar3"></i> Registered <?= $u['registered_at'] ? date('d M Y', strtotime($u['registered_at'])) : 'N/A' ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Total row -->
    <div class="card-sm flex-between mb24" style="background:var(--gs);border-color:#6EE7B7">
      <span style="font-weight:700;color:var(--gd)">Total Contact Hours This Semester</span>
      <span style="font-weight:700;font-size:1.1rem;color:var(--g)"><?= $contact_hours ?> hrs</span>
    </div>

    <!-- Receipt (also used for print) -->
    <div class="section-label">Registration Receipt</div>
    <div class="receipt">
      <div class="receipt-hdr">
        <h2><i class="bi bi-mortarboard-fill"></i> Greenfield Institute</h2>
        <p>Official Unit Registration Receipt &mdash; Academic Year <?= htmlspecialchars($reg['academic_year']) ?></p>
      </div>
      <div class="receipt-body">
        <div class="receipt-row"><span>Student Name</span><span style="font-weight:600"><?= htmlspecialchars($_SESSION['full_name']) ?></span></div>
        <div class="receipt-row"><span>Student Number</span><span style="font-weight:600"><?= htmlspecialchars($student_number) ?></span></div>
        <div class="receipt-row"><span>Email</span><span style="font-weight:600"><?= htmlspecialchars($_SESSION['email']) ?></span></div>
        <div class="receipt-row"><span>Year / Semester</span><span style="font-weight:600">Year <?= $year ?> &middot; Semester <?= $semester ?></span></div>
        <div class="receipt-row"><span>Academic Year</span><span style="font-weight:600"><?= htmlspecialchars($reg['academic_year']) ?></span></div>
        <hr class="divider"/>
        <div class="section-label">Registered Units</div>
        <?php foreach ($my_units as $u): ?>
          <div class="receipt-unit">
            <div class="flex-between">
              <span class="fw600"><?= htmlspecialchars($u['unit_code']) ?> &mdash; <?= htmlspecialchars($u['unit_name']) ?></span>
              <span class="badge badge-gold">45 hrs</span>
            </div>
            <div style="font-size:.75rem;color:var(--gray)"><?= htmlspecialchars($u['lecturer'] ?: 'TBA') ?></div>
          </div>
        <?php endforeach; ?>
        <hr class="divider"/>
        <div class="receipt-row"><span>Total Units</span><span><?= $unit_count ?></span></div>
        <div class="receipt-row" style="font-weight:700;color:var(--g);font-size:.9rem"><span>Total Contact Hours</span><span><?= $contact_hours ?> hrs</span></div>
        <div style="text-align:center;margin-top:.75rem;font-size:.72rem;color:var(--gray)">
          Generated: <?= date('d M Y \a\t g:i A') ?> &nbsp;&middot;&nbsp; This receipt is computer-generated.
        </div>
      </div>
    </div>

  <?php endif; ?>

</div>
</div>

<?php include '../includes/footer.php'; ?>