<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Université HEC-TCHAD - L'Excellence Académique</title>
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

    <section class="hero">
      <div class="container hero-content reveal">
        <h1>L'Avenir du Tchad<br />Commence Ici.</h1>
        <p>
          Formations d'excellence, leadership et innovation. Rejoignez une
          université tournée vers le monde professionnel.
        </p>
        <div class="hero-btns">
          <a href="facultes.html" class="btn btn-primary">Nos Filières</a>
          <a href="inscription.html" class="btn btn-secondary">Postuler</a>
        </div>
      </div>
    </section>

    <section class="features section-padding">
      <div class="container">
        <div class="features-grid">
          <div class="feature-card reveal">
            <div class="icon-box"><i class="fas fa-certificate"></i></div>
            <h3>Diplômes Reconnus</h3>
            <p>
              Accréditation nationale et reconnaissance internationale pour une
              mobilité garantie.
            </p>
          </div>
          <div class="feature-card reveal">
            <div class="icon-box">
              <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <h3>Pédagogie LMD</h3>
            <p>
              Un système Licence-Master-Doctorat rigoureux aligné sur les
              standards mondiaux.
            </p>
          </div>
          <div class="feature-card reveal">
            <div class="icon-box"><i class="fas fa-laptop-code"></i></div>
            <h3>Innovation</h3>
            <p>
              Des campus connectés et une approche axée sur le numérique et
              l'entrepreneuriat.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="stats-section section-padding reveal">
      <div class="overlay-stats"></div>
      <div class="container stats-container">
        <div class="stat-item">
          <div class="counter" data-target="20">0</div>
          <span>Ans d'Excellence</span>
        </div>
        <div class="stat-item">
          <div class="counter" data-target="20000">0</div>
          <span>Diplômés</span>
        </div>
        <div class="stat-item">
          <div class="counter" data-target="50">0</div>
          <span>Partenaires</span>
        </div>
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
          <p>&copy; 2026 Université HEC-TCHAD.Tout droits réservés .</p>
        </div>
      </div>
    </footer>

    <script src="script.js"></script>
  </body>
</html>
