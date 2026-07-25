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
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Espace Interprète — JàppaleMaSigne</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@700;800&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css" />
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <div class="brand">
      <div class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M7 11V7a3 3 0 0 1 6 0v6" />
          <path d="M13 11V9a2 2 0 0 1 4 0v5a5 5 0 0 1-5 5h-1a6 6 0 0 1-5-3l-2.2-3.7a1.4 1.4 0 0 1 2.2-1.7L7 12" />
        </svg>
      </div>
      <div class="brand-text">
        <div class="brand-name">JàppaleMaSigne</div>
        <div class="brand-tagline">Espace Interprète</div>
      </div>
    </div>
  </div>
</header>

<?php if (!$user_connecte): ?>
  <!-- Écran de connexion -->
  <div class="login-wrapper" id="loginScreen">
    <div class="login-card">
      <h1>Connexion interprète</h1>
      <p class="login-sub">Connectez-vous pour gérer votre disponibilité.</p>

      <?php if (!empty($erreur)): ?>
        <p style="color: #e11d48; font-size: 0.875rem; font-weight: 600; margin-bottom: 1rem; text-align: center;">
          <?php echo $erreur; ?>
        </p>
      <?php endif; ?>

      <form method="POST" id="loginForm">
        <div class="form-field">
          <label for="username">Identifiant</label>
          <input type="text" id="username" name="username" placeholder="ex. khady.sarr" required />
        </div>
        <div class="form-field">
          <label for="password">Mot de passe</label>
          <input type="password" id="password" name="password" placeholder="••••••••" required />
        </div>
        <button type="submit" name="se_connecter" class="btn-primary">Se connecter</button>
      </form>

      <p class="login-hint">Accès réservé aux interprètes enregistrés par l'administration.</p>
    </div>
  </div>
<?php else: ?>
  <!-- Tableau de bord (affiché après connexion) -->
  <div class="dashboard-wrapper" id="dashboardScreen">
    <div class="dashboard-card">
      <h1 class="dashboard-greeting" id="greetingText">
        Bonjour, <?php echo htmlspecialchars($user_connecte['prenom'] . ' ' . $user_connecte['nom']); ?>
      </h1>
      <p class="dashboard-sub">Gérez votre statut de disponibilité en un clic.</p>

      <div class="status-display">
        <div class="current-status-label">Statut actuel</div>
        <?php if ($user_connecte['statut'] === 'disponible'): ?>
          <span class="status-pill available" id="currentStatusPill">
            <span class="dot"></span>Disponible
          </span>
        <?php else: ?>
          <span class="status-pill busy" id="currentStatusPill">
            <span class="dot"></span>Occupé
          </span>
        <?php endif; ?>
      </div>

      <!-- Formulaire pour basculer le statut en BDD -->
      <form method="POST">
        <?php if ($user_connecte['statut'] === 'disponible'): ?>
          <input type="hidden" name="nouveau_statut" value="occupe">
          <button type="submit" name="changer_statut" class="status-switch set-busy" id="statusSwitchBtn">
            <span class="switch-track"><span class="switch-knob"></span></span>
            <span id="switchLabel">Passer en Occupé</span>
          </button>
        <?php else: ?>
          <input type="hidden" name="nouveau_statut" value="disponible">
          <button type="submit" name="changer_statut" class="status-switch set-available" id="statusSwitchBtn">
            <span class="switch-track"><span class="switch-knob"></span></span>
            <span id="switchLabel">Passer en Disponible</span>
          </button>
        <?php endif; ?>
      </form>

      <div style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem; align-items: center;">
        <a class="btn-back-home" href="index.php">← Retour à l'accueil</a>
        <a href="interprete.php?deconnexion=1" style="color: #64748b; font-size: 0.85rem; text-decoration: underline;">Se déconnecter</a>
      </div>
    </div>
  </div>
<?php endif; ?>

<footer class="site-footer">
  JàppaleMaSigne — Plateforme d'assistance d'urgence en Langue des Signes.
</footer>

</body>
</html>