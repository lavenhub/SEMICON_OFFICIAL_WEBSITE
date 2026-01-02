<?php
session_start();
include '../includes/db.php';

/* security */
if (!isset($_SESSION['TEMP_ID']) || $_SESSION['TEMP_ROLE'] !== 'FACULTY') {
    header("Location: registration_status.php?type=error&msg=invalid_access");
    exit;
}

$temp_id = $_SESSION['TEMP_ID'];
$role = $_POST['role'];

if (!$role) {
    header("Location: registration_status.php?type=error&msg=faculty_role_required");
    exit;
}

/* insert into temp_faculty */
$stmt = mysqli_prepare($conn, "
    INSERT INTO temp_faculty
    (temp_id, role)
    VALUES (?, ?)
");

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $temp_id,
    $role
);

mysqli_stmt_execute($stmt);

/* cleanup temp session */
unset($_SESSION['TEMP_ID'], $_SESSION['TEMP_ROLE']);

/* redirect to frontend page */
header("Location: registration_status.php?type=success&msg=registration_complete");
exit;

