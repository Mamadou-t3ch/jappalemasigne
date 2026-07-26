<?php
require_once 'db_connect.php';

// Récupération dynamique des interprètes enregistrés en base de données
$sql = "SELECT * FROM interpretes ORDER BY statut ASC, nom ASC";
$resultat = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>InterpretSign — Assistance & Interprétation en Langue des Signes</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --teal-dark: #085041;
    --teal-mid: #0F6E56;
    --teal-base: #1D9E75;
    --teal-light: #5DCAA5;
    --teal-pale: #E1F5EE;
    --coral: #D85A30;
    --coral-pale: #FAECE7;
    --amber: #BA7517;
    --amber-pale: #FAEEDA;
    --text-dark: #1a1a1a;
    --text-mid: #444441;
    --text-light: #888780;
    --border: rgba(0,0,0,0.08);
    --white: #ffffff;
    --bg-soft: #f7faf9;
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: 'Inter', sans-serif;
    color: var(--text-dark);
    background: var(--white);
    line-height: 1.6;
    font-size: 16px;
  }

  /* NAV */
  nav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    background: rgba(255,255,255,0.96);
    backdrop-filter: blur(8px);
    border-bottom: 1px solid var(--border);
    padding: 0 5%;
    display: flex; align-items: center; justify-content: space-between;
    height: 68px;
  }
  .nav-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    font-size: 22px;
    color: var(--teal-dark);
    text-decoration: none;
  }
  .nav-logo img {
    height: 42px;
    width: auto;
    object-fit: contain;
  }
  .nav-logo span { color: var(--teal-base); }

  .nav-links { display: flex; gap: 32px; list-style: none; }
  .nav-links a {
    font-size: 14px; font-weight: 500; color: var(--text-mid);
    text-decoration: none; transition: color 0.2s;
  }
  .nav-links a:hover { color: var(--teal-base); }
  .nav-cta {
    background: var(--teal-base); color: white;
    padding: 10px 22px; border-radius: 6px;
    font-size: 14px; font-weight: 600;
    text-decoration: none; transition: background 0.2s;
    white-space: nowrap;
  }
  .nav-cta:hover { background: var(--teal-mid); }

  /* HERO */
  .hero {
    min-height: 100vh;
    display: flex; align-items: center;
    padding: 120px 5% 80px;
    background: linear-gradient(135deg, #04342C 0%, #0F6E56 50%, #1D9E75 100%);
    position: relative; overflow: hidden;
  }
  .hero::before {
    content: '';
    position: absolute; top: -20%; right: -10%;
    width: 600px; height: 600px; border-radius: 50%;
    background: rgba(255,255,255,0.04);
  }
  .hero::after {
    content: '';
    position: absolute; bottom: -15%; left: -5%;
    width: 400px; height: 400px; border-radius: 50%;
    background: rgba(255,255,255,0.03);
  }
  .hero-content { max-width: 1200px; margin: 0 auto; width: 100%; display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center; }
  .hero-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    padding: 6px 16px; border-radius: 20px;
    font-size: 13px; color: rgba(255,255,255,0.9);
    margin-bottom: 28px; width: fit-content;
  }
  .hero-badge span { width: 6px; height: 6px; border-radius: 50%; background: #5DCAA5; display: inline-block; animation: pulse 2s infinite; }
  @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(36px, 5vw, 62px);
    font-weight: 700;
    color: white;
    line-height: 1.15;
    margin-bottom: 24px;
  }
  .hero h1 em { font-style: normal; color: #5DCAA5; }
  .hero p {
    font-size: 18px; color: rgba(255,255,255,0.8);
    line-height: 1.75; margin-bottom: 40px;
    max-width: 480px;
  }
  .hero-actions { display: flex; gap: 16px; flex-wrap: wrap; }
  .btn-primary {
    background: white; color: var(--teal-dark);
    padding: 14px 28px; border-radius: 8px;
    font-weight: 700; font-size: 15px;
    text-decoration: none; transition: transform 0.2s, box-shadow 0.2s;
    display: inline-block;
  }
  .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.2); }
  .btn-secondary {
    border: 2px solid rgba(255,255,255,0.5); color: white;
    padding: 14px 28px; border-radius: 8px;
    font-weight: 600; font-size: 15px;
    text-decoration: none; transition: border-color 0.2s, background 0.2s;
    display: inline-block;
  }
  .btn-secondary:hover { border-color: white; background: rgba(255,255,255,0.1); }

  /* HERO VISUAL */
  .hero-visual {
    display: flex; flex-direction: column; gap: 16px;
    position: relative; z-index: 1;
  }
  .stat-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .stat-card {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 12px; padding: 20px 24px;
    backdrop-filter: blur(4px);
  }
  .stat-num { font-size: 32px; font-weight: 700; color: white; }
  .stat-label { font-size: 13px; color: rgba(255,255,255,0.7); margin-top: 2px; }

  /* SECTIONS */
  section { padding: 100px 5%; }
  .container { max-width: 1200px; margin: 0 auto; }
  .section-label {
    font-size: 12px; font-weight: 700; letter-spacing: 0.12em;
    text-transform: uppercase; color: var(--teal-base);
    margin-bottom: 14px;
  }
  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(28px, 4vw, 44px);
    font-weight: 700; color: var(--text-dark);
    line-height: 1.2; margin-bottom: 20px;
  }
  .section-subtitle {
    font-size: 18px; color: var(--text-mid);
    max-width: 600px; line-height: 1.7;
  }

  /* INTERPRÈTES D'URGENCE (PHP DYNAMIQUE) */
  #urgence { background: var(--white); border-bottom: 1px solid var(--border); }
  .interpreters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 24px;
    margin-top: 40px;
  }
  .interpreter-card {
    background: var(--white);
    border-radius: 16px;
    padding: 24px;
    border: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    gap: 16px;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .interpreter-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  }
  .card-top { display: flex; align-items: center; gap: 14px; }
  .avatar {
    width: 56px; height: 56px; border-radius: 50%;
    background: var(--teal-pale); color: var(--teal-dark);
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 1.1rem; flex-shrink: 0;
  }
  .card-name { font-size: 1.1rem; font-weight: 700; color: var(--text-dark); }
  .status-pill {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 0.8rem; font-weight: 600; padding: 4px 10px;
    border-radius: 20px; margin-top: 4px;
  }
  .status-pill .dot { width: 8px; height: 8px; border-radius: 50%; }
  .status-pill.available { background: var(--teal-pale); color: var(--teal-mid); }
  .status-pill.available .dot { background: var(--teal-base); }
  .status-pill.busy { background: var(--coral-pale); color: var(--coral); }
  .status-pill.busy .dot { background: var(--coral); }

  .badge-specialty {
    display: inline-block; background: var(--bg-soft); border: 1px solid var(--border);
    color: var(--text-mid); font-size: 0.8rem; font-weight: 600;
    padding: 4px 12px; border-radius: 20px; width: fit-content;
  }
  .card-contact { font-size: 0.9rem; color: var(--text-mid); display: flex; flex-direction: column; gap: 6px; }
  
  .btn-call {
    margin-top: auto; border: none; border-radius: 8px; padding: 14px;
    font-size: 0.95rem; font-weight: 700; color: var(--white);
    background: var(--teal-base); cursor: pointer; transition: background 0.2s;
    text-align: center; text-decoration: none; display: block;
  }
  .btn-call:hover { background: var(--teal-mid); }
  
  .btn-mail {
    border: 1px solid var(--teal-base); border-radius: 8px; padding: 12px;
    font-size: 0.9rem; font-weight: 600; color: var(--teal-dark);
    background: var(--teal-pale); cursor: pointer; transition: background 0.2s;
    text-align: center; text-decoration: none; display: block;
  }
  .btn-mail:hover { background: var(--teal-light); color: white; }

  /* PROBLEM */
  #probleme { background: var(--bg-soft); }
  .problem-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
  .problem-list { list-style: none; margin-top: 40px; display: flex; flex-direction: column; gap: 24px; }
  .problem-item { display: flex; gap: 20px; align-items: flex-start; }
  .problem-icon {
    width: 48px; height: 48px; border-radius: 12px;
    background: var(--coral-pale);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }
  .problem-icon svg { width: 22px; height: 22px; fill: var(--coral); }
  .problem-text h4 { font-weight: 600; font-size: 16px; margin-bottom: 6px; }
  .problem-text p { font-size: 14px; color: var(--text-mid); line-height: 1.6; }
  .stat-highlight {
    background: var(--teal-dark);
    border-radius: 20px; padding: 40px;
    color: white;
  }
  .stat-big { font-family: 'Playfair Display', serif; font-size: 72px; font-weight: 700; color: var(--teal-light); line-height: 1; }
  .stat-desc { font-size: 16px; color: rgba(255,255,255,0.8); margin-top: 12px; line-height: 1.6; }
  .stat-source { font-size: 12px; color: rgba(255,255,255,0.5); margin-top: 16px; }
  .stat-divider { border: none; border-top: 1px solid rgba(255,255,255,0.15); margin: 28px 0; }
  .mini-stat { display: flex; gap: 16px; align-items: center; }
  .mini-stat-num { font-size: 32px; font-weight: 700; color: var(--teal-light); }
  .mini-stat-label { font-size: 14px; color: rgba(255,255,255,0.75); }

  /* SOLUTION */
  .solution-header { text-align: center; margin-bottom: 64px; }
  .solution-header .section-subtitle { margin: 0 auto; }
  .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
  .feature-card {
    border: 1px solid var(--border);
    border-radius: 16px; padding: 32px 28px;
    transition: box-shadow 0.2s, transform 0.2s;
  }
  .feature-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,0.08); transform: translateY(-4px); }
  .feature-icon {
    width: 56px; height: 56px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 24px;
  }
  .feature-icon svg { width: 26px; height: 26px; }
  .feature-card h3 { font-size: 18px; font-weight: 600; margin-bottom: 12px; }
  .feature-card p { font-size: 14px; color: var(--text-mid); line-height: 1.65; }
  .icon-teal { background: var(--teal-pale); }
  .icon-teal svg { fill: var(--teal-base); }
  .icon-coral { background: var(--coral-pale); }
  .icon-coral svg { fill: var(--coral); }
  .icon-amber { background: var(--amber-pale); }
  .icon-amber svg { fill: var(--amber); }

  /* HOW IT WORKS */
  #fonctionnement { background: var(--bg-soft); }
  .steps-grid { 
    display: grid; 
    grid-template-columns: repeat(3, 1fr); 
    gap: 32px; 
    margin-top: 50px; 
  }
  .step-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 32px 24px;
    position: relative;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }
  .step-badge {
    background: var(--teal-pale);
    color: var(--teal-dark);
    font-size: 14px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 20px;
    margin-bottom: 16px;
  }
  .step-card h4 { font-size: 18px; font-weight: 700; margin-bottom: 12px; color: var(--text-dark); }
  .step-card p { font-size: 14px; color: var(--text-mid); line-height: 1.6; }

  .option-box {
    background: #ffffff;
    border: 2px dashed var(--teal-light);
    border-radius: 12px;
    padding: 16px;
    margin-top: 16px;
    width: 100%;
  }
  .option-box h5 {
    font-size: 14px;
    font-weight: 700;
    color: var(--teal-dark);
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  /* IMPACT */
  .impact-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 32px; margin-top: 60px; }
  .impact-card {
    padding: 36px 32px;
    border-radius: 16px;
    border: 1px solid var(--border);
  }
  .impact-card h3 { font-size: 20px; font-weight: 700; margin-bottom: 12px; }
  .impact-card p { font-size: 14px; color: var(--text-mid); line-height: 1.7; }
  .impact-tag {
    display: inline-block;
    background: var(--teal-pale); color: var(--teal-dark);
    font-size: 11px; font-weight: 700; letter-spacing: 0.05em;
    padding: 4px 10px; border-radius: 4px; margin-bottom: 12px;
  }

  /* EQUIPE */
  #equipe { background: var(--bg-soft); }
  .team-card {
    background: white; border: 1px solid var(--border);
    border-radius: 20px; padding: 48px;
    display: grid; grid-template-columns: auto 1fr; gap: 48px; align-items: center;
    max-width: 800px; margin: 60px auto 0;
  }
  .team-avatar {
    width: 140px; 
    height: 180px; 
    border-radius: 12px; 
    object-fit: contain; 
    background: var(--bg-soft); 
    border: 2px solid var(--teal-base);
    flex-shrink: 0;
  }
  .team-name { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; margin-bottom: 6px; }
  .team-role { font-size: 15px; color: var(--teal-base); font-weight: 600; margin-bottom: 20px; }
  .team-bio { font-size: 15px; color: var(--text-mid); line-height: 1.75; }
  .team-skills { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px; }
  .skill-tag {
    background: var(--bg-soft); border: 1px solid var(--border);
    padding: 6px 14px; border-radius: 20px;
    font-size: 13px; color: var(--text-mid); font-weight: 500;
  }

  /* CTA */
  #contact {
    background: linear-gradient(135deg, #04342C 0%, #1D9E75 100%);
    text-align: center;
  }
  #contact .section-label { color: var(--teal-light); }
  #contact .section-title { color: white; }
  #contact p { font-size: 18px; color: rgba(255,255,255,0.8); max-width: 560px; margin: 20px auto 48px; line-height: 1.7; }
  .cta-actions { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }

  /* FOOTER */
  footer {
    background: var(--text-dark); color: rgba(255,255,255,0.6);
    padding: 48px 5%; text-align: center;
  }
  .footer-logo { font-weight: 700; font-size: 22px; color: white; margin-bottom: 12px; font-family: 'Playfair Display', serif; }
  .footer-logo span { color: var(--teal-light); }
  .footer-sub { font-size: 14px; }

  /* RESPONSIVE */
  @media (max-width: 900px) {
    .hero-content { grid-template-columns: 1fr; gap: 48px; }
    .hero-visual { display: none; }
    .problem-grid { grid-template-columns: 1fr; }
    .features-grid { grid-template-columns: 1fr; }
    .steps-grid { grid-template-columns: 1fr; gap: 24px; }
    .impact-grid { grid-template-columns: 1fr; }
    .team-card { grid-template-columns: 1fr; text-align: center; }
    .nav-links { display: none; }
  }
  @media (max-width: 600px) {
    section { padding: 60px 5%; }
  }
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a href="#" class="nav-logo">
    <img src="LogoInterpretSign.png" alt="Logo InterpretSign">
    <span>Interpret<span>Sign</span></span>
  </a>
  <ul class="nav-links">
    <li><a href="#urgence">Appel d'Urgence</a></li>
    <li><a href="#probleme">Le Problème</a></li>
    <li><a href="#solution">Solution</a></li>
    <li><a href="#fonctionnement">Comment ça marche</a></li>
    <li><a href="#impact">Impact</a></li>
    <li><a href="#equipe">À propos</a></li>
  </ul>
  <a href="interprete.php" class="nav-cta">Espace Interprète</a>
