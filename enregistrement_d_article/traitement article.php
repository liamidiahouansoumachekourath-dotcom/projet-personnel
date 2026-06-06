<?php
// Paramètres de connexion
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$base_de_donnees = "essaiebdd";

// Établir la connexion
$connexion = new mysqli($serveur, $utilisateur, $motdepasse, $base_de_donnees);

if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}

$connexion->set_charset("utf8");

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $code_article = $_POST["code_article"] ?? "";
    $design = $_POST["design"] ?? "";
    $categorie = $_POST["categorie"] ?? "";
    $prix = $_POST["prix"] ?? "";
    
    $erreurs = [];
    
    // Validation des données
    if (empty($code_article)) {
        $erreurs[] = "Le CODE Article est obligatoire";
    } elseif (strlen($code_article) > 50) {
        $erreurs[] = "Le CODE Article ne doit pas dépasser 50 caractères";
    }
    
    if (empty($design)) {
        $erreurs[] = "Le Design est obligatoire";
    } elseif (strlen($design) > 255) {
        $erreurs[] = "Le Design ne doit pas dépasser 255 caractères";
    }
    
    if (empty($categorie)) {
        $erreurs[] = "La Catégorie est obligatoire";
    }
    
    if (empty($prix)) {
        $erreurs[] = "Le Prix est obligatoire";
    } elseif (!is_numeric($prix) || $prix < 0) {
        $erreurs[] = "Le Prix doit être un nombre positif";
    }
    
    // Insertion en base de données
    if (empty($erreurs)) {
        $sql = "INSERT INTO article (code_article, design, catégorie, prix) 
                VALUES (?, ?, ?, ?)";
        
        $stmt = $connexion->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("sssd", $code_article, $design, $categorie, $prix);
            
            if ($stmt->execute()) {
                $message_succes = "L'article a été enregistré avec succès !";
            } else {
                $erreurs[] = "Erreur SQL : " . $stmt->error;
                $erreurs[] = "Requête : " . $sql;
            }
            
            $stmt->close();
        } else {
            $erreurs[] = "Erreur de préparation : " . $connexion->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traitement de l'enregistrement</title>
    <link rel="stylesheet" href="traitement.css">
</head>
<body>
    <div class="container">
        <h1>Enregistrement d'Article</h1>
        
        <?php if (!empty($message_succes)): ?>
            <div class="message succes">
                ✓ <?php echo htmlspecialchars($message_succes); ?>
            </div>
            
            <div class="donnees-enregistrees">
                <p><strong>CODE Article :</strong> <?php echo htmlspecialchars($code_article); ?></p>
                <p><strong>Design :</strong> <?php echo htmlspecialchars($design); ?></p>
                <p><strong>Catégorie :</strong> <?php echo htmlspecialchars($categorie); ?></p>
                <p><strong>Prix :</strong> <?php echo number_format($prix, 2, ',', ' '); ?> FCFA</p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($erreurs)): ?>
            <div class="message erreur">
                <strong>✗ Erreur(s) lors de l'enregistrement :</strong>
                <ul class="erreurs-liste">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?php echo htmlspecialchars($erreur); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if (empty($message_succes) && empty($erreurs)): ?>
            <div class="message erreur">
                ✗ Aucune donnée reçue. Veuillez remplir le formulaire correctement.
            </div>
        <?php endif; ?>
        
        <a href="form.html" class="bouton-retour">Retour au formulaire</a>
    </div>
</body>
</html>

<?php
// Fermer la connexion
$connexion->close();
?>
