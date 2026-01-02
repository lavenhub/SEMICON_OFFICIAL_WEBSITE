<?php
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit();
}

$Username = trim($_POST['Username']);
$Email_ID = trim($_POST['Email_ID']);
$mes = trim($_POST['mes']);

if ($Username === "" || $Email_ID === "" || $mes === "") {
    die("All fields are required.");
}

$sql = "INSERT INTO contact_messages (Username, Email_ID, mes)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sss", $Username, $Email_ID, $mes);

if (mysqli_stmt_execute($stmt)) {
    header("Location: contact.php?success=1");
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>