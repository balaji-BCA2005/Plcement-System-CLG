<?php
// config/db.php
$host = "sql310.infinityfree.com";
$user = "if0_41305889";
$pass = "YaVYBL5StYdUxGq";
$dbname = "if0_41305889_dccllatur";

$conn = new mysqli($host, $user, $pass, $dbname); 

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>