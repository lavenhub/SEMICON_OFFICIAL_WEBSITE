<?php
include '../includes/auth_check.php';
include '../includes/db.php';

if (!in_array($_SESSION['Rights'], ['ADMIN', 'FACULTY', 'CORE'])) {
    die("Access denied");
}

/* department lists */
$techDepts = ['Electronics', 'AI/ML', 'Quantum'];
$nonTechDepts = ['Project', 'Events', 'Corporate', 'Design', 'PR', 'Logistics'];

/* department → senior role mapping */
$deptSeniorMap = [
    'Electronics' => 'Electronics Director',
    'AI/ML'       => 'AI/ML Director',
    'Quantum'     => 'Quantum Director',

    'Project'     => 'Project Director',
    'Events'      => 'Events Director',
    'Corporate'   => 'Corporate Director',
    'Design'      => 'Design Director',
    'PR'          => 'PR Director',
    'Logistics'   => 'Logistics Director',
];

/* fetch all senior council members */
$seniorQ = mysqli_query($conn, "
    SELECT u.User_ID, u.Username, sc.Role
    FROM users u
    JOIN senior_council sc ON u.User_ID = sc.User_ID
    WHERE u.Rights = 'SENIOR'
");

$seniorsByRole = [];
while ($s = mysqli_fetch_assoc($seniorQ)) {
    $seniorsByRole[$s['Role']][] = $s;
}

/* fetch members with allocations */
$q = mysqli_query($conn, "
    SELECT u.User_ID, u.Username,
           m.Technical_Department, m.Non_Technical_Department,
           m.tech_senior_id, m.nontech_senior_id
    FROM users u
    JOIN members m ON u.User_ID = m.User_ID
    WHERE u.status = 'APPROVED'
      AND u.Rights = 'MEMBER'
    ORDER BY u.Username
");
?>

<?php include '../includes/head.php'; ?>
<?php include '../includes/navbar.php'; ?>

<h2 class="manage-title">Member Department & Senior Allocation</h2>

<?php if (isset($_GET['updated'])): ?>
    <div class="update-success">✔ Member updated successfully</div>
<?php endif; ?>

<div class="manage-table-wrapper">
<table class="manage-table">
<thead>
<tr>
    <th>Name</th>
    <th>Technical Dept</th>
    <th>Tech Senior</th>
    <th>Non‑Tech Dept</th>
    <th>Non‑Tech Senior</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php while ($row = mysqli_fetch_assoc($q)): ?>

<?php
    $techDept    = $row['Technical_Department'];
    $nonTechDept = $row['Non_Technical_Department'];

    $techRole    = $deptSeniorMap[$techDept]    ?? null;
    $nonTechRole = $deptSeniorMap[$nonTechDept] ?? null;
?>

<tr>
<form method="post" action="update_member.php">

    <td class="member-name">
        <?= htmlspecialchars($row['Username']) ?>
        <input type="hidden" name="User_ID" value="<?= $row['User_ID'] ?>">
    </td>

    <!-- TECH DEPARTMENT -->
    <td>
        <select name="Technical_Department" required>
            <?php foreach ($techDepts as $d): ?>
                <option value="<?= $d ?>" <?= $d === $techDept ? 'selected' : '' ?>>
                    <?= $d ?>
                </option>
            <?php endforeach; ?>
        </select>
    </td>

    <!-- TECH SENIOR -->
    <td>
        <select name="tech_senior_id" required>
            <option value="">Select Senior</option>
            <?php if ($techRole && isset($seniorsByRole[$techRole])): ?>
                <?php foreach ($seniorsByRole[$techRole] as $s): ?>
                    <option value="<?= $s['User_ID'] ?>"
                        <?= $s['User_ID'] === $row['tech_senior_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['Username']) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </td>

    <!-- NON‑TECH DEPARTMENT -->
    <td>
        <select name="Non_Technical_Department" required>
            <?php foreach ($nonTechDepts as $d): ?>
                <option value="<?= $d ?>" <?= $d === $nonTechDept ? 'selected' : '' ?>>
                    <?= $d ?>
                </option>
            <?php endforeach; ?>
        </select>
    </td>

    <!-- NON‑TECH SENIOR -->
    <td>
        <select name="nontech_senior_id" required>
            <option value="">Select Senior</option>
            <?php if ($nonTechRole && isset($seniorsByRole[$nonTechRole])): ?>
                <?php foreach ($seniorsByRole[$nonTechRole] as $s): ?>
                    <option value="<?= $s['User_ID'] ?>"
                        <?= $s['User_ID'] === $row['nontech_senior_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['Username']) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </td>

    <td class="action-cell">
        <button type="submit" class="btn-save">Save</button>
    </td>

</form>
</tr>

<?php endwhile; ?>
</tbody>
</table>
</div>

<?php include '../includes/footer.php'; ?>
