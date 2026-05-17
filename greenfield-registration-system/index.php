<?php
require_once 'includes/auth.php';

redirect_if_logged_in();

$base = '/greenfield-registration-system';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Greenfield Institute — Unit Registration</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="<?php echo $base; ?>/assets/css/style.css" rel="stylesheet">
</head>

<body class="app">

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container">

            <span class="brand">
                <i class="bi bi-mortarboard-fill"></i>
                Greenfield Institute
            </span>

            <div class="nav-links">

                <a class="nav-link" href="<?php echo $base; ?>/login.php">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login
                </a>

                <a class="nav-link"
                   href="<?php echo $base; ?>/signup.php"
                   style="background: rgba(255,255,255,.13); color:#fff;">

                    <i class="bi bi-person-plus"></i>
                    Sign Up
                </a>

            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HERO -->
        <section class="hero">

            <div class="container">

                <h1>
                    Greenfield Institute<br>
                    Student Registration Portal
                </h1>

                <p>
                    Select your units, track your progress,
                    and download your receipt — all in one place.
                </p>

                <div class="hero-features">

                    <div class="hero-feat">
                        <div class="hero-feat-icon">📚</div>
                        <div class="hero-feat-label">Browse Units</div>
                    </div>

                    <div class="hero-feat">
                        <div class="hero-feat-icon">✅</div>
                        <div class="hero-feat-label">Register Easily</div>
                    </div>

                    <div class="hero-feat">
                        <div class="hero-feat-icon">🧾</div>
                        <div class="hero-feat-label">Get Your Receipt</div>
                    </div>

                    <div class="hero-feat">
                        <div class="hero-feat-icon">⏱</div>
                        <div class="hero-feat-label">Live Countdown</div>
                    </div>

                </div>

                <div class="flex gap12" style="justify-content:center; flex-wrap:wrap;">

                    <a href="<?php echo $base; ?>/login.php" class="btn btn-gold btn-lg">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Login to Your Account
                    </a>

                    <a href="<?php echo $base; ?>/signup.php"
                       class="btn btn-lg"
                       style="background: rgba(255,255,255,.15); color:#fff; border:1px solid rgba(255,255,255,.3);">

                        <i class="bi bi-person-plus"></i>
                        Create an Account
                    </a>

                </div>

            </div>

        </section>

        <!-- FEATURES -->
        <section style="padding: 3rem 0;">

            <div class="container">

                <div class="grid3">

                    <div class="card" style="text-align:center;">

                        <div style="width:52px;height:52px;border-radius:14px;background:var(--gs);display:flex;align-items:center;justify-content:center;margin:0 auto .85rem;font-size:1.5rem;">
                            📚
                        </div>

                        <div style="font-weight:700;font-size:1rem;margin-bottom:.4rem;">
                            Your Units, Your Semester
                        </div>

                        <div style="font-size:.82rem;color:var(--gray);">
                            Units are filtered to your exact year and semester.
                            No clutter, no confusion.
                        </div>

                    </div>

                    <div class="card" style="text-align:center;">

                        <div style="width:52px;height:52px;border-radius:14px;background:var(--golds);display:flex;align-items:center;justify-content:center;margin:0 auto .85rem;font-size:1.5rem;">
                            ⏱
                        </div>

                        <div style="font-weight:700;font-size:1rem;margin-bottom:.4rem;">
                            Live Deadline Timer
                        </div>

                        <div style="font-size:.82rem;color:var(--gray);">
                            Always know how much time you have left before registration closes.
                        </div>

                    </div>

                    <div class="card" style="text-align:center;">

                        <div style="width:52px;height:52px;border-radius:14px;background:#EEF2FF;display:flex;align-items:center;justify-content:center;margin:0 auto .85rem;font-size:1.5rem;">
                            🧾
                        </div>

                        <div style="font-weight:700;font-size:1rem;margin-bottom:.4rem;">
                            Printable Receipt
                        </div>

                        <div style="font-size:.82rem;color:var(--gray);">
                            Download or print your registration slip the moment you submit.
                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>