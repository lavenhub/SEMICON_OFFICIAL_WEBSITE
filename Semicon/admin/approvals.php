<?php
session_start();
include '../includes/db.php';
include '../includes/head.php';
include '../includes/navbar.php';

/* access control */
if (!in_array($_SESSION['Rights'], ['ADMIN', 'FACULTY'])) {
    die("Access denied");
}

/* fetch pending + rejected users with details */
$q = mysqli_query($conn, "
    SELECT
        tu.temp_id,
        tu.Username,
        tu.Email_ID,
        tu.Contact_No,
        tu.Rights,
        tu.status,

        tm.Year_of_Study AS member_year,
        tm.Branch AS member_branch,

        ts.Year_of_Study AS senior_year,
        ts.Branch AS senior_branch,
        ts.Role AS senior_role,

        tc.Year_of_Study AS core_year,
        tc.Branch AS core_branch,
        tc.Role AS core_role,

        tf.role AS faculty_role

    FROM temp_users tu

    LEFT JOIN temp_members tm ON tm.temp_id = tu.temp_id
    LEFT JOIN temp_senior_council ts ON ts.temp_id = tu.temp_id
    LEFT JOIN temp_core_council tc ON tc.temp_id = tu.temp_id
    LEFT JOIN temp_faculty tf ON tf.temp_id = tu.temp_id

    WHERE tu.status IN ('PENDING','REJECTED')
    ORDER BY tu.created_at DESC
");
?>

<h2 class="approval-title">Account Approvals</h2>

<div class="approval-table-wrapper">
<table class="approval-table">
<thead>
<tr>
    <th>Temp ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Role</th>
    <th>Year</th>
    <th>Branch</th>
    <th>Position</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php while ($row = mysqli_fetch_assoc($q)): ?>

<?php
    /* normalize data based on role */
    $year = $branch = $position = '-';

    switch ($row['Rights']) {
        case 'MEMBER':
            $year   = $row['member_year'];
            $branch = $row['member_branch'];
            $position = 'Member';
            break;

        case 'SENIOR':
            $year   = $row['senior_year'];
            $branch = $row['senior_branch'];
            $position = $row['senior_role'];
            break;

        case 'CORE':
            $year   = $row['core_year'];
            $branch = $row['core_branch'];
            $position = $row['core_role'];
            break;

        case 'FACULTY':
            $position = $row['faculty_role'];
            break;
    }
?>

<tr>
    <td><code><?= htmlspecialchars($row['temp_id']) ?></code></td>
    <td><?= htmlspecialchars($row['Username']) ?></td>
    <td><?= htmlspecialchars($row['Email_ID']) ?></td>
    <td><?= htmlspecialchars($row['Contact_No']) ?></td>

    <td>
        <span class="role-badge role-<?= strtolower($row['Rights']) ?>">
            <?= htmlspecialchars($row['Rights']) ?>
        </span>
    </td>

    <td><?= htmlspecialchars($year) ?></td>
    <td><?= htmlspecialchars($branch) ?></td>
    <td><?= htmlspecialchars($position) ?></td>

    <td class="action-cell">

        <?php if ($row['status'] === 'PENDING'): ?>

            <a class="btn-approve"
               href="approve_user.php?id=<?= urlencode($row['temp_id']) ?>">
                Approve
            </a>

            <a class="btn-reject"
               href="reject_user.php?id=<?= urlencode($row['temp_id']) ?>">
                Reject
            </a>

        <?php elseif ($row['status'] === 'REJECTED'): ?>

            <a class="btn-reapprove"
               href="approve_user.php?id=<?= urlencode($row['temp_id']) ?>">
                Re‑Approve
            </a>

        <?php endif; ?>

    </td>
</tr>

<?php endwhile; ?>
</tbody>
</table>
</div>

<?php include '../includes/footer.php'; ?>
