<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "rapido";

$connexion = mysqli_connect($host, $username, $password, $database);

if (!$connexion) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
