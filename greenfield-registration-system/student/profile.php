<?php
// student/profile.php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_student();

$base        = '/greenfield-registration-system';
$page_title  = 'My Profile — Greenfield Institute';
$page_role   = 'student';
$active_page = 'profile';

$student_id = $_SESSION['user_id'];
$reg        = get_reg_settings($conn);

// Fetch full student record
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

// Registered units count
$cnt = $conn->prepare("SELECT COUNT(*) as c FROM registrations WHERE student_id = ?");
$cnt->bind_param("i", $student_id);
$cnt->execute();
$registered_count = $cnt->get_result()->fetch_assoc()['c'];

$max_units    = $reg['max_units'];
$progress_pct = ($max_units > 0) ? round(($registered_count / $max_units) * 100, 1) : 0;

$success = '';
$error   = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current  = $_POST['current_password'] ?? '';
    $new      = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$current || !$new || !$confirm) {
        $error = 'Please fill in all password fields.';
    } elseif (!password_verify($current, $student['password_hash'])) {
        $error = 'Your current password is incorrect.';
    } elseif (strlen($new) < 8) {
        $error = 'Your new password must be at least 8 characters.';
    } elseif ($new !== $confirm) {
        $error = 'New passwords don\'t match. Please try again.';
    } else {
        $new_hash = password_hash($new, PASSWORD_BCRYPT);
        $upd = $conn->prepare("UPDATE students SET password_hash = ? WHERE id = ?");
        $upd->bind_param("si", $new_hash, $student_id);
        if ($upd->execute()) {
            $success = 'Password updated successfully.';
            $student['password_hash'] = $new_hash; // update local reference
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

$initials = get_initials($student['full_name']);
include '../includes/header.php';
?>

<div class="page-hdr">
  <div class="container">
    <h1>My Profile</h1>
    <p>Your account and academic information</p>
  </div>
</div>

<div class="main-content">
<div class="container" style="padding:1.25rem">

  <div class="grid2">

    <!-- Profile info card -->
    <div class="card">
      <div class="flex gap12 mb16">
        <div class="avatar av-lg"><?= htmlspecialchars($initials) ?></div>
        <div>
          <div style="font-weight:700;font-size:1.1rem"><?= htmlspecialchars($student['full_name']) ?></div>
          <div style="font-size:.8rem;color:var(--gray)"><?= htmlspecialchars($student['email']) ?></div>
          <span class="badge badge-green mt8">Student</span>
        </div>
      </div>
      <hr class="divider"/>
      <div style="display:flex;flex-direction:column;gap:.6rem">
        <div class="flex-between">
          <span style="font-size:.78rem;color:var(--gray)">Student Number</span>
          <span style="font-weight:700;font-size:.88rem"><?= htmlspecialchars($student['student_number']) ?></span>
        </div>
        <div class="flex-between">
          <span style="font-size:.78rem;color:var(--gray)">Year of Study</span>
          <span style="font-weight:600;font-size:.85rem">Year <?= $student['year'] ?></span>
        </div>
        <div class="flex-between">
          <span style="font-size:.78rem;color:var(--gray)">Semester</span>
          <span style="font-weight:600;font-size:.85rem">Semester <?= $student['semester'] ?></span>
        </div>
        <div class="flex-between">
          <span style="font-size:.78rem;color:var(--gray)">Academic Year</span>
          <span style="font-weight:600;font-size:.85rem"><?= htmlspecialchars($reg['academic_year']) ?></span>
        </div>
        <div class="flex-between">
          <span style="font-size:.78rem;color:var(--gray)">Account Created</span>
          <span style="font-weight:600;font-size:.85rem"><?= date('F Y', strtotime($student['created_at'])) ?></span>
        </div>
      </div>
      <hr class="divider"/>
      <div class="section-label">Registration Progress</div>
      <div class="progress-wrap">
        <div class="progress-labels"><span><?= $registered_count ?> units registered</span><span><?= $max_units ?> max</span></div>
        <div class="progress-track"><div class="progress-fill" style="width:<?= $progress_pct ?>%"></div></div>
      </div>
      <div style="font-size:.75rem;color:var(--gray);margin-top:.4rem">
        <?= $registered_count * 45 ?> contact hours committed this semester
      </div>
    </div>

    <!-- Change password card -->
    <div class="card">
      <div style="font-weight:700;font-size:.95rem;margin-bottom:1rem">Change Password</div>

      <?php if ($error): ?>
        <div class="alert alert-error mb12"><i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success mb12"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label class="form-label">Current Password</label>
          <input class="form-input" type="password" name="current_password" placeholder="Enter current password" required/>
        </div>
        <div class="form-group">
          <label class="form-label">New Password</label>
          <input class="form-input" type="password" name="new_password" id="new-pwd" placeholder="Minimum 8 characters" required oninput="checkStrength(this.value)"/>
        </div>
        <!-- Password strength meter -->
        <div style="margin-bottom:.85rem">
          <div style="font-size:.72rem;color:var(--gray);margin-bottom:.3rem">Password strength</div>
          <div class="progress-track"><div id="pwd-strength-bar" style="width:0%;height:100%;border-radius:50px;transition:width .3s,background .3s"></div></div>
          <div id="pwd-strength-label" style="font-size:.7rem;margin-top:.2rem;color:var(--gray)">Enter a new password</div>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm New Password</label>
          <input class="form-input" type="password" name="confirm_password" placeholder="Re-enter new password" required/>
        </div>
        <button class="btn btn-primary" type="submit"><i class="bi bi-shield-check"></i> Update Password</button>
      </form>
    </div>

  </div>
</div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function checkStrength(val) {
  const bar   = document.getElementById('pwd-strength-bar');
  const label = document.getElementById('pwd-strength-label');
  let score   = 0;
  if (val.length >= 8)           score++;
  if (/[A-Z]/.test(val))         score++;
  if (/[0-9]/.test(val))         score++;
  if (/[^A-Za-z0-9]/.test(val))  score++;

  const map = [
    { pct: '25%', color: '#C0392B', text: 'Weak — add uppercase, numbers, or symbols' },
    { pct: '50%', color: '#D97706', text: 'Fair — getting there' },
    { pct: '75%', color: '#C9A84C', text: 'Moderate — add symbols to strengthen' },
    { pct: '100%',color: '#2D6A4F', text: 'Strong — great password!' },
  ];
  const m = map[Math.max(0, score - 1)] || map[0];
  if (val.length === 0) { bar.style.width='0'; label.textContent='Enter a new password'; label.style.color='var(--gray)'; return; }
  bar.style.width      = m.pct;
  bar.style.background = m.color;
  label.textContent    = m.text;
  label.style.color    = m.color;
}
</script>