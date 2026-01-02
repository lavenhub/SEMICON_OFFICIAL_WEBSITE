<?php
include 'includes/db.php';

$User_ID = $_POST['User_ID'];
$Username = $_POST['Username'];
$Roll_No = $_POST['Roll_No'];
$Year = $_POST['Year_of_Study'];
$Branch = $_POST['Branch'];
$Tech = $_POST['Technical_Division'];
$NonTech = $_POST['Non_Technical_Division'];
$Contact = $_POST['Contact_No'];
$Email = $_POST['Email_ID'];

$sql = "INSERT INTO members 
(User_ID, Username, Roll_No, Year_of_Study, Branch, Technical_Division, Non_Technical_Division, Contact_No, Email_ID)
VALUES
('$User_ID', '$Username', '$Roll_No', '$Year', '$Branch', '$Tech', '$NonTech', '$Contact', '$Email')";

if (mysqli_query($conn, $sql)) {
    echo "✅ Member added successfully";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
?>
