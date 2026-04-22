<?php
$localhost = "localhost";
$root = "root";
$password = "";
$database = "CMS";
$conn = mysqli_connect("$localhost", "$root", "$password", "$database"); 
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>