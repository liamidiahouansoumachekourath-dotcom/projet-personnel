<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['client_id'])) {
    header('Location: vente_js/pages/client_login.php');
    exit();
}
