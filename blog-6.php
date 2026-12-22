<!DOCTYPE html>
<!-- TSD-4RT | DC | 22.09.2026. -->
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sigurnost u Oblaku (Cloud Security) - Aegis Security</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$trenutnaStranica = "blog-6.php";
// TSD-4RT | DC | 20.10.2026
$naslovStranice = "Kontakt";
include 'zaglavlje.php';
?>

    <main class="main-content">
        <article class="article-container">
            <a href="blog.html" class="btn-back"><i class="fas fa-arrow-left"></i> Natrag na sve blogove</a>
            
            <br>
            <span class="badge badge-tech">Tehnologija</span>
            <h1 class="article-title">Sigurnost u Oblaku (Cloud Security)</h1>
            <div class="article-meta">Objavljeno: 10. Travnja 2026. | Autor: Aegis Security Tim</div>

            <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=80" alt="Cloud Security" class="article-hero-img">

            <div class="article-body">
                <p>Prelazak poslovanja u oblak pruža veliku fleksibilnost i skalabilnost, ali donosi i specifične sigurnosne izazove. Najveća zabluda je pretpostavka da cloud pružatelj (poput AWS-a ili Azurea) preuzima 100% odgovornosti za vašu sigurnost.</p>

                <h3>Model podijeljene odgovornosti (Shared Responsibility Model)</h3>
                <p>Pružatelj usluga u oblaku brine o sigurnosti same infrastrukture i fizičkih poslužitelja, dok je korisnik odgovoran za:</p>
                <ul>
                    <li>Konfiguraciju pristupa i prava (IAM).</li>
                    <li>Zaštitu samih podataka i enkripciju.</li>
                    <li>Sigurnosne postavke unutar aplikacija koje pokreće.</li>
                </ul>

                <h3>Najčešće greške u Cloudu:</h3>
                <p>Pogrešno konfigurirani pretinci za pohranu podataka (npr. javno dostupne AWS S3 kante) te neograničeni pristup API ključevima glavni su uzroci curenja podataka u oblaku.</p>
            </div>
        </article>
    </main>

    <footer class="main-footer">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="logo"><i class="fas fa-shield-halved"></i> Aegis Security</div>
                <p>Vaš pouzdan partner u informacijskoj sigurnosti.</p>
            </div>
            <div class="footer-col">
                <h4>Pravne Informacije</h4>
                <ul>
                    <li><a href="#">Politika privatnosti</a></li>
                    <li><a href="#">Uvjeti korištenja</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Pratite Nas</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Newsletter</h4>
                <form class="newsletter-form">
                    <input type="email" placeholder="Vaš e-mail" required>
                    <button type="submit">Prijava</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Aegis Security d.o.o. Sva prava pridržana.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>