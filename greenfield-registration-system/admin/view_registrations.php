<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

require_admin();

// ----------------------------
// Fetch registrations
// ----------------------------
$registrations = $conn->query("
    SELECT *
    FROM v_registration_details
    ORDER BY registered_at DESC
");

$total = $registrations->num_rows;

$page_title = "View Registrations";
require_once '../includes/header.php';
?>

<main class="container mt-4">

    <div class="gf-page-header text-center rounded-gf">
        <h1>Student Registrations</h1>
        <p>All submitted unit registrations</p>
    </div>

    <!-- Total count -->
    <div class="gf-card mb-4">
        <strong>Total Registrations:</strong>
        <?php echo $total; ?>
    </div>

    <?php if ($total == 0): ?>

        <div class="gf-empty-state">
            <p>No registrations have been submitted yet.</p>
        </div>

    <?php else: ?>

        <table class="gf-table">

            <thead>
                <tr>
                    <th>Student No.</th>
                    <th>Student Name</th>
                    <th>Year</th>
                    <th>Semester</th>
                    <th>Unit Code</th>
                    <th>Unit Name</th>
                    <th>Lecturer</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($row = $registrations->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?php echo $row['student_number']; ?>
                        </td>

                        <td>
                            <?php echo $row['student_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['student_year']; ?>
                        </td>

                        <td>
                            <?php echo $row['student_semester']; ?>
                        </td>

                        <td>
                            <?php echo $row['unit_code']; ?>
                        </td>

                        <td>
                            <?php echo $row['unit_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['lecturer']; ?>
                        </td>

                        <td>
                            <?php
                            echo date(
                                "Y-m-d",
                                strtotime($row['registered_at'])
                            );
                            ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    <?php endif; ?>

</main>

<?php require_once '../includes/footer.php'; ?>