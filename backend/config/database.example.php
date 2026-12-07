<?php
// Database connection
$con = mysqli_connect("localhost","root","","mynotes");

// Check connection
if (!$con) {
    die("Database connection failed.");
}
?>
