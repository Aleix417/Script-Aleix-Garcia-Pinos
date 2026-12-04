<?php
$servername = "localhost";
$username   = "root";
$password   = "";        // buida a Laragon per defecte
$dbname     = "database_projecte_final";

$conn = new mysqli($servername, $username, $password, $dbname);

// Mirar la connexió
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>