</nav>

<!-- HERO -->
<section class="hero" id="accueil">
  <div class="hero-content">
    <div>
      <div class="hero-badge">
        <span></span>
        Projet en développement — Sénégal
      </div>
      <h1>L'interprétation en langue des signes, <em>accessible à tous</em></h1>
      <p>InterpretSign connecte les personnes sourdes avec des interprètes professionnels certifiés en moins de 2 minutes, depuis n'importe quel smartphone au Sénégal.</p>
      <div class="hero-actions">
        <a href="#urgence" class="btn-primary">Trouver un interprète</a>
        <a href="#contact" class="btn-secondary">Rejoindre le projet</a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="stat-row">
        <div class="stat-card">
          <div class="stat-num">10+</div>
          <div class="stat-label">Utilisateurs visés (An 1)</div>
        </div>
        <div class="stat-card">
          <div class="stat-num">5+</div>
          <div class="stat-label">Interprètes certifiés</div>
        </div>
      </div>
      <div class="stat-card">
        <div style="font-size: 13px; color: rgba(255,255,255,0.6); margin-bottom: 6px;">Disponibilité du service</div>
        <div style="font-size: 24px; font-weight: 700; color: white;">24h/24 — 7j/7</div>
      </div>
    </div>
  </div>
</section>

<!-- APPEL D'URGENCE ET INTERPRÈTES -->
<section id="urgence">
  <div class="container">
    <div class="section-label">Assistance immédiate</div>
    <h2 class="section-title">Interprètes disponibles en visio</h2>
    <p class="section-subtitle">Sélectionnez un interprète disponible et lancez directement la visioconférence.</p>

    <div class="interpreters-grid">
      <?php if ($resultat && $resultat->num_rows > 0): ?>
        <?php while ($row = $resultat->fetch_assoc()): ?>
          <?php 
            $nomComplet = htmlspecialchars($row['prenom'] . ' ' . $row['nom']);
            $isAvailable = ($row['statut'] === 'disponible');
            $idInterprete = $row['id'];
            $lienVisio = !empty($row['lien_visio']) ? $row['lien_visio'] : '#';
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

            <a href="<?php echo htmlspecialchars($lienVisio); ?>" target="_blank" class="btn-call">
              🎥 Lancer la visio
            </a>

            <a href="demande_intervention.php?id=<?php echo $idInterprete; ?>" class="btn-mail">
              ✉️ Envoyer un message
            </a>
          </article>
        <?php endwhile; ?>
      <?php else: ?>
        <p>Aucun interprète trouvé dans la base de données.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- PROBLÈME -->
