<?php
require_once 'db_connect.php';

// Récupération dynamique des interprètes enregistrés en base de données
$sql = "SELECT * FROM interpretes ORDER BY statut ASC, nom ASC";
$resultat = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>JàppaleMaSigne — Assistance d'urgence en Langue des Signes</title>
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
        <div class="brand-tagline">Assistance d'urgence en Langue des Signes</div>
      </div>
    </div>
    <a class="btn-interpreter-space" href="interprete.php">
      Espace Interprète
      <span aria-hidden="true">→</span>
    </a>
  </div>
</header>

<div class="instruction-banner">
  <div class="card-instruction">
    <div class="icon-pulse" aria-hidden="true">!</div>
    <p>Besoin d'un interprète en urgence ? Sélectionnez un interprète disponible et lancez la visio.</p>
  </div>
</div>

<main>
  <h2 class="section-title">Interprètes</h2>

  <div class="interpreters-grid" id="interpretersGrid">
    <?php if ($resultat && $resultat->num_rows > 0): ?>
      <?php while ($row = $resultat->fetch_assoc()): ?>
        <?php 
          $nomComplet = htmlspecialchars($row['prenom'] . ' ' . $row['nom']);
          $isAvailable = ($row['statut'] === 'disponible');
        ?>
        <article class="interpreter-card">
          <div class="card-top">
            <div class="avatar"><?php echo htmlspecialchars($row['initiales']); ?></div>
            <div>
              <div class="card-name"><?php echo $nomComplet; ?></div>
              <?php if ($isAvailable): ?>
                <span class="status-pill available"><span class="dot"></span>Disponible</span>
              <?php else: ?>
                <span class="status-pill busy"><span class="dot"></span>Occupé</span>
              <?php endif; ?>
            </div>
          </div>
          <span class="badge-specialty"><?php echo htmlspecialchars($row['specialite']); ?></span>
          <div class="card-contact">
            <span>📞 <?php echo htmlspecialchars($row['telephone']); ?></span>
            <span>✉️ <?php echo htmlspecialchars($row['email']); ?></span>
          </div>
          <button 
            class="btn-call" 
            data-name="<?php echo $nomComplet; ?>" 
            data-initials="<?php echo htmlspecialchars($row['initiales']); ?>" 
            data-available="<?php echo $isAvailable ? 'true' : 'false'; ?>"
            <?php echo !$isAvailable ? 'disabled' : ''; ?>
          >
            🎥 Lancer la visio
          </button>
        </article>
      <?php endwhile; ?>
    <?php else: ?>
      <p>Aucun interprète enregistré dans la base de données.</p>
    <?php endif; ?>
  </div>
</main>

<footer class="site-footer">
  JàppaleMaSigne — Plateforme d'assistance d'urgence en Langue des Signes.
</footer>

<!-- Modale Visio -->
<div class="video-modal-overlay" id="videoModal" role="dialog" aria-modal="true" aria-labelledby="videoModalTitle">
  <div class="video-modal">
    <div class="video-modal-header">
      <span class="visually-hidden" id="videoModalTitle">Appel vidéo en cours</span>
      <div class="call-status"><span class="dot" aria-hidden="true"></span> Appel en cours…</div>
      <button class="video-modal-close" id="closeModalBtn" aria-label="Fermer l'appel">✕</button>
    </div>
    <div class="video-stage">
      <div class="stage-avatar" id="stageAvatar">--</div>
      <div class="stage-name" id="stageName">Interprète</div>
      <div class="stage-caption">Connexion vidéo simulée — Langue des Signes</div>
      <div class="self-view">Votre caméra</div>
    </div>
    <div class="video-controls">
      <button class="control-btn" id="micBtn" aria-pressed="false" aria-label="Couper le micro">🎤</button>
      <button class="control-btn" id="camBtn" aria-pressed="false" aria-label="Couper la caméra">📷</button>
      <button class="control-btn hangup" id="hangupBtn" aria-label="Raccrocher">📞</button>
    </div>
  </div>
</div>

<script>
  const modal = document.getElementById('videoModal');
  const stageAvatar = document.getElementById('stageAvatar');
  const stageName = document.getElementById('stageName');
  const closeModalBtn = document.getElementById('closeModalBtn');
  const hangupBtn = document.getElementById('hangupBtn');
  const micBtn = document.getElementById('micBtn');
  const camBtn = document.getElementById('camBtn');

  document.querySelectorAll('.btn-call').forEach(btn => {
    btn.addEventListener('click', () => {
      if (btn.dataset.available !== 'true') return;
      stageAvatar.textContent = btn.dataset.initials;
      stageName.textContent = btn.dataset.name;
      modal.classList.add('open');
    });
  });

  function closeModal() {
    modal.classList.remove('open');
  }

  closeModalBtn.addEventListener('click', closeModal);
  hangupBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
  });

  micBtn.addEventListener('click', () => {
    const isOff = micBtn.classList.toggle('is-off');
    micBtn.setAttribute('aria-pressed', isOff);
    micBtn.textContent = isOff ? '🔇' : '🎤';
  });

  camBtn.addEventListener('click', () => {
    const isOff = camBtn.classList.toggle('is-off');
    camBtn.setAttribute('aria-pressed', isOff);
    camBtn.textContent = isOff ? '🚫' : '📷';
  });
</script>

</body>
</html>