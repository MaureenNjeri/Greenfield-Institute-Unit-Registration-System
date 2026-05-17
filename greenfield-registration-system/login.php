<?php
// login.php
require_once 'includes/auth.php';
require_once 'includes/db.php';
redirect_if_logged_in();

$base  = '/greenfield-registration-system';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $found = false;

        // ── Check admins table first ──────────────────────────
        $stmt = $conn->prepare("SELECT id, full_name, password_hash FROM admins WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password_hash'])) {
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['full_name'] = $row['full_name'];
                $_SESSION['email']     = $email;
                $_SESSION['role']      = 'admin';
                header("Location: $base/admin/dashboard.php");
                exit();
            } else {
                $error = 'Incorrect password. Please try again.';
                $found = true;
            }
        }

        // ── Check students table ──────────────────────────────
        if (!$found) {
            $stmt = $conn->prepare("SELECT id, full_name, password_hash, student_number, year, semester FROM students WHERE email = ? LIMIT 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                if (password_verify($password, $row['password_hash'])) {
                    $_SESSION['user_id']        = $row['id'];
                    $_SESSION['full_name']      = $row['full_name'];
                    $_SESSION['email']          = $email;
                    $_SESSION['role']           = 'student';
                    $_SESSION['student_number'] = $row['student_number'];
                    $_SESSION['year']           = $row['year'];
                    $_SESSION['semester']       = $row['semester'];
                    header("Location: $base/student/dashboard.php");
                    exit();
                } else {
                    $error = 'Incorrect password. Please try again.';
                }
            } else {
                $error = 'No account found with that email address.';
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
  <title>Login — Greenfield Institute</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <link href="<?= $base ?>/assets/css/style.css" rel="stylesheet"/>
</head>
<body style="background:var(--ivory)">

<div class="auth-wrap">
  <div class="auth-card">

    <div class="auth-logo">
      <div class="auth-logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
      <h2>Greenfield Institute</h2>
      <p>Sign in to continue</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error mb12"><i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
      <form method="POST" action="">

        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input class="form-input" type="email" name="email" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus/>
        </div>

        <div class="form-group">
          <label class="form-label">Password</label>
          <input class="form-input" type="password" name="password" placeholder="Enter your password" required/>
        </div>

        <button class="btn btn-primary" type="submit" style="width:100%;margin-top:.25rem">
          <i class="bi bi-box-arrow-in-right"></i> Sign In
        </button>

        <div style="text-align:center;margin-top:1rem;font-size:.82rem;color:var(--gray)">
          Don't have an account? <a href="<?= $base ?>/signup.php" style="color:var(--g);font-weight:600">Create one here</a>
        </div>

      </form>
    </div>

    <div style="text-align:center;margin-top:1rem">
      <a href="<?= $base ?>/index.php" style="font-size:.78rem;color:var(--gray);text-decoration:none"><i class="bi bi-arrow-left"></i> Back to home</a>
    </div>
  </div>
</div>

</body>
</html>