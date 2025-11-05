<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';

$e_payroll_no = $_GET['id'];
mysqli_query($conn,"DELETE FROM `users` WHERE `id` = '$e_payroll_no' ");
echo (mysqli_affected_rows($conn)) ? "Employee deleted.<br /> " : "<br /> ";
?>

<a href='index.php'>Back To Employees</a>