<section id="probleme">
  <div class="container">
    <div class="problem-grid">
      <div>
        <div class="section-label">Le problème</div>
        <h2 class="section-title">Un droit fondamental non respecté</h2>
        <p class="section-subtitle">Les personnes sourdes au Sénégal font face à des barrières structurelles qui limitent leur accès aux services essentiels.</p>
        <ul class="problem-list">
          <li class="problem-item">
            <div class="problem-icon">
              <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14H7v-2h5v2zm5-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
            </div>
            <div class="problem-text">
              <h4>Santé sans interprète</h4>
              <p>Les consultations médicales se déroulent sans assistance, exposant les patients sourds à des erreurs de diagnostic.</p>
            </div>
          </li>
          <li class="problem-item">
            <div class="problem-icon">
              <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 4l5 2.18V11c0 3.5-2.33 6.79-5 7.93-2.67-1.14-5-4.43-5-7.93V7.18L12 5z"/></svg>
            </div>
            <div class="problem-text">
              <h4>Justice inaccessible</h4>
              <p>Absence d'interprètes lors des procédures judiciaires, privant les personnes sourdes de leur droit à une défense équitable.</p>
            </div>
          </li>
          <li class="problem-item">
            <div class="problem-icon">
              <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
            </div>
            <div class="problem-text">
              <h4>Éducation compromise</h4>
              <p>Les étudiants sourds dans les établissements ordinaires doivent assurer eux-mêmes leur traduction ou renoncer à certains cours.</p>
            </div>
          </li>
        </ul>
      </div>
      <div>
        <div class="stat-highlight">
          <div class="stat-big">2,5 Mrd</div>
          <div class="stat-desc">de personnes dans le monde vivront avec une perte auditive d'ici 2050, selon l'Organisation Mondiale de la Santé.</div>
          <div class="stat-source">Source : OMS, 2021</div>
          <hr class="stat-divider">
          <div class="mini-stat">
            <div class="mini-stat-num">700M</div>
            <div class="mini-stat-label">auront besoin de services de réadaptation spécialisés</div>
          </div>
          <hr class="stat-divider">
          <div class="mini-stat">
            <div class="mini-stat-num">80%</div>
            <div class="mini-stat-label">des sourds interrogés prêts à utiliser une application dédiée</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SOLUTION -->
