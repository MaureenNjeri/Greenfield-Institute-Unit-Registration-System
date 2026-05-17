<?php
// includes/header.php
// Usage: include this at the top of every protected page.
// Requires $page_role = 'student' | 'admin' to be set before including.
$page_role = $page_role ?? 'student';
$initials  = get_initials($_SESSION['full_name'] ?? 'U');
$base      = '/greenfield-registration-system';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($page_title ?? 'Greenfield Institute') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <link href="<?= $base ?>/assets/css/style.css" rel="stylesheet"/>
</head>
<body class="app">

<nav class="navbar">
  <div class="container">
    <a class="brand" href="<?= $base ?>/<?= $page_role === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php' ?>">
      <i class="bi bi-mortarboard-fill"></i> Greenfield Institute
      <?php if ($page_role === 'admin'): ?>
        <span class="nav-badge">ADMIN</span>
      <?php endif; ?>
    </a>
    <div class="nav-links">
      <?php if ($page_role === 'student'): ?>
        <a class="nav-link <?= ($active_page ?? '') === 'dashboard'   ? 'active' : '' ?>" href="<?= $base ?>/student/dashboard.php"><i class="bi bi-grid"></i> Dashboard</a>
        <a class="nav-link <?= ($active_page ?? '') === 'register'    ? 'active' : '' ?>" href="<?= $base ?>/student/register_units.php"><i class="bi bi-journal-plus"></i> Register Units</a>
        <a class="nav-link <?= ($active_page ?? '') === 'my_units'    ? 'active' : '' ?>" href="<?= $base ?>/student/registered_units.php"><i class="bi bi-journal-check"></i> My Units</a>
        <a class="nav-link <?= ($active_page ?? '') === 'profile'     ? 'active' : '' ?>" href="<?= $base ?>/student/profile.php"><i class="bi bi-person"></i> Profile</a>
      <?php else: ?>
        <a class="nav-link <?= ($active_page ?? '') === 'dashboard'   ? 'active' : '' ?>" href="<?= $base ?>/admin/dashboard.php"><i class="bi bi-grid"></i> Dashboard</a>
        <a class="nav-link <?= ($active_page ?? '') === 'manage'      ? 'active' : '' ?>" href="<?= $base ?>/admin/manage_units.php"><i class="bi bi-journal-text"></i> Manage Units</a>
        <a class="nav-link <?= ($active_page ?? '') === 'registrations' ? 'active' : '' ?>" href="<?= $base ?>/admin/view_registrations.php"><i class="bi bi-people"></i> Registrations</a>
      <?php endif; ?>
      <a class="nav-link logout" href="<?= $base ?>/logout.php"><i class="bi bi-box-arrow-right"></i> Log Out</a>
    </div>
  </div>
</nav>