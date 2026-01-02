<?php
include '../includes/db.php';

$username  = $_POST['Username'];;
$roll      = $_POST['Roll_No'];
$email     = $_POST['Email_ID'];
$contact   = $_POST['Contact_No'];
$pass      = $_POST['Pass'];
$rights    = $_POST['Rights'];

// Basic Validation
if ($username == '' || $roll == '' || $email == '' || $contact == '' || $pass == '' || $rights == ''){
    die("All fields required except image are required");
}

// has password
$hashedPass = password_hash($pass, PASSWORD_DEFAULT);

/* generate TEMP USER ID */
$temp_id = 'TMP-' . strtoupper(bin2hex(random_bytes(4)));

// Handle optional image upload
$imgName = NULL;

if (!empty($_FILES['profile_img']['name'])) {
    $imgName = time()."_".$_FILES['profile_img']['name'];
    move_uploaded_file(
        $_FILES['profile_img']['tmp_name'],
        "../assets/images/".$imgName
    );
}

// Check if user already exists
$check = mysqli_prepare($conn, "SELECT User_ID FROM users WHERE User_ID = ?");
mysqli_stmt_bind_param($check, "s", $uid);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) > 0) {
    die("User already exists");
}

// Insert User
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO temp_users
    (temp_id, Username, Roll_No, Email_ID, Contact_No, Pass, Rights, profile_img, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'PENDING')"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssssssss",
    $temp_id, $username, $roll, $email, $contact, $pass, $rights, $imgName
);

mysqli_stmt_execute($stmt);

// store temp data for step 2
session_start();
$_SESSION['TEMP_ID'] = $temp_id;
$_SESSION['TEMP_ROLE'] = $rights;

/* redirect based on role */
switch ($rights) {
    case 'MEMBER':
        header("Location: member_details.php");
        break;
    case 'CORE':
        header("Location: core_details.php");
        break;
    case 'SENIOR':
        header("Location: senior_details.php");
        break;
    case 'FACULTY':
        header("Location: faculty_details.php");
        break;
    default:
        die("Invalid role");
}
exit;

?>

