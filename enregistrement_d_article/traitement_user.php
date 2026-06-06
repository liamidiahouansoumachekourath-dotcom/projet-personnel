<?php
require_once 'config.php';
$connexion = getConnexion();

// Traitement du formulaire
$message_erreur = "";
$message_succes = "";
$nom_user = "";
$prenom_user = "";
$contact = "";
$login = "";
$password = "";
$password_confirm = "";
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validation CSRF
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $message_erreur = "⚠️ Token de sécurité invalide.";
    } elseif (!checkRateLimit('register', 3, 600)) {
        $message_erreur = "❌ Trop de tentatives d'inscription.";
    } else {
        $nom_user = sanitizeInput($_POST["nom_user"] ?? "");
        $prenom_user = sanitizeInput($_POST["prenom_user"] ?? "");
        $contact = sanitizeInput($_POST["contact"] ?? "");
        $login = sanitizeInput($_POST["login"] ?? "");
        $password = $_POST["password"] ?? "";
        $password_confirm = $_POST["password_confirm"] ?? "";
        
        $erreurs = [];
        
        // Validation des données
        if (empty($nom_user)) {
            $erreurs[] = "Le nom est obligatoire";
        } elseif (strlen($nom_user) > 100) {
            $erreurs[] = "Le nom ne doit pas dépasser 100 caractères";
        }
        
        if (empty($prenom_user)) {
            $erreurs[] = "Le prénom est obligatoire";
        } elseif (strlen($prenom_user) > 100) {
            $erreurs[] = "Le prénom ne doit pas dépasser 100 caractères";
        }
        
        if (empty($contact)) {
            $erreurs[] = "Le contact est obligatoire";
        } elseif (strlen($contact) > 20) {
            $erreurs[] = "Le contact ne doit pas dépasser 20 caractères";
        }
        
        if (empty($login)) {
            $erreurs[] = "Le login est obligatoire";
        } elseif (strlen($login) > 50) {
            $erreurs[] = "Le login ne doit pas dépasser 50 caractères";
        } else {
            // Vérifier que le login est unique
            $stmt_check = $connexion->prepare("SELECT id_user FROM user WHERE login = ?");
            $stmt_check->bind_param("s", $login);
            $stmt_check->execute();
            if ($stmt_check->get_result()->num_rows > 0) {
                $erreurs[] = "Ce login existe déjà";
            }
            $stmt_check->close();
        }
        
        if (empty($password)) {
            $erreurs[] = "Le mot de passe est obligatoire";
        } elseif (strlen($password) < 8) {
            $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères";
        }
        
        if (empty($password_confirm)) {
            $erreurs[] = "La confirmation du mot de passe est obligatoire";
        }
        
        if (!empty($password) && !empty($password_confirm) && $password !== $password_confirm) {
            $erreurs[] = "Les mots de passe ne correspondent pas";
        }
        
        // Insertion en base de données
        if (empty($erreurs)) {
            $hashed_password = password_hash($password, PASSWORD_ARGON2ID);
            
            if (strlen($hashed_password) > 255) {
                $erreurs[] = "Erreur interne : hash trop long";
            } else {
                $sql = "INSERT INTO user (nom_user, prenom_user, contact, login, password) 
                        VALUES (?, ?, ?, ?, ?)";
                
                $stmt = $connexion->prepare($sql);
                
                if ($stmt) {
                    $stmt->bind_param("sssss", $nom_user, $prenom_user, $contact, $login, $hashed_password);
                    
                    if ($stmt->execute()) {
                        $message_succes = "✓ L'utilisateur a été enregistré avec succès !";
                        logAction('user_registered', 'Login: ' . $login);
                    } else {
                        $erreurs[] = "Erreur lors de l'enregistrement";
                        logAction('user_register_failed', 'Login: ' . $login . ' Error: ' . $stmt->error);
                    }
                    
                    $stmt->close();
                } else {
                    $erreurs[] = "Erreur système";
                }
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
    <title>Résultat enregistrement</title>
    <link rel="stylesheet" href="form_user.css">
</head>
<body>
    <div class="container">
        <h1>Enregistrement Utilisateur</h1>
        
        <?php if (!empty($message_succes)): ?>
            <div class="message succes">
                <?php echo htmlspecialchars($message_succes); ?>
            </div>
            
            <div class="donnees-enregistrees">
                <p><strong>Nom :</strong> <?php echo htmlspecialchars($nom_user); ?></p>
                <p><strong>Prénom :</strong> <?php echo htmlspecialchars($prenom_user); ?></p>
                <p><strong>Contact :</strong> <?php echo htmlspecialchars($contact); ?></p>
                <p><strong>Login :</strong> <?php echo htmlspecialchars($login); ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($message_erreur)): ?>
            <div class="message erreur">
                <?php echo htmlspecialchars($message_erreur); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($erreurs)): ?>
            <div class="message erreur">
                <strong>Erreur(s) lors de l'enregistrement :</strong>
                <ul class="erreurs-liste">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?php echo htmlspecialchars($erreur); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <div class="action-buttons">
            <?php if (!empty($message_succes)): ?>
                <a href="index.php" class="bouton-connexion">Se connecter maintenant</a>
            <?php endif; ?>
            <a href="form_user.html" class="bouton-retour">Retour au formulaire</a>
        </div>
    </div>
</body>
</html>
