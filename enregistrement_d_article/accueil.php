<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Ma plateforme</title>
    <link rel="stylesheet" href="accueil.css">
</head>
<body>
    <header class="page-header">
        <a href="index.php" class="brand">Ma Boutique</a>
        <nav class="page-nav">
            <a href="index.php">Accueil</a>
            <a href="shop.php">Boutique</a>
            <a href="liste_articles.php">Articles</a>
            <a href="voirclient.php">Clients</a>
            <a href="form_user.html">Inscription</a>
        </nav>
    </header>
    <div class="page-wrapper">
        <div class="accueil-card">
            <div class="hero">
                <div class="logo-box">
                    <img src="uac-logo.png" alt="Logo UAC" onerror="this.style.opacity=0.2; this.alt='Logo UAC manquant'">
                </div>
                <div class="hero-title">
                    <h1>Bienvenue dans ma plateforme</h1>
                    <p>Accédez rapidement à la liste des utilisateurs, des articles et des clients en un seul endroit.</p>
                </div>
                <div class="logo-box">
                    <img src="Logo-ENEAM.png" alt="Logo ENEAM" onerror="this.style.opacity=0.2; this.alt='Logo ENEAM manquant'">
                </div>
            </div>

            <div class="nav-links">
                <div class="nav-card">
                    <h2>🛍️ Boutique</h2>
                    <p>Explorez notre sélection d'articles et démarrez vos achats dès maintenant.</p>
                    <a href="shop.php">Aller à la boutique</a>
                </div>
                <div class="nav-card">
                    <h2>🛒 Panier</h2>
                    <p>Consultez et gérez les articles dans votre panier d'achat.</p>
                    <a href="panier.php">Voir mon panier</a>
                </div>
                <div class="nav-card">
                    <h2>📦 Mes commandes</h2>
                    <p>Suivez l'historique de vos commandes et leur statut de livraison.</p>
                    <a href="mes_commandes.php">Voir mes commandes</a>
                </div>
                <div class="nav-card">
                    <h2>� Paiements</h2>
                    <p>Consultez l'historique de tous vos paiements et confirmations.</p>
                    <a href="historique_paiements.php">Voir mes paiements</a>
                </div>
                <div class="nav-card">
                    <h2>�👥 Utilisateurs</h2>
                    <p>Consultez tous les comptes utilisateurs enregistrés dans la base de données.</p>
                    <a href="liste_users.php">Voir la liste des utilisateurs</a>
                </div>
                <div class="nav-card">
                    <h2>📋 Articles</h2>
                    <p>Accédez à la liste des articles disponibles et consultez leurs détails.</p>
                    <a href="liste_articles.php">Voir la liste des articles</a>
                </div>
                <div class="nav-card">
                    <h2>👔 Clients</h2>
                    <p>Consultez la liste des clients enregistrés et gérez leurs informations.</p>
                    <a href="voirclient.php">Voir la liste des clients</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>