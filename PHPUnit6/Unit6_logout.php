<?php
/*Get the database methods and connect.*/
include 'Unit6_database.php';
$conn = getConnection();

if (session_status() <> PHP_SESSION_ACTIVE) session_start();
session_unset();
session_destroy();
header("Location: /PHPUnit6/Unit6_index.php");
?>