<section id="solution">
  <div class="container">
    <div class="solution-header">
      <div class="section-label">La solution</div>
      <h2 class="section-title">Une plateforme numérique complète</h2>
      <p class="section-subtitle">InterpretSign offre un accès instantané à des interprètes professionnels certifiés, depuis tout appareil connecté.</p>
    </div>
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon icon-teal">
          <svg viewBox="0 0 24 24"><path d="M17 10.5V7c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h12c.55 0 1-.45 1-1v-3.5l4 4v-11l-4 4z"/></svg>
        </div>
        <h3>Visioconférence en temps réel</h3>
        <p>Connexion sécurisée avec un interprète certifié en moins de 2 minutes depuis votre smartphone ou ordinateur. Disponible 24h/24, 7j/7.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon icon-coral">
          <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
        </div>
        <h3>Réservation préalable</h3>
        <p>Planifiez l'intervention d'un interprète pour vos événements, réunions ou séances de formation de longue durée nécessitant une présence physique.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon icon-teal">
          <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
        </div>
        <h3>Messagerie de secours</h3>
        <p>En cas de connexion insuffisante, un système de messagerie instantanée assure une communication basique pour les situations d'urgence.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon icon-amber">
          <svg viewBox="0 0 24 24"><path d="M12 1C5.93 1 1 5.93 1 12s4.93 11 11 11 11-4.93 11-11S18.07 1 12 1zm4.29 16.29L11 12V5h2v6.41l4.71 4.71-1.42 1.17z"/></svg>
        </div>
        <h3>Modules spécialisés</h3>
        <p>Des interfaces adaptées aux domaines médical, juridique et éducatif, avec des interprètes formés aux terminologies spécifiques de chaque secteur.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon icon-teal">
          <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
        </div>
        <h3>Paiement mobile intégré</h3>
        <p>Règlement simple via Wave ou Orange Money, directement depuis l'application. Aucun compte bancaire requis.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon icon-coral">
          <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
        </div>
        <h3>Réseau d'interprètes certifiés</h3>
        <p>Chaque interprète est soumis à une évaluation rigoureuse de ses compétences et formé à la charte éthique garantissant confidentialité et professionnalisme.</p>
      </div>
    </div>
  </div>
</section>

<!-- COMMENT ÇA MARCHE -->
<section id="fonctionnement">
  <div class="container">
    <div class="section-label">Fonctionnement</div>
    <h2 class="section-title">Comment obtenir un interprète ?</h2>
    <p class="section-subtitle">Un accès direct, rapide et sans création de compte obligatoire.</p>

    <div class="steps-grid">
      <div class="step-card">
        <div class="step-badge">Étape 1</div>
        <h4>Accès direct au site</h4>
        <p>L'utilisateur accède directement à la plateforme depuis son ordinateur ou smartphone, sans aucune inscription ni connexion préalable obligatoire.</p>
      </div>
      <div class="step-card">
        <div class="step-badge">Étape 2</div>
        <h4>Section « Appel d'urgence »</h4>
        <p>Il se rend immédiatement sur la rubrique d'urgence pour consulter en temps réel la liste des interprètes disponibles.</p>
      </div>
      <div class="step-card">
        <div class="step-badge">Étape 3</div>
        <h4>Mise en relation selon votre besoin</h4>
        <p>L'utilisateur choisit le mode d'intervention le plus adapté à sa situation :</p>
        <div class="option-box">
          <h5>🎥 Option A : Urgence Visio</h5>
          <p>Il sélectionne un interprète libre et lance directement l'appel vidéo instantané.</p>
        </div>
        <div class="option-box">
          <h5>📩 Option B : Sur Place / Rendez-vous</h5>
          <p>Il envoie une demande par e-mail en renseignant ses coordonnées et ses besoins précis.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- IMPACT -->
