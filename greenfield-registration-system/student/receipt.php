<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_student();

$page_title = "Receipt";
require_once '../includes/header.php';
?>

<main class="container mt-4">

    <h2>Registration Receipt</h2>

    <div class="alert alert-info">
        Printable receipt layout (backend coming later)
    </div>

    <div class="card p-3">
        <h5>Greenfield Institute</h5>
        <p>Student Name: (to be loaded)</p>

        <hr>

        <p>Units will appear here.</p>
    </div>

    <button class="btn btn-dark mt-3" onclick="window.print()">Print</button>

</main>

<?php require_once '../includes/footer.php'; ?>