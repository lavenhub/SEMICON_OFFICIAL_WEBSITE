<?php
session_start();
include '../includes/db.php';

/* security */
if (!isset($_SESSION['TEMP_ID']) || $_SESSION['TEMP_ROLE'] !== 'SENIOR') {
    header("Location: registration_status.php?type=error&msg=invalid_access");
    exit;
}

$temp_id = $_SESSION['TEMP_ID'];

$year = $_POST['Year_of_Study'];
$branch = $_POST['Branch'];
$role = $_POST['Role'];

if (!$year || !$branch || !$role) {
    header("Location: registration_status.php?type=error&msg=missing_fields");
    exit;
}

/* insert into temp_senior_council */
$stmt = mysqli_prepare($conn, "
    INSERT INTO temp_senior_council
    (temp_id, Year_of_Study, Branch, Role)
    VALUES (?, ?, ?, ?)
");

mysqli_stmt_bind_param(
    $stmt,
    "siss",
    $temp_id,
    $year,
    $branch,
    $role
);

mysqli_stmt_execute($stmt);

/* cleanup temp session */
unset($_SESSION['TEMP_ID'], $_SESSION['TEMP_ROLE']);

/* redirect to frontend page */
header("Location: registration_status.php?type=success&msg=registration_complete");
exit;

