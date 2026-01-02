<?php
include '../includes/auth_check.php';

if ($_SESSION['Rights'] !== 'MEMBER') {
    header("Location: ../Login/dashboard/member.php");
    exit();
}
?>
