<?php
// signup.php
require_once 'includes/auth.php';
require_once 'includes/db.php';
redirect_if_logged_in();

$base   = '/greenfield-registration-system';
$error  = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name    = trim($_POST['full_name'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $password     = $_POST['password'] ?? '';
    $confirm      = $_POST['confirm_password'] ?? '';
    $year         = intval($_POST['year'] ?? 0);
    $semester     = intval($_POST['semester'] ?? 0);
    $admin_code   = trim($_POST['admin_code'] ?? '');

    // ── Validation ───────────────────────────────────────────
    if (!$full_name || !$email || !$password || !$confirm) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'That doesn\'t look like a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Your password needs to be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords don\'t match. Please try again.';
    } elseif (empty($admin_code) && ($year < 1 || $year > 4)) {
        $error = 'Please select your year of study.';
    } elseif (empty($admin_code) && ($semester < 1 || $semester > 2)) {
        $error = 'Please select your semester.';
    } else {
        $is_admin = false;

        // Check admin code
        if (!empty($admin_code)) {
            if ($admin_code !== 'GREENFIELD2025') {
                $error = 'That admin code is incorrect. Please check and try again.';
            } else {
                $is_admin = true;
            }
        }

        if (!$error) {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            if ($is_admin) {
                // Check if admin email already exists
                $chk = $conn->prepare("SELECT id FROM admins WHERE email = ?");
                $chk->bind_param("s", $email);
                $chk->execute();
                $chk->store_result();
                if ($chk->num_rows > 0) {
                    $error = 'An account with that email already exists.';
                } else {
                    $stmt = $conn->prepare("INSERT INTO admins (full_name, email, password_hash) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $full_name, $email, $password_hash);
                    if ($stmt->execute()) {
                        $success = 'Admin account created! You can now log in.';
                    } else {
                        $error = 'Something went wrong. Please try again.';
                    }
                }
            } else {
                // Check if student email already exists
                $chk = $conn->prepare("SELECT id FROM students WHERE email = ?");
                $chk->bind_param("s", $email);
                $chk->execute();
                $chk->store_result();
                if ($chk->num_rows > 0) {
                    $error = 'An account with that email already exists.';
                } else {
                    // Generate student number: GU/YYYY/XXXX
                    $yr   = date('Y');
                    $cnt  = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'] + 1;
                    $snum = 'GU/' . $yr . '/' . str_pad($cnt, 4, '0', STR_PAD_LEFT);

                    $stmt = $conn->prepare("INSERT INTO students (full_name, email, password_hash, student_number, year, semester) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssiii", $full_name, $email, $password_hash, $snum, $year, $semester);
                    if ($stmt->execute()) {
                        $success = 'Account created successfully! You can now log in.';
                    } else {
                        $error = 'Something went wrong. Please try again.';
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Create Account — Greenfield Institute</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <link href="<?= $base ?>/assets/css/style.css" rel="stylesheet"/>
</head>
<body style="background:var(--ivory)">

<div class="auth-wrap">
  <div class="auth-card">

    <!-- Logo -->
    <div class="auth-logo">
      <div class="auth-logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
      <h2>Greenfield Institute</h2>
      <p>Create your account to get started</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error mb12"><i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success mb12"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="card">
      <form method="POST" action="">

        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input class="form-input" type="text" name="full_name" placeholder="e.g. Alice Mwangi" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required/>
        </div>

        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input class="form-input" type="email" name="email" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required/>
        </div>

        <div class="form-group">
          <label class="form-label">Password</label>
          <input class="form-input" type="password" name="password" placeholder="Minimum 8 characters" required/>
        </div>

        <div class="form-group">
          <label class="form-label">Confirm Password</label>
          <input class="form-input" type="password" name="confirm_password" placeholder="Re-enter your password" required/>
        </div>

        <!-- Student-only fields — hidden when admin code is entered -->
        <div id="student-fields">
          <div class="grid2" style="gap:.75rem">
            <div class="form-group" style="margin-bottom:0">
              <label class="form-label">Year of Study</label>
              <select class="form-select" name="year" id="year-select">
                <option value="">Select year</option>
                <option value="1" <?= ($_POST['year'] ?? '') == 1 ? 'selected' : '' ?>>Year 1</option>
                <option value="2" <?= ($_POST['year'] ?? '') == 2 ? 'selected' : '' ?>>Year 2</option>
                <option value="3" <?= ($_POST['year'] ?? '') == 3 ? 'selected' : '' ?>>Year 3</option>
                <option value="4" <?= ($_POST['year'] ?? '') == 4 ? 'selected' : '' ?>>Year 4</option>
              </select>
            </div>
            <div class="form-group" style="margin-bottom:0">
              <label class="form-label">Semester</label>
              <select class="form-select" name="semester" id="semester-select">
                <option value="">Select semester</option>
                <option value="1" <?= ($_POST['semester'] ?? '') == 1 ? 'selected' : '' ?>>Semester 1</option>
                <option value="2" <?= ($_POST['semester'] ?? '') == 2 ? 'selected' : '' ?>>Semester 2</option>
              </select>
            </div>
          </div>
          <div style="margin-bottom:.85rem"></div>
        </div>

        <!-- Admin code — collapsed by default -->
        <div style="margin-bottom:.85rem">
          <button type="button" id="toggle-admin-code" style="background:none;border:none;cursor:pointer;color:var(--gray);font-size:.75rem;font-family:inherit;padding:0;display:flex;align-items:center;gap:.3rem">
            <i class="bi bi-shield-lock" id="admin-icon"></i>
            <span id="admin-toggle-label">Registering as staff? Click here</span>
          </button>
          <div id="admin-code-wrap" style="display:none;margin-top:.6rem">
            <label class="form-label">Admin Access Code</label>
            <input class="form-input" type="password" name="admin_code" id="admin-code-input" placeholder="Enter your admin code"/>
            <div class="form-hint">Leave blank if you are a student.</div>
          </div>
        </div>

        <button class="btn btn-primary" type="submit" style="width:100%">
          <i class="bi bi-person-plus"></i> Create Account
        </button>

        <div style="text-align:center;margin-top:1rem;font-size:.82rem;color:var(--gray)">
          Already have an account? <a href="<?= $base ?>/login.php" style="color:var(--g);font-weight:600">Log in here</a>
        </div>

      </form>
    </div>

    <div style="text-align:center;margin-top:1rem">
      <a href="<?= $base ?>/index.php" style="font-size:.78rem;color:var(--gray);text-decoration:none"><i class="bi bi-arrow-left"></i> Back to home</a>
    </div>
  </div>
</div>

<script>
const toggleBtn      = document.getElementById('toggle-admin-code');
const adminWrap      = document.getElementById('admin-code-wrap');
const adminInput     = document.getElementById('admin-code-input');
const studentFields  = document.getElementById('student-fields');
const toggleLabel    = document.getElementById('admin-toggle-label');
const adminIcon      = document.getElementById('admin-icon');
let adminVisible = false;

toggleBtn.addEventListener('click', () => {
  adminVisible = !adminVisible;
  adminWrap.style.display     = adminVisible ? 'block' : 'none';
  studentFields.style.display = adminVisible ? 'none'  : 'block';
  toggleLabel.textContent     = adminVisible ? 'I am a student, not staff' : 'Registering as staff? Click here';
  adminIcon.className         = adminVisible ? 'bi bi-person' : 'bi bi-shield-lock';
  if (!adminVisible) adminInput.value = '';
});
</script>
</body>
</html>