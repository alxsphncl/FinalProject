<?php
$servername = "localhost";
$username = "root"; // default in XAMPP
$password = ""; // leave blank unless you set one
$dbname = "econnect";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
