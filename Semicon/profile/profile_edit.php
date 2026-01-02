<?php
include '../includes/auth_check.php';
include '../includes/db.php';
include "../includes/head.php";
include "../includes/navbar.php";

$uid = $_SESSION['User_ID'];

$q = mysqli_prepare($conn, 
"
    SELECT Username, Roll_No, Email_ID, Contact_No
    FROM users
    WHERE User_ID = ?
");

mysqli_stmt_bind_param($q, "s", $uid);
mysqli_stmt_execute($q);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($q));
?>

<div class="profile-container">
  <div class="profile-card">

    <h2>Edit Profile</h2>

    <form class="profile-form" method="post" action="profile_update.php" enctype="multipart/form-data">

      <label>Name</label>
      <input type="text" name="Username" value="<?php echo htmlspecialchars($user['Username']); ?>" required>

      <label>Roll No</label>
      <input type="text" name="Roll_No" value="<?php echo htmlspecialchars($user['Roll_No']); ?>" required>

      <label>Email</label>
      <input type="email" name="Email_ID" value="<?php echo htmlspecialchars($user['Email_ID']); ?>" required>

      <label>Contact</label>
      <input type="text" name="Contact_No" value="<?php echo htmlspecialchars($user['Contact_No']); ?>" required>

      <label>Change Profile Picture</label>
      <input type="file" name="profile_img" accept="image/*">

      <button type="submit" class="profile-btn">Update Profile</button>
    </form>

  </div>
</div>

<?php include "../includes/footer.php" ?>