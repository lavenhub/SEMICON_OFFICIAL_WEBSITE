<?php
session_start();
include '../includes/db.php';

/* access control */
if (!isset($_SESSION['Rights']) || !in_array($_SESSION['Rights'], ['CORE','ADMIN','FACULTY'])) {
    die("Access denied");
}

/* basic validation */
if (
    empty($_POST['event_id']) ||
    empty($_POST['title']) ||
    empty($_POST['description']) ||
    empty($_POST['start_date']) ||
    empty($_POST['end_date']) ||
    empty($_POST['venue']) ||
    empty($_POST['status'])
) {
    die("Invalid submission");
}

$event_id    = $_POST['event_id'];
$title       = $_POST['title'];
$description = $_POST['description'];
$start_date  = $_POST['start_date'];
$end_date    = $_POST['end_date'];
$start_time  = $_POST['start_time'] ?? NULL;
$end_time    = $_POST['end_time'] ?? NULL;
$venue       = $_POST['venue'];
$status      = ($_POST['status'] === 'PUBLISHED') ? 'PUBLISHED' : 'DRAFT';

/* date validation */
if ($end_date < $start_date) {
    die("End date cannot be before start date");
}

/* fetch existing poster */
$stmt = mysqli_prepare($conn, "SELECT poster FROM events WHERE event_id = ?");
mysqli_stmt_bind_param($stmt, "i", $event_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$existing = mysqli_fetch_assoc($result);

if (!$existing) {
    die("Event not found");
}

$poster = $existing['poster'];

/* new poster upload (optional) */
if (!empty($_FILES['poster']['name'])) {

    $allowed = ['jpg','jpeg','png','webp'];
    $ext = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        die("Invalid poster format");
    }

    $poster = time() . '_' . basename($_FILES['poster']['name']);
    $target = "../assets/events/" . $poster;

    if (!move_uploaded_file($_FILES['poster']['tmp_name'], $target)) {
        die("Poster upload failed");
    }
}

/* update event */
$stmt = mysqli_prepare($conn, "
    UPDATE events SET
        title = ?,
        description = ?,
        start_date = ?,
        end_date = ?,
        start_time = ?,
        end_time = ?,
        venue = ?,
        poster = ?,
        status = ?
    WHERE event_id = ?
");

mysqli_stmt_bind_param(
    $stmt,
    "sssssssssi",
    $title,
    $description,
    $start_date,
    $end_date,
    $start_time,
    $end_time,
    $venue,
    $poster,
    $status,
    $event_id
);

mysqli_stmt_execute($stmt);

/* redirect */
header("Location: events.php");
exit;
