<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Qui sommes-nous ? - Université HEC-TCHAD</title>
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

    <section class="page-hero about-hero">
      <div class="page-hero-content reveal">
        <h1>Notre Histoire & Vision</h1>
        <p>Depuis plus de 20 ans, nous formons l'élite tchadienne de demain.</p>
      </div>
    </section>

    <section class="about-story section-padding">
      <div class="container">
        <div class="story-grid">
          <div class="story-image reveal">
            <img
              src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
              alt="Campus UHT"
            />
            <div class="experience-badge">
              <span class="years">20+</span>
              <span class="text">Années d'expérience</span>
            </div>
          </div>
          <div class="story-text reveal">
            <h4 class="sub-heading">Notre Parcours</h4>
            <h2>Une université pionnière au Tchad</h2>
            <p>
              Fondée avec la conviction que l'éducation est le moteur du
              développement, l'Université HEC-TCHAD (UHT) s'est imposée comme un
              leader de l'enseignement privé.
            </p>
            <p>
              De nos débuts modestes à la création de facultés prestigieuses
              (Médecine, Sciences de Gestion, Faculté Arabe), nous avons gardé
              un cap unique : offrir des formations qui répondent aux besoins
              réels du marché du travail.
            </p>

            <div class="quote-box">
              <i class="fas fa-quote-left"></i>
              <p>« Changeons le pays, ne changeons pas de pays. »</p>
            </div>

            <a href="inscription.php" class="btn btn-primary"
              >Rejoindre l'aventure</a
            >
          </div>
        </div>
      </div>
    </section>

    <section class="values-section section-padding">
      <div class="container">
        <div class="section-title">Nos Valeurs Fondamentales</div>
        <div class="values-grid">
          <div class="value-card reveal">
            <div class="value-icon"><i class="fas fa-brain"></i></div>
            <h3>Innovation</h3>
            <p>
              "Apprendre pour entreprendre". Nous poussons nos étudiants à
              créer, inventer et diriger.
            </p>
          </div>
          <div class="value-card reveal">
            <div class="value-icon"><i class="fas fa-balance-scale"></i></div>
            <h3>Intégrité</h3>
            <p>
              Nous formons des citoyens responsables, éthiques et engagés pour
              le bien commun.
            </p>
          </div>
          <div class="value-card reveal">
            <div class="value-icon"><i class="fas fa-globe-africa"></i></div>
            <h3>Ouverture</h3>
            <p>
              Bilinguisme (Français/Arabe) et partenariats pour une vision
              internationale.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="stats-mini-section reveal">
      <div class="container">
        <div class="stats-row">
          <div class="stat-mini"><strong>+20 000</strong> Étudiants formés</div>
          <div class="stat-mini"><strong>+2 000</strong> Boursiers</div>
          <div class="stat-mini"><strong>100%</strong> Engagement</div>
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
              <li><a href="facultes.php">Facultés</a></li>
              <li><a href="about.php">À propos</a></li>
              <li><a href="inscription.php">Admission</a></li>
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
