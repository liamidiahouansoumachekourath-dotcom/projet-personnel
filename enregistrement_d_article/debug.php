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

// Afficher la structure de la table
echo "<h2>Structure de la table user :</h2>";
$result = $connexion->query("DESC user");
echo "<table border='1'>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    foreach ($row as $value) {
        echo "<td>" . htmlspecialchars($value) . "</td>";
    }
    echo "</tr>";
}
echo "</table>";

// Afficher tous les utilisateurs
echo "<h2>Utilisateurs dans la base de données :</h2>";
$result = $connexion->query("SELECT id_user, login, LENGTH(password) as password_length FROM user");
echo "<table border='1'>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['id_user']) . "</td>";
    echo "<td>" . htmlspecialchars($row['login']) . "</td>";
    echo "<td>" . htmlspecialchars($row['password_length']) . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test password_hash
echo "<h2>Test password_hash :</h2>";
$test_password = "Test123!@#";
$hashed = password_hash($test_password, PASSWORD_DEFAULT);
echo "Password input: " . $test_password . "<br>";
echo "Hash: " . $hashed . "<br>";
echo "Hash length: " . strlen($hashed) . "<br>";
echo "Verify result: " . (password_verify($test_password, $hashed) ? "TRUE" : "FALSE") . "<br>";

$connexion->close();
?>
