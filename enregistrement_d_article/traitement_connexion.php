<?php
require_once 'config.php';
$connexion = getConnexion();

// Traitement du formulaire
$message_erreur = "";
$user_connecte = null;
$articles = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validation CSRF
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $message_erreur = "⚠️ Token de sécurité invalide. Veuillez réessayer.";
    } elseif (!checkRateLimit('login', 5, 300)) {
        $message_erreur = "❌ Trop de tentatives. Veuillez attendre quelques minutes.";
        logAction('login_failed_ratelimit', 'IP: ' . $_SERVER['REMOTE_ADDR']);
    } else {
        $login = sanitizeInput($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($login === '' || $password === '') {
            $message_erreur = "Veuillez remplir tous les champs.";
        } else {
            $sql = "SELECT id_user, nom_user, prenom_user, password FROM user WHERE login = ? LIMIT 1";
            $stmt = $connexion->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("s", $login);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows === 1) {
                    $row = $result->fetch_assoc();
                    $isPasswordValid = password_verify($password, $row['password']);

                    if ($isPasswordValid) {
                        setSessionUser($row['id_user'], $login, $row['nom_user'], $row['prenom_user'], 'admin');
                        logAction('login_success', 'User: ' . $login);

                        header("Location: accueil.php");
                        exit();
                    }

                    $message_erreur = "❌ Identifiants invalides.";
                    logAction('login_failed_invalid_password', 'User: ' . $login);
                } else {
                    $message_erreur = "❌ Cet utilisateur n'existe pas.";
                    logAction('login_failed_user_not_found', 'User: ' . $login);
                }

                $stmt->close();
            } else {
                $message_erreur = "Erreur de base de données.";
                logAction('login_failed_db_error', 'Error: ' . $connexion->error);
            }
        }
    }
}

$connexion->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Traitement</title>
    <link rel="stylesheet" href="traitement.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4ff;
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .page-wrapper {
            width: 100%;
            max-width: 700px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
            overflow: hidden;
        }

        .page-header {
            padding: 28px 32px;
            background: #2563eb;
            color: white;
            text-align: center;
        }

        .page-header h1 {
            margin: 0;
            font-size: 1.8rem;
        }

        .page-body {
            padding: 32px;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            justify-content: center;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 22px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.25s ease;
        }

        .action-link.primary {
            background: #2563eb;
            color: white;
        }

        .action-link.secondary {
            background: #e5e7eb;
            color: #1f2937;
        }

        .action-link.primary:hover {
            background: #1d4ed8;
        }

        .action-link.secondary:hover {
            background: #d1d5db;
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <div class="page-header">
            <h1>Traitement de connexion</h1>
        </div>
        <div class="page-body">
            <?php if (!empty($message_erreur)): ?>
                <div class="error-message">
                    <strong>Erreur :</strong>
                    <p><?php echo htmlspecialchars($message_erreur); ?></p>
                </div>
            <?php endif; ?>

            <div class="actions">
                <a href="index.php" class="action-link primary">Retour à la connexion</a>
                <a href="form_user.html" class="action-link secondary">Inscription</a>
            </div>
        </div>
    </div>
</body>
</html>
