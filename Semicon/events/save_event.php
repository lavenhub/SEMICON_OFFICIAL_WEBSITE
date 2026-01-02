<?php
session_start();
include '../includes/db.php';

/* access control */
if (!isset($_SESSION['Rights']) || !in_array($_SESSION['Rights'], ['CORE','ADMIN','FACULTY'])) {
    die("Access denied");
}

/* basic validation */
if (
    empty($_POST['title']) ||
    empty($_POST['description']) ||
    empty($_POST['start_date']) ||
    empty($_POST['end_date']) ||
    empty($_POST['venue'])
) {
    die("All required fields must be filled");
}

$title       = $_POST['title'];
$description = $_POST['description'];
$start_date  = $_POST['start_date'];
$end_date    = $_POST['end_date'];
$start_time  = $_POST['start_time'] ?? NULL;
$end_time    = $_POST['end_time'] ?? NULL;
$venue       = $_POST['venue'];
$status      = ($_POST['status'] === 'PUBLISHED') ? 'PUBLISHED' : 'DRAFT';

/* ensure end date is not before start date */
if ($end_date < $start_date) {
    die("End date cannot be before start date");
}

/* poster upload */
$poster = NULL;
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

/* insert event */
$stmt = mysqli_prepare($conn, "
    INSERT INTO events
    (title, description, start_date, end_date, start_time, end_time, venue, poster, created_by, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

mysqli_stmt_bind_param(
    $stmt,
    "ssssssssss",
    $title,
    $description,
    $start_date,
    $end_date,
    $start_time,
    $end_time,
    $venue,
    $poster,
    $_SESSION['User_ID'],
    $status
);

mysqli_stmt_execute($stmt);

/* redirect */
header("Location: events.php");
exit;
