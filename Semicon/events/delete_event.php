<?php
session_start();
include '../includes/db.php';

/* access control */
if (!isset($_SESSION['Rights']) || !in_array($_SESSION['Rights'], ['CORE','ADMIN','FACULTY'])) {
    die("Access denied");
}

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$event_id = $_GET['id'];

/* fetch poster (to delete file if exists) */
$stmt = mysqli_prepare($conn, "
    SELECT poster FROM events WHERE event_id = ?
");
mysqli_stmt_bind_param($stmt, "i", $event_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$event = mysqli_fetch_assoc($result);

if (!$event) {
    die("Event not found");
}

/* delete poster file (optional but clean) */
if (!empty($event['poster'])) {
    $posterPath = "../assets/events/" . $event['poster'];
    if (file_exists($posterPath)) {
        unlink($posterPath);
    }
}

/* delete event */
$stmt = mysqli_prepare($conn, "
    DELETE FROM events WHERE event_id = ?
");
mysqli_stmt_bind_param($stmt, "i", $event_id);
mysqli_stmt_execute($stmt);

/* redirect */
header("Location: events.php");
exit;
