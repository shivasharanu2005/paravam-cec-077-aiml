<?php
$conn = mysqli_connect("localhost", "root", "", "online_voting");

if (!$conn) {
    die("Database connection failed");
}
session_start();
?>
