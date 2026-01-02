<?php
session_start();
include '../includes/db.php';

/* =====================
   ACCESS CONTROL
===================== */
if (!isset($_SESSION['Rights']) || !in_array($_SESSION['Rights'], ['ADMIN', 'FACULTY'])) {
    die("Access denied");
}

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$temp_id = $_GET['id'];

/* =====================
   PHPMailer SETUP
===================== */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../includes/phpmailer/PHPMailer.php';
require '../includes/phpmailer/SMTP.php';
require '../includes/phpmailer/Exception.php';

/* =====================
   FETCH TEMP USER
===================== */
$stmt = mysqli_prepare($conn, "
    SELECT * FROM temp_users
    WHERE temp_id = ? AND status = 'PENDING'
");
mysqli_stmt_bind_param($stmt, "s", $temp_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$tempUser = mysqli_fetch_assoc($res);

if (!$tempUser) {
    die("User not found");
}

/* =====================
   GENERATE PERMANENT USER ID
===================== */
function generatePermanentId($conn) {
    $year = date('y');
    $prefix = "2K{$year}SEMI";

    $q = mysqli_query($conn, "
        SELECT User_ID FROM users
        WHERE User_ID LIKE '{$prefix}%'
        ORDER BY User_ID DESC
        LIMIT 1
    ");

    if ($row = mysqli_fetch_assoc($q)) {
        $num = intval(substr($row['User_ID'], -4)) + 1;
    } else {
        $num = 1;
    }

    return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
}

$perm_id = generatePermanentId($conn);

/* =====================
   START TRANSACTION
===================== */
mysqli_begin_transaction($conn);

try {

    /* ---------- INSERT INTO USERS ---------- */
    $stmt = mysqli_prepare($conn, "
        INSERT INTO users
        (User_ID, Username, Roll_No, Email_ID, Contact_No, Pass, Rights, profile_img, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'APPROVED')
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssss",
        $perm_id,
        $tempUser['Username'],
        $tempUser['Roll_No'],
        $tempUser['Email_ID'],
        $tempUser['Contact_No'],
        $tempUser['Pass'],
        $tempUser['Rights'],
        $tempUser['profile_img']
    );

    mysqli_stmt_execute($stmt);

    /* ---------- ROLE MIGRATION ---------- */
    switch ($tempUser['Rights']) {

        case 'MEMBER':
            mysqli_query($conn, "
                INSERT INTO members
                (User_ID, Year_of_Study, Branch, Technical_Department, Non_Technical_Department)
                SELECT '$perm_id', Year_of_Study, Branch, Technical_Department, Non_Technical_Department
                FROM temp_members WHERE temp_id = '$temp_id'
            ");
            mysqli_query($conn, "DELETE FROM temp_members WHERE temp_id = '$temp_id'");
            break;

        case 'SENIOR':
            mysqli_query($conn, "
                INSERT INTO senior_council
                (User_ID, Year_of_Study, Branch, Role)
                SELECT '$perm_id', Year_of_Study, Branch, Role
                FROM temp_senior_council WHERE temp_id = '$temp_id'
            ");
            mysqli_query($conn, "DELETE FROM temp_senior_council WHERE temp_id = '$temp_id'");
            break;

        case 'CORE':
            mysqli_query($conn, "
                INSERT INTO core_council
                (User_ID, Year_of_Study, Branch, Role)
                SELECT '$perm_id', Year_of_Study, Branch, Role
                FROM temp_core_council WHERE temp_id = '$temp_id'
            ");
            mysqli_query($conn, "DELETE FROM temp_core_council WHERE temp_id = '$temp_id'");
            break;

        case 'FACULTY':
            mysqli_query($conn, "
                INSERT INTO faculty (User_ID, role)
                SELECT '$perm_id', role
                FROM temp_faculty WHERE temp_id = '$temp_id'
            ");
            mysqli_query($conn, "DELETE FROM temp_faculty WHERE temp_id = '$temp_id'");
            break;
    }

    /* ---------- DELETE TEMP USER ---------- */
    $stmt = mysqli_prepare($conn, "DELETE FROM temp_users WHERE temp_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $temp_id);
    mysqli_stmt_execute($stmt);

    /* ---------- COMMIT DB ---------- */
    mysqli_commit($conn);

} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Approval failed. Try again.");
}

/* =====================
   SEND EMAIL (SMTP)
===================== */
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'semicondtu@gmail.com';      // CHANGE
    $mail->Password = 'nlrg ejdl vrfc doje';         // CHANGE
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('semicondtu@gmail.com', 'Semicon Society');
    $mail->addAddress($tempUser['Email_ID'], $tempUser['Username']);

    $mail->isHTML(true);
    $mail->Subject = 'Semicon Society Account Approved';
    $mail->Body = "
        <h3>Account Approved</h3>
        <p>Hello <b>{$tempUser['Username']}</b>,</p>
        <p>Your account has been approved.</p>
        <p><b>User ID:</b> {$perm_id}</p>
        <p>You can now login.</p>
        <br>
        <p>Regards,<br>Semicon Society</p>
    ";

    $mail->send();
} catch (Exception $e) {
    // do not rollback approval if mail fails
    error_log("Mail error: {$mail->ErrorInfo}");
}

/* =====================
   REDIRECT
===================== */
header("Location: approvals.php");
exit;
