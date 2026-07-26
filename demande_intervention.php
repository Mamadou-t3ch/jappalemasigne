<?php
require_once 'db_connect.php';

// 1. Récupérer l'ID de l'interprète depuis l'URL (ex: demande_intervention.php?id=1)
$idInterprete = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 2. Interroger la base de données pour récupérer les détails de cet interprète précis
$sql = "SELECT * FROM interpretes WHERE id = $idInterprete";
$resultat = $conn->query($sql);

if ($resultat && $resultat->num_rows > 0) {
    $interprete = $resultat->fetch_assoc();
} else {
    // Si l'interprète n'existe pas, on redirige vers l'accueil
    header("Location: index.php");
    exit();
}

$messageEnvoye = false;
$erreur = "";

// 3. Traitement du formulaire et envoi direct de l'e-mail
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomExpediteur = trim($_POST['nom']);
    $emailExpediteur = trim($_POST['email']);
    $messageContenu = trim($_POST['message']);

    if (!empty($nomExpediteur) && !empty($emailExpediteur) && !empty($messageContenu)) {
        
        // Vérification basique que l'e-mail est valide
        if (filter_var($emailExpediteur, FILTER_VALIDATE_EMAIL)) {
            
            $destinataire = $interprete['email']; // L'email de l'interprète stocké en base de données
            $sujet = "Nouveau message de $nomExpediteur via InterpretSign";
            
            $corpsMessage = "Vous avez reçu un nouveau message depuis votre profil InterpretSign :\n\n";
            $corpsMessage .= "Nom de l'expéditeur : $nomExpediteur\n";
            $corpsMessage .= "E-mail de contact : $emailExpediteur\n\n";
            $corpsMessage .= "Message :\n$messageContenu\n";

            // En-têtes pour l'envoi
            $headers = "From: no-reply@mamadou.alwaysdata.net\r\n";
            $headers .= "Reply-To: $emailExpediteur\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

            // Envoi réel de l'e-mail via le serveur Alwaysdata
            if (mail($destinataire, $sujet, $corpsMessage, $headers)) {
                $messageEnvoye = true;
            } else {
                $erreur = "L'envoi du message a échoué. Veuillez réessayer plus tard.";
            }

        } else {
            $erreur = "Veuillez entrer une adresse e-mail valide.";
        }

    } else {
        $erreur = "Veuillez remplir tous les champs du formulaire.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contacter <?php echo htmlspecialchars($interprete['prenom'] . ' ' . $interprete['nom']); ?> — InterpretSign</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --teal-dark: #085041;
    --teal-base: #1D9E75;
    --teal-pale: #E1F5EE;
    --text-dark: #1a1a1a;
    --text-mid: #444441;
    --border: rgba(0,0,0,0.08);
    --white: #ffffff;
    --bg-soft: #f7faf9;
  }
  body { font-family: 'Inter', sans-serif; background: var(--bg-soft); color: var(--text-dark); line-height: 1.6; padding: 40px 20px; }
  .container { max-width: 600px; margin: 0 auto; background: var(--white); border-radius: 16px; border: 1px solid var(--border); padding: 40px; box-shadow: 0 8px 32px rgba(0,0,0,0.05); }
  h1 { font-family: 'Playfair Display', serif; font-size: 26px; color: var(--teal-dark); margin-bottom: 8px; }
  p.sub { font-size: 14px; color: var(--text-mid); margin-bottom: 24px; }
  .interprete-info { display: flex; align-items: center; gap: 14px; background: var(--teal-pale); padding: 16px; border-radius: 12px; margin-bottom: 24px; }
  .avatar { width: 48px; height: 48px; border-radius: 50%; background: var(--teal-base); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; }
  .form-group { margin-bottom: 20px; }
  label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
  input[type="text"], input[type="email"], textarea { width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px; font-family: inherit; }
  textarea { resize: vertical; height: 120px; }
  button { background: var(--teal-base); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 700; font-size: 15px; cursor: pointer; width: 100%; transition: background 0.2s; }
  button:hover { background: var(--teal-dark); }
  .alert-success { background: #d1e7dd; color: #0f5132; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
  .alert-error { background: #f8d7da; color: #842029; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
  .back-link { display: inline-block; margin-top: 20px; font-size: 14px; color: var(--teal-base); text-decoration: none; font-weight: 600; }
  .back-link:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="container">
    <h1>Envoyer un message</h1>
    <p class="sub">Remplissez ce formulaire pour envoyer un e-mail directement à cet interprète.</p>

    <div class="interprete-info">
        <div class="avatar"><?php echo htmlspecialchars($interprete['initiales']); ?></div>
        <div>
            <strong><?php echo htmlspecialchars($interprete['prenom'] . ' ' . $interprete['nom']); ?></strong><br>
            <span style="font-size: 13px; color: var(--text-mid);"><?php echo htmlspecialchars($interprete['specialite']); ?></span>
        </div>
    </div>

    <?php if ($messageEnvoye): ?>
        <div class="alert-success">
            ✅ Votre message a bien été envoyé à l'adresse e-mail de <?php echo htmlspecialchars($interprete['prenom']); ?> ! Il vous répondra directement.
        </div>
    <?php else: ?>
        <?php if (!empty($erreur)): ?>
            <div class="alert-error"><?php echo $erreur; ?></div>
        <?php endif; ?>

        <!-- Correction faite ici : action="" pour pointer vers la page actuelle sans erreur -->
        <form action="demande_intervention.php?id=<?php echo $idInterprete; ?>" method="POST">
            <div class="form-group">
                <label for="nom">Votre Nom complet</label>
                <input type="text" id="nom" name="nom" required placeholder="Ex: Aminata Diallo">
            </div>
            <div class="form-group">
                <label for="email">Votre Adresse E-mail</label>
                <input type="email" id="email" name="email" required placeholder="Ex: aminata@gmail.com">
            </div>
            <div class="form-group">
                <label for="message">Votre Message</label>
                <textarea id="message" name="message" required placeholder="Précisez votre demande d'interprétation..."></textarea>
            </div>
            <button type="submit">Envoyer le message</button>
        </form>
    <?php endif; ?>

    <a href="index.php#urgence" class="back-link">← Retour à l'accueil</a>
</div>

</body>
</html>