<section id="impact">
  <div class="container">
    <div class="section-label">Impact</div>
    <h2 class="section-title">Bien plus qu'une application</h2>
    <p class="section-subtitle">InterpretSign contribue directement aux Objectifs de Développement Durable des Nations Unies.</p>
    <div class="impact-grid">
      <div class="impact-card">
        <div class="impact-tag">ODD 3</div>
        <h3>🏥 Santé pour tous</h3>
        <p>Amélioration de l'accès aux soins médicaux pour les personnes sourdes, permettant un consentement éclairé et une communication fiable avec les professionnels de santé.</p>
      </div>
      <div class="impact-card">
        <div class="impact-tag">ODD 8</div>
        <h3>💼 Emplois qualifiés</h3>
        <p>Création d'emplois directs et indirects pour les interprètes professionnels certifiés, avec une rémunération juste et un cadre de travail structuré.</p>
      </div>
      <div class="impact-card">
        <div class="impact-tag">ODD 10</div>
        <h3>🤝 Inégalités réduites</h3>
        <p>Réduction des barrières communicationnelles pour les personnes sourdes dans les services publics, éducatifs, judiciaires et professionnels.</p>
      </div>
    </div>
  </div>
</section>

<!-- ÉQUIPE -->
<section id="equipe">
  <div class="container">
    <div class="section-label">Le porteur de projet</div>
    <h2 class="section-title">Une vision, un engagement</h2>
    <p class="section-subtitle">Porté par une conviction : la technologie doit être au service de l'inclusion sociale.</p>
    <div class="team-card">
      <img src="imabdou.jpg" alt="El Hadji Abdou Diene" class="team-avatar">
      <div>
        <div class="team-name">El Hadji Abdou Diene</div>
        <div class="team-role">Fondateur &amp; Gérant d'InterpretSign SARL</div>
        <div class="team-bio">Titulaire d'une Licence en Gestion des Entreprises à Performics School of Business &amp; Technology (Thiès), El Hadji Abdou Diene porte ce projet avec une conviction sociale forte, née de son contact régulier avec la communauté sourde de la région. Son ambition : faire d'InterpretSign la première référence numérique d'accessibilité en langue des signes en Afrique de l'Ouest.</div>
        <div class="team-skills">
          <span class="skill-tag">Gestion d'entreprise</span>
          <span class="skill-tag">Management stratégique</span>
          <span class="skill-tag">Analyse financière</span>
          <span class="skill-tag">Marketing opérationnel</span>
          <span class="skill-tag">Inclusion sociale</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section id="contact">
  <div class="container">
    <div class="section-label">Nous rejoindre</div>
    <h2 class="section-title">Construisons ensemble l'accessibilité numérique</h2>
    <p>InterpretSign recherche des partenaires institutionnels, des interprètes certifiés et des investisseurs partageant notre vision d'une société inclusive.</p>
    <div class="cta-actions">
      <a href="mailto:contact@interpretsign.sn" class="btn-primary">Contacter le projet</a>
      <a href="#solution" class="btn-secondary">En savoir plus</a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-logo">Interpret<span>Sign</span></div>
  <p class="footer-sub">Thiès, Sénégal — © <?php echo date('Y'); ?></p>
</footer>

</body>
</html>