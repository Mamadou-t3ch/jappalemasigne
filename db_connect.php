<?php
$host = "localhost";
$user = "root";
$password = ""; // Laisse vide sous WAMP / XAMPP par défaut
$dbname = "jappalemasigne";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>