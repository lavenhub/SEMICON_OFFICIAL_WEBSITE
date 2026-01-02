<?php
session_start();
include '../includes/db.php';

/* access control */
if (!in_array($_SESSION['Rights'], ['ADMIN', 'FACULTY'])) {
    die("Access denied");
}


/* temp id from approvals page */
$temp_id = $_GET['id'];

if (!$temp_id) {
    die("Invalid request");
}

/* ensure temp user exists and is pending */
$stmt = mysqli_prepare($conn, "
    SELECT temp_id
    FROM temp_users
    WHERE temp_id = ? AND status = 'PENDING'
");
mysqli_stmt_bind_param($stmt, "s", $temp_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($res) === 0) {
    die("User not found");
}

/* mark temp user as rejected */
$stmt = mysqli_prepare($conn, "
    UPDATE temp_users
    SET status = 'REJECTED'
    WHERE temp_id = ?
");
mysqli_stmt_bind_param($stmt, "s", $temp_id);
mysqli_stmt_execute($stmt);

/* redirect back */
header("Location: approvals.php");
exit;

?>
