<?php
require_once 'db.php';

// Récupération des articles depuis MySQL
$stmt = $pdo->query("SELECT * FROM produits");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N'ZO SHOP - E-commerce</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- En-tête -->
    <header class="navbar">
        <div class="logo">
            <img src="images/logo-nzo.png" alt="N'ZO SHOP" style="height: 50px;">
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#produits">Produits</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
        <div class="cart-icon">
            <a href="#panier">🛒 Panier (<span id="cart-count">0</span>)</a>
            <button type="button" class="btn-clear" onclick="viderPanier()">🗑️ Vider</button>
        </div>
    </header>

    <!-- Bannière Hero -->
    <section id="accueil" class="hero">
        <h2>Nouvelle Collection</h2>
        <p>Découvrez nos offres exclusives de la saison.</p>
        <a href="#produits" class="btn">Voir les articles</a>
    </section>

    <!-- Section Produits -->
    <main id="produits" class="container">
        <h2 class="section-title">Nos Produits Phares</h2>
        
        <div class="product-grid">
            <?php if (!empty($produits)): ?>
                <?php foreach ($produits as $prod): ?>
                    <article class="product-card">
                        <img src="images/<?= htmlspecialchars($prod['image']) ?>" alt="<?= htmlspecialchars($prod['nom']) ?>">
                        <div class="product-info">
                            <h3><?= htmlspecialchars($prod['nom']) ?></h3>
                            <p class="description"><?= htmlspecialchars($prod['description']) ?></p>
                            <div class="product-price"><?= number_format($prod['prix'], 2, ',', ' ') ?> €</div>
                            <button type="button" class="btn-buy" onclick="ajouterAuPanier(this)">Ajouter au panier</button>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucun produit trouvé dans la boutique.</p>
            <?php endif; ?>
        </div>
    </main>

    <!-- Section Contact -->
    <section id="contact" class="container contact-section">
        <h2 class="section-title">Contactez-nous</h2>
        <div class="contact-box">
            <div class="contact-info">
                <h3>N'ZO SHOP</h3>
                <p>📍 <strong>Adresse :</strong> 123 Rue du Commerce, 75001 Paris</p>
                <p>📧 <strong>Email :</strong> contact@nzo-shop.com</p>
                <p>📞 <strong>Téléphone :</strong> +33 1 23 45 67 89</p>
                <p>🕒 <strong>Horaires :</strong> Lun - Sam : 9h00 - 19h00</p>
            </div>
            
            <form class="contact-form" onsubmit="envoyerMessage(event)">
                <input type="text" placeholder="Votre nom complet" required>
                <input type="email" placeholder="Votre adresse email" required>
                <textarea rows="4" placeholder="Votre message..." required></textarea>
                <button type="submit" class="btn-buy">Envoyer le message</button>
            </form>
        </div>
    </section>

    <!-- Pied de page -->
    <footer>
        <p>&copy; 2026 N'ZO SHOP - Tous droits réservés.</p>
    </footer>

    <!-- Logique JavaScript -->
    <script>
        let totalArticles = 0;

        function ajouterAuPanier(btn) {
            totalArticles++;
            document.getElementById('cart-count').innerText = totalArticles;

            const texteOriginal = btn.innerText;
            btn.innerText = "✓ Ajouté !";
            btn.style.backgroundColor = "#28a745";

            setTimeout(() => {
                btn.innerText = texteOriginal;
                btn.style.backgroundColor = "";
            }, 800);
        }

        function viderPanier() {
            if (totalArticles === 0) {
                alert("Le panier est déjà vide !");
                return;
            }
            totalArticles = 0;
            document.getElementById('cart-count').innerText = "0";
            alert("Le panier a été vidé avec succès.");
        }

        function envoyerMessage(event) {
            event.preventDefault();
            alert("Merci pour votre message ! Notre équipe N'ZO SHOP vous répondra très rapidement.");
            event.target.reset();
        }
    </script>
</body>
</html>