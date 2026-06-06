<?php
require_once 'config.php';
$connexion = getConnexion();

// Enregistrer un nouveau client
$message_succes = "";
$message_erreur = "";
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validation CSRF
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $message_erreur = "⚠️ Token de sécurité invalide.";
        logAction('client_register_csrf_failed');
    } elseif (!checkRateLimit('client_register', 5, 300)) {
        $message_erreur = "❌ Trop de tentatives. Veuillez attendre.";
    } else {
        $nom = sanitizeInput($_POST['nom'] ?? '');
        $prenom = sanitizeInput($_POST['prenom'] ?? '');
        $age = intval($_POST['age'] ?? 0);
        $adresse = sanitizeInput($_POST['adresse'] ?? '');
        $ville = sanitizeInput($_POST['ville'] ?? '');
        $mail = sanitizeEmail($_POST['mail'] ?? '');
        
        // Validation
        if (empty($nom) || empty($prenom) || empty($mail)) {
            $erreurs[] = "Nom, prénom et email sont obligatoires";
        }
        
        if (!isValidEmail($mail)) {
            $erreurs[] = "Email invalide";
        }
        
        if (empty($erreurs)) {
            // Vérifier si le mail existe déjà
            $sql_check = "SELECT id_client FROM clients WHERE mail = ? LIMIT 1";
            $stmt_check = $connexion->prepare($sql_check);

            if ($stmt_check) {
                $stmt_check->bind_param("s", $mail);
                $stmt_check->execute();
                $result_check = $stmt_check->get_result();

                if ($result_check && $result_check->num_rows > 0) {
                    $erreurs[] = "❌ L'utilisateur existe déjà : cet email est déjà utilisé.";
                    logAction('client_register_duplicate_email', 'Email: ' . $mail);
                }

                $stmt_check->close();
            } else {
                $erreurs[] = "Erreur interne lors de la vérification de l'email.";
                logAction('client_register_check_failed', 'Email: ' . $mail);
            }
        }

        if (empty($erreurs)) {
            $sql = "INSERT INTO clients (nom, prenom, age, adresse, ville, mail) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $connexion->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("ssisss", $nom, $prenom, $age, $adresse, $ville, $mail);

                if ($stmt->execute()) {
                    $id_client = $connexion->insert_id;

                    if ($id_client > 0) {
                        $_SESSION['client_id'] = $id_client;
                        $_SESSION['client_nom'] = $nom;
                        $_SESSION['client_prenom'] = $prenom;
                        $_SESSION['client_mail'] = $mail;

                        $message_succes = "✓ Inscription réussie!";
                        logAction('client_registered', 'Email: ' . $mail);

                        // Redirection après succès
                        header("Location: shop.php");
                        exit;

                    }
                } else {
                    $erreurs[] = "Erreur lors de l'enregistrement";
                    logAction('client_register_failed', 'Email: ' . $mail);
                }

                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultat inscription client</title>
    <link rel="stylesheet" href="common.css">
    <style>
        .container { max-width: 600px; margin: 40px auto; padding: 24px; background: white; border-radius: 8px; }
        .message { padding: 16px; margin: 16px 0; border-radius: 8px; }
        .succes { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .erreur { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Résultat Inscription</h1>
        
        <?php if (!empty($message_erreur)): ?>
            <div class="message erreur">
                <?php echo htmlspecialchars($message_erreur); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($erreurs)): ?>
            <div class="message erreur">
                <strong>Erreur(s) :</strong>
                <ul>
                    <?php foreach ($erreurs as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="form_client.html" style="display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; margin: 10px;">
                Retour au formulaire
            </a>
            <a href="shop.php" style="display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; margin: 10px;">
                Aller à la boutique
            </a>
        </div>
    </div>
</body>
</html>
