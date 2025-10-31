<?php
$conn = mysqli_connect("localhost", "root", "", "faculty");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
