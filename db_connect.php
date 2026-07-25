<?php
$host = "mysql-mamadou.alwaysdata.net";
$user = "mamadou";
$password = "Modou1511."; // Laisse vide sous WAMP / XAMPP par défaut
$dbname = "mamadou_jappalemasigne";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>