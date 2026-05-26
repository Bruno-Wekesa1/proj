<?php
$host     = "localhost";
$username = "root";
$password = " ";
$dbname   = "asset_tracer";
$conn = mysqli_connect($host, $username, $password, $dbname);
if (!$conn) {
    die("connection failed:" . mysqli_connect_error());
}
?>