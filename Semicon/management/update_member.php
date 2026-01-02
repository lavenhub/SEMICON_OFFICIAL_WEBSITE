<?php
session_start();
include '../includes/db.php';

/* access control */
if (!isset($_SESSION['Rights']) || !in_array($_SESSION['Rights'], ['ADMIN', 'FACULTY', 'CORE'])) {
    die("Access denied");
}

/* validate required fields */
$userId        = $_POST['User_ID'] ?? null;
$techDept      = $_POST['Technical_Department'] ?? null;
$nonTechDept   = $_POST['Non_Technical_Department'] ?? null;
$techSenior    = $_POST['tech_senior_id'] ?? null;
$nonTechSenior = $_POST['nontech_senior_id'] ?? null;

if (!$userId || !$techDept || !$nonTechDept || !$techSenior || !$nonTechSenior) {
    die("Invalid submission");
}

/* OPTIONAL SAFETY CHECK:
   ensure seniors actually belong to SENIOR council */
$stmt = mysqli_prepare($conn, "
    SELECT COUNT(*) AS cnt
    FROM users
    WHERE User_ID IN (?, ?)
      AND Rights = 'SENIOR'
");
mysqli_stmt_bind_param($stmt, "ss", $techSenior, $nonTechSenior);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);

if ($row['cnt'] < 2) {
    die("Invalid senior selection");
}

/* update member record */
$stmt = mysqli_prepare($conn, "
    UPDATE members
    SET
        Technical_Department = ?,
        Non_Technical_Department = ?,
        tech_senior_id = ?,
        nontech_senior_id = ?
    WHERE User_ID = ?
");

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $techDept,
    $nonTechDept,
    $techSenior,
    $nonTechSenior,
    $userId
);

mysqli_stmt_execute($stmt);

/* redirect back with success flag */
header("Location: members.php?updated=1");
exit;
