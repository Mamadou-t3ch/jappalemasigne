<?php
session_start();
require_once 'db_connect.php';

$erreur = "";

// 1. Traitement de la connexion
if (isset($_POST['se_connecter'])) {
    $identifiant = trim($_POST['username']);
    $mdp = $_POST['password'];

    // Requête préparée pour sécuriser l'accès
    $stmt = $conn->prepare("SELECT * FROM interpretes WHERE identifiant = ? OR email = ?");
    $stmt->bind_param("ss", $identifiant, $identifiant);
    $stmt->execute();
    $resultat = $stmt->get_result();

    if ($user = $resultat->fetch_assoc()) {
        if ($mdp === $user['mot_de_passe'] || password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['interprete_id'] = $user['id'];
        } else {
            $erreur = "Mot de passe incorrect.";
        }
    } else {
        $erreur = "Identifiant inconnu. Contactez l'administrateur.";
    }
    $stmt->close();
}

// 2. Traitement du changement de statut (Disponible / Occupé)
if (isset($_POST['changer_statut']) && isset($_SESSION['interprete_id'])) {
    $nouveau_statut = $_POST['nouveau_statut'];
    $id = $_SESSION['interprete_id'];

    $stmt = $conn->prepare("UPDATE interpretes SET statut = ? WHERE id = ?");
    $stmt->bind_param("si", $nouveau_statut, $id);
    $stmt->execute();
    $stmt->close();
}

// 3. Traitement de la déconnexion
if (isset($_GET['deconnexion'])) {
    session_destroy();
    header("Location: interprete.php");
    exit();
}

// Récupération des données de l'interprète connecté
$user_connecte = null;
if (isset($_SESSION['interprete_id'])) {
    $stmt = $conn->prepare("SELECT * FROM interpretes WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['interprete_id']);
    $stmt->execute();
    $user_connecte = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
