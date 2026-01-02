<?php
include 'includes/db.php';

$result = mysqli_query($conn, "SELECT * FROM members");
?>

<html lang="en">
<head>
    <title>Members List</title>
</head>
<body>
    <h2>Semicon Society Members</h2>

    <table border="1" cellpadding="8">
        <tr>
            <th>User_ID</th>
            <th>Username</th>
            <th>Roll_No</th>
            <th>Year</th>
            <th>Branch</th>
            <th>Technical_Division</th>
            <th>Non_Technical_Division</th>
            <th>Contact_No</th>
            <th>Email_ID</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['User_ID']}</td>
                <td>{$row['Username']}</td>
                <td>{$row['Roll_No']}</td>
                <td>{$row['Year_of_Study']}</td>
                <td>{$row['Branch']}</td>
                <td>{$row['Technical_Division']}</td>
                <td>{$row['Non_Technical_Division']}</td>
                <td>{$row['Contact_No']}</td>
                <td>{$row['Email_ID']}</td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>