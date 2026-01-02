<?php
include '../includes/auth_check.php';
include '../includes/db.php';

$uid = $_SESSION['User_ID'];
$name = $_POST['Username'];
$roll = $_POST['Roll_No'];
$email = $_POST['Email_ID'];
$contact = $_POST['Contact_No'];

$imgSql = "";
$params = [$name, $roll, $email, $contact, $uid];
$types = "sssss";


// Handle image upload
if (!empty($_FILES['profile_img']['name'])) {
    $imgName = time()."_".$_FILES['profile_img']['name'];
    move_uploaded_file(
        $_FILES['profile_img']['tmp_name'],
        "../assets/images/".$imgName
    );
}

$stmt = mysqli_prepare($conn, 
"
    UPDATE users
    SET Username = ?, Roll_No = ?, Email_ID = ?, Contact_No = ?, profile_img = ?
    WHERE User_ID = ?
");

mysqli_stmt_bind_param(
    $stmt, "ssssss",
    $name, $roll, $email, $contact, $imgName, $uid);

if (mysqli_stmt_execute($stmt)) {
    echo "User Profile Updated Successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}
header("Location: profile.php");
exit();
?>