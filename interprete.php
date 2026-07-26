<?php
session_start();
require_once 'db_connect.php';

$erreur = "";
$succes = "";

// 1. Traitement de la connexion
if (isset($_POST['se_connecter'])) {
    $identifiant = trim($_POST['username']);
    $mdp = $_POST['password'];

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

// 3. Traitement de la mise à jour du lien de visio personnel
if (isset($_POST['mettre_a_jour_lien']) && isset($_SESSION['interprete_id'])) {
    $nouveau_lien = trim($_POST['lien_visio']);
    $id = $_SESSION['interprete_id'];

    $stmt = $conn->prepare("UPDATE interpretes SET lien_visio = ? WHERE id = ?");
    $stmt->bind_param("si", $nouveau_lien, $id);
    if ($stmt->execute()) {
        $succes = "Votre lien de visioconférence a été mis à jour avec succès !";
    } else {
        $erreur = "Erreur lors de la mise à jour du lien.";
    }
    $stmt->close();
}

// 4. Traitement de la déconnexion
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
<title>Espace Interprète — InterpretSign</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@700;800&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css" />
<style>
  .input-group { margin-bottom: 1rem; text-align: left; }
  .input-group label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem; color: #334155; }
  .input-group input { width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; box-sizing: border-box; }
  .btn-save { background: #0F6E56; color: white; border: none; padding: 0.75rem 1rem; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; font-size: 0.95rem; }
  .btn-save:hover { background: #085041; }
  .alert-success { background: #ecfdf5; color: #065f46; padding: 10px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 1rem; text-align: center; font-weight: 600; }
  .alert-error { background: #fef2f2; color: #991b1b; padding: 10px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 1rem; text-align: center; font-weight: 600; }
</style>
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
        <div class="brand-name">InterpretSign</div>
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
        <div class="alert-error"><?php echo $erreur; ?></div>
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
  <!-- Tableau de bord -->
  <div class="dashboard-wrapper" id="dashboardScreen">
    <div class="dashboard-card" style="max-width: 500px;">
      <h1 class="dashboard-greeting" id="greetingText">
        Bonjour, <?php echo htmlspecialchars($user_connecte['prenom'] . ' ' . $user_connecte['nom']); ?>
      </h1>
      <p class="dashboard-sub">Gérez votre statut et configurez votre lien de visioconférence.</p>

      <?php if (!empty($succes)): ?>
        <div class="alert-success"><?php echo $succes; ?></div>
      <?php endif; ?>
      <?php if (!empty($erreur)): ?>
        <div class="alert-error"><?php echo $erreur; ?></div>
      <?php endif; ?>

      <!-- 1. Gestion du Statut -->
      <div class="status-display" style="margin-top: 1rem;">
        <div class="current-status-label">Statut actuel</div>
        <?php if ($user_connecte['statut'] === 'disponible'): ?>
          <span class="status-pill available" id="currentStatusPill"><span class="dot"></span>Disponible</span>
        <?php else: ?>
          <span class="status-pill busy" id="currentStatusPill"><span class="dot"></span>Occupé</span>
        <?php endif; ?>
      </div>

      <form method="POST" style="margin-bottom: 1.5rem;">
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

      <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 1.5rem 0;">

      <!-- 2. Formulaire de configuration du lien de visio personnel -->
      <form method="POST" class="input-group">
        <label for="lien_visio">Mon lien de visio personnel (Google Meet, Zoom...)</label>
        <div style="display: flex; gap: 8px;">
          <input type="url" id="lien_visio" name="lien_visio" placeholder="https://meet.google.com/abc-defg-hij" value="<?php echo htmlspecialchars($user_connecte['lien_visio'] ?? ''); ?>" required />
        </div>
        <button type="submit" name="mettre_a_jour_lien" class="btn-save" style="margin-top: 10px;">💾 Enregistrer mon lien</button>
      </form>

      <!-- 3. Bouton pour tester/ouvrir sa salle directement -->
      <?php if (!empty($user_connecte['lien_visio'])): ?>
        <a href="<?php echo htmlspecialchars($user_connecte['lien_visio']); ?>" target="_blank" class="btn-primary" style="background: #0284c7; width: 100%; display: block; text-align: center; text-decoration: none; margin-top: 1rem; padding: 0.85rem; font-size: 1rem; box-sizing: border-box;">
          🎥 Ouvrir ma salle de visio
        </a>
      <?php endif; ?>

      <div style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem; align-items: center;">
        <a class="btn-back-home" href="index.php">← Retour à l'accueil</a>
        <a href="interprete.php?deconnexion=1" style="color: #64748b; font-size: 0.85rem; text-decoration: underline;">Se déconnecter</a>
      </div>
    </div>
  </div>
<?php endif; ?>

<footer class="site-footer">
  InterpretSign — Plateforme d'assistance d'urgence en Langue des Signes.
</footer>

</body>
</html>