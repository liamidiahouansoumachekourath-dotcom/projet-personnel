<?php
/**
 * Configuration centralisée (version "data")
 * Utiliser : require_once __DIR__ . '/data/config.php';
 */

// ===== SÉCURITÉ SESSION =====
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Strict',
        'lifetime' => 1800
    ]);
    session_start();
}

// ===== BASE DE DONNÉES =====
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'essaiebdd');
define('DB_CHARSET', 'utf8mb4');

// ===== CONNEXION BD (Singleton) =====
$GLOBALS['connexion'] = null;

function getConnexion() {
    if ($GLOBALS['connexion'] === null) {
        $GLOBALS['connexion'] = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME
        );

        if ($GLOBALS['connexion']->connect_error) {
            error_log("Erreur BD: " . $GLOBALS['connexion']->connect_error);
            die("Erreur de connexion à la base de données");
        }

        $GLOBALS['connexion']->set_charset(DB_CHARSET);
    }

    return $GLOBALS['connexion'];
}

// ===== SÉCURITÉ: CSRF TOKENS =====
function generateCsrfToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function renderCsrfInput() {
    return '<input type="hidden" name="csrf_token" value="' .
           htmlspecialchars(generateCsrfToken()) . '">';
}

// ===== SÉCURITÉ: VALIDATION ENTRÉES =====
function sanitizeInput($input) {
    return htmlspecialchars(stripslashes(trim($input)), ENT_QUOTES, 'UTF-8');
}

function sanitizeEmail($email) {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}

function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function isStrongPassword($password) {
    return strlen($password) >= 8 &&
           preg_match('/[A-Z]/', $password) &&
           preg_match('/[0-9]/', $password);
}

// ===== SÉCURITÉ: RATE LIMITING =====
function checkRateLimit($action, $limit = 5, $window = 300) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $key = "rate_limit_" . $action . "_" . $ip;

    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['count' => 0, 'first_time' => time()];
    }

    $elapsed = time() - $_SESSION[$key]['first_time'];

    if ($elapsed > $window) {
        $_SESSION[$key] = ['count' => 1, 'first_time' => time()];
        return true;
    }

    $_SESSION[$key]['count']++;

    if ($_SESSION[$key]['count'] > $limit) {
        return false;
    }

    return true;
}

// ===== SESSION MANAGEMENT =====
function setSessionUser($user_id, $login, $nom, $prenom, $role = 'client') {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_login'] = $login;
    $_SESSION['user_nom'] = $nom;
    $_SESSION['user_prenom'] = $prenom;
    $_SESSION['user_role'] = $role;
    $_SESSION['user_connecte'] = true;
    $_SESSION['last_activity'] = time();
}

function isUserConnected() {
    return isset($_SESSION['user_connecte']) && $_SESSION['user_connecte'] === true;
}

function checkSessionTimeout($timeout = 1800) {
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > $timeout) {
            session_destroy();
            header("Location: index.php?error=session_expired");
            exit;
        }
    }
    $_SESSION['last_activity'] = time();
}

// ===== REDIRECTION SÉCURISÉE =====
function redirectToLogin() {
    header("Location: index.php?error=not_authenticated");
    exit;
}

function redirectToDashboard() {
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
        header("Location: accueil.php");
    } else {
        header("Location: shop.php");
    }
    exit;
}

// ===== LOGGING =====
function logAction($action, $details = '') {
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_id = $_SESSION['user_id'] ?? 'unknown';
    $timestamp = date('Y-m-d H:i:s');

    $message = "[{$timestamp}] IP:{$ip} USER:{$user_id} ACTION:{$action} DETAILS:{$details}";
    error_log($message);
}

// ===== HELPERS DIVERS =====
function formatPrice($price) {
    return number_format((float)$price, 2, ',', ' ') . ' FCFA';
}

function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

function dateFormatFr($date) {
    return date('d/m/Y H:i', strtotime($date));
}

// Vérifier le timeout à chaque requête
checkSessionTimeout();
?>

