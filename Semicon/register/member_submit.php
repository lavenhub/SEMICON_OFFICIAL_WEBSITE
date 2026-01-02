<?php
session_start();
include '../includes/db.php';

/* security */
if (!isset($_SESSION['TEMP_ID']) || $_SESSION['TEMP_ROLE'] !== 'MEMBER') {
    header("Location: registration_status.php?type=error&msg=invalid_access");
    exit;
}

$temp_id = $_SESSION['TEMP_ID'];

$year   = $_POST['Year_of_Study'];
$branch = $_POST['Branch'];
$tech   = $_POST['Technical_Department'];
$non    = $_POST['Non_Technical_Department'];

if (!$year || !$branch || !$tech || !$non) {
    header("Location: registration_status.php?type=error&msg=missing_fields");
    exit;
}

/* insert into temp_members */
$stmt = mysqli_prepare($conn, "
    INSERT INTO temp_members
    (temp_id, Year_of_Study, Branch, Technical_Department, Non_Technical_Department)
    VALUES (?, ?, ?, ?, ?)
");

mysqli_stmt_bind_param(
    $stmt,
    "sisss",
    $temp_id,
    $year,
    $branch,
    $tech,
    $non
);

mysqli_stmt_execute($stmt);

/* cleanup temp session */
unset($_SESSION['TEMP_ID'], $_SESSION['TEMP_ROLE']);

/* redirect to frontend page */
header("Location: registration_status.php?type=success&msg=registration_complete");
exit;

