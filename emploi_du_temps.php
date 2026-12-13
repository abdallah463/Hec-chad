<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Planning & Horaires - Université HEC-TCHAD</title>
    <link rel="stylesheet" href="style.css" />
    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@300;400;500;600&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
  </head>
  <body>
    <header>
      <div class="container">
        <nav class="navbar">
          <div class="logo">
            <a href="index.html">
              <img src="logo-uht.png" alt="Logo UHT" />
            </a>
            <div class="logo-text">
              <h1>HEC-TCHAD</h1>
              <p>Université</p>
            </div>
          </div>
          <ul class="nav-links">
            <li><a href="index.php" class="active">Accueil</a></li>
            <li><a href="about.php">À propos</a></li>
            <li><a href="facultes.php">Facultés</a></li>
            <li><a href="emploi_du_temps.php">Planning</a></li>
            <li>
              <a href="inscription.php" class="btn-inscription">Inscription</a>
            </li>
          </ul>
          <div class="hamburger">
            <i class="fas fa-bars"></i>
          </div>
        </nav>
      </div>
    </header>

    <div class="flash-alert">
      <div class="container">
        <div class="alert-content">
          <span class="badge-alert">Info Admin</span>
          <p>
            Les emplois du temps de la semaine du
            <strong>21 au 26 Octobre</strong> sont disponibles. Salle A12 en
            maintenance.
          </p>
        </div>
      </div>
    </div>

    <section class="dashboard-header section-padding">
      <div class="container">
        <div class="header-flex reveal">
          <div class="header-titles">
            <h1>Espace Planning</h1>
            <p>Gérez votre temps académique efficacement.</p>
          </div>
          <div class="live-status-widget">
            <div class="status-top">
              <span class="pulse-dot"></span>
              <span class="status-text">Système Actif</span>
            </div>
            <div class="status-main">
              <i class="fas fa-snowflake"></i>
              <span>Période Hiver</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="dashboard-grid-section">
      <div class="container layout-grid">
        <aside class="sidebar-schedule reveal">
          <div class="widget-card">
            <div class="widget-header">
              <h3><i class="far fa-clock"></i> Rythme Journalier</h3>
            </div>
            <div class="widget-body">
              <ul class="time-timeline">
                <li class="active">
                  <span class="time">07h15</span>
                  <span class="event">Début des cours</span>
                </li>
                <li>
                  <span class="time">11h00</span>
                  <span class="event">Pause Déjeuner (15min)</span>
                </li>
                <li>
                  <span class="time">13h15</span>
                  <span class="event">Pause Prière (15min)</span>
                </li>
                <li>
                  <span class="time">14h30</span>
                  <span class="event">Fin des cours</span>
                </li>
              </ul>
              <div class="info-note">
                <i class="fas fa-info-circle"></i> Ces horaires s'appliquent à
                la période froide actuelle.
              </div>
            </div>
          </div>
        </aside>

        <main class="main-content reveal">
          <div class="content-header-row">
            <h2>Documents de la semaine</h2>
            <span class="date-tag"
              ><i class="far fa-calendar-alt"></i> 21 - 26 Octobre</span
            >
          </div>

          <div class="files-list">
            <?php
    require 'db.php'; 

    $stmt = $pdo->query("SELECT * FROM documents ORDER BY date_ajout DESC");
            $docs = $stmt->fetchAll(); if (count($docs) > 0) { foreach ($docs as
            $doc) { // Déterminer l'icône selon le type $iconClass =
            ($doc['type_doc'] === 'pdf') ? 'fa-file-pdf' : 'fa-file-image';
            $bgClass = ($doc['type_doc'] === 'pdf') ? 'pdf' : 'image'; //
            
            
            $dateFormatted = date('D H:i',
            strtotime($doc['date_ajout'])); echo '
            <div class="file-item reveal">
              <div class="file-icon ' . $bgClass . '">
                <i class="fas ' . $iconClass . '"></i>
              </div>
              <div class="file-details">
                <h3>' . htmlspecialchars($doc['titre']) . '</h3>
                <p>' . htmlspecialchars($doc['description']) . '</p>
                <span class="meta">Ajouté : ' . $dateFormatted . '</span>
              </div>
              <a
                href="uploads/' . htmlspecialchars($doc['fichier']) . '"
                target="_blank"
                class="btn-download-icon"
              >
                <i class="fas fa-download"></i>
              </a>
            </div>
            '; } } else { echo '
            <p style="text-align: center; color: #666; padding: 20px">
              Aucun emploi du temps disponible pour le moment.
            </p>
            '; } ?>
          </div>
        </main>
      </div>
    </section>

    <footer class="main-footer">
      <div class="container">
        <div class="footer-grid">
          <div class="footer-about">
            <h3>Université HEC-TCHAD</h3>
            <p>Former les leaders de demain avec rigueur et passion.</p>
            <div class="socials">
              <a href="#"><i class="fab fa-facebook-f"></i></a>
              <a href="#"><i class="fab fa-linkedin-in"></i></a>
              <a href="#"><i class="fab fa-twitter"></i></a>
              <a href="#"><i class="fab fa-instagram"></i></a>
              <a href="#"><i class="fab fa-tiktok"></i></a>
            </div>
          </div>
          <div class="footer-links">
            <h4>Navigation</h4>
            <ul>
              <li><a href="facultes.html">Facultés</a></li>
              <li><a href="about.html">À propos</a></li>
              <li><a href="inscription.html">Admission</a></li>
            </ul>
          </div>
          <div class="footer-contact">
            <h4>Nous Contacter</h4>
            <p><i class="fas fa-map-marker-alt"></i> N'Djamena, Tchad</p>
            <p><i class="fas fa-envelope"></i> admission@uht.td</p>
          </div>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2026 Université HEC-TCHAD. Tout droits réservés.</p>
        </div>
      </div>
    </footer>

    <script src="script.js"></script>
  </body>
</html>
