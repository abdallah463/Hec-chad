<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Candidature en ligne - Université HEC-TCHAD</title>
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

    <section class="inscription-hero">
      <div class="container reveal">
        <h1>Espace Candidature</h1>
        <p>Année Académique 2025-2026. Rejoignez l'excellence.</p>
      </div>
    </section>

    <section class="process-bar-section">
      <div class="container">
        <div class="steps-container">
          <div class="step active">
            <div class="step-circle">1</div>
            <span>Identité</span>
          </div>
          <div class="line"></div>
          <div class="step">
            <div class="step-circle">2</div>
            <span>Formation</span>
          </div>
          <div class="line"></div>
          <div class="step">
            <div class="step-circle">3</div>
            <span>Documents</span>
          </div>
        </div>
      </div>
    </section>

    <section class="form-section section-padding">
      <div class="container form-layout-grid">
        <div class="form-wrapper reveal">
          <form action="#" method="POST" enctype="multipart/form-data">
            <div class="form-block">
              <h3 class="block-title">
                <i class="fas fa-user-circle"></i> Informations Personnelles
              </h3>
              <div class="input-row">
                <div class="input-group">
                  <label>Nom de famille</label>
                  <input type="text" placeholder="Ex: MOUSSA" required />
                </div>
                <div class="input-group">
                  <label>Prénoms</label>
                  <input type="text" placeholder="Ex: Ali Mahamat" required />
                </div>
              </div>
              <div class="input-row">
                <div class="input-group">
                  <label>Date de Naissance</label>
                  <input type="date" required />
                </div>
                <div class="input-group">
                  <label>Email</label>
                  <input
                    type="email"
                    placeholder="contact@email.com"
                    required
                  />
                </div>
              </div>
              <div class="input-group">
                <label>Téléphone / WhatsApp</label>
                <input type="tel" placeholder="+235 XX XX XX XX" required />
              </div>
            </div>

            <div class="form-block">
              <h3 class="block-title">
                <i class="fas fa-graduation-cap"></i> Choix de Formation
              </h3>
              <div class="input-row">
                <div class="input-group">
                  <label>Faculté</label>
                  <div class="select-wrapper">
                    <select required>
                      <option value="" disabled selected>
                        Choisir une faculté...
                      </option>
                      <option value="gestion">Sciences de Gestion</option>
                      <option value="sante">Sciences de la Santé</option>
                      <option value="arabe">Faculté Arabe</option>
                      <option value="droit">Droit & Sciences Po</option>
                      <option value="info">Informatique</option>
                    </select>
                    <i class="fas fa-chevron-down select-icon"></i>
                  </div>
                </div>
                <div class="input-group">
                  <label>Niveau d'entrée</label>
                  <div class="select-wrapper">
                    <select required>
                      <option value="" disabled selected>Niveau...</option>
                      <option value="L1">Licence 1 (BAC)</option>
                      <option value="L2">Licence 2</option>
                      <option value="L3">Licence 3</option>
                      <option value="M1">Master 1</option>
                      <option value="M2">Master 2</option>
                    </select>
                    <i class="fas fa-chevron-down select-icon"></i>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-block">
              <h3 class="block-title">
                <i class="fas fa-cloud-upload-alt"></i> Pièces Justificatives
              </h3>

              <div class="upload-grid">
                <div class="upload-box">
                  <input type="file" id="bac-file" class="file-input-hidden" />
                  <label for="bac-file" class="upload-label">
                    <i class="fas fa-file-alt"></i>
                    <span>Copie du BAC</span>
                    <small>PDF ou JPG (Max 2Mo)</small>
                  </label>
                </div>

                <div class="upload-box">
                  <input
                    type="file"
                    id="photo-file"
                    class="file-input-hidden"
                  />
                  <label for="photo-file" class="upload-label">
                    <i class="fas fa-camera"></i>
                    <span>Photo d'identité</span>
                    <small>Format Carré</small>
                  </label>
                </div>
              </div>
            </div>

            <div class="form-footer">
              <button type="submit" class="btn-submit-glow">
                Envoyer ma candidature <i class="fas fa-paper-plane"></i>
              </button>
            </div>
          </form>
        </div>

        <aside class="sidebar-info reveal">
          <div class="info-card payment-card">
            <h4><i class="fas fa-wallet"></i> Frais de Dossier</h4>
            <div class="price-tag">100.000 FCFA</div>
            <p>À régler avant validation.</p>

            <div class="pay-method">
              <div class="icon bg-airtel">
                <i class="fas fa-mobile-alt"></i>
              </div>
              <div class="details">
                <strong>Airtel Money</strong>
                <span>+235 66 XX XX XX</span>
              </div>
            </div>

            <div class="pay-method">
              <div class="icon bg-eco"><i class="fas fa-university"></i></div>
              <div class="details">
                <strong>Ecobank</strong>
                <span>12345678901</span>
              </div>
            </div>
          </div>

          <div class="info-card checklist-card">
            <h4><i class="fas fa-check-double"></i> À ne pas oublier</h4>
            <ul>
              <li>Relevés de notes (L2/L3 ou du BAC)</li>
              <li>Acte de naissance légalisé</li>
              <li>2 Photos récentes</li>
              <li>2 Ram A4</li>
              <li>5000f pour les tenus</li>
            </ul>
          </div>

          <div class="info-card help-card">
            <p>Un problème ?</p>
            <a
              href="https://wa.me/23566000000"
              target="_blank"
              class="whatsapp-link"
            >
              <i class="fab fa-whatsapp"></i> Discuter avec l'admission
            </a>
          </div>
        </aside>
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
    <script>
      document.querySelectorAll(".file-input-hidden").forEach((input) => {
        input.addEventListener("change", function () {
          let label = this.nextElementSibling;
          let fileName = this.files[0].name;
          label.querySelector("span").innerText = fileName;
          label.classList.add("file-selected");
        });
      });
    </script>
  </body>
</html>
