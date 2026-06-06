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

echo "<h1>Correction de la base de données</h1>";

// 1. Vérifier la structure actuelle
echo "<h2>1. Structure actuelle :</h2>";
$result = $connexion->query("SHOW COLUMNS FROM user");
if ($result) {
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " (" . $row['Type'] . ")\n";
    }
    echo "</pre>";
}

// 2. Modifier la colonne password si nécessaire
echo "<h2>2. Modification de la colonne password...</h2>";
$alter_sql = "ALTER TABLE user MODIFY COLUMN password VARCHAR(255) NOT NULL";
if ($connexion->query($alter_sql)) {
    echo "✓ Colonne password modifiée avec succès (VARCHAR(255))<br>";
} else {
    echo "✗ Erreur lors de la modification : " . $connexion->error . "<br>";
}

// 3. Vérifier la structure après modification
echo "<h2>3. Structure après modification :</h2>";
$result = $connexion->query("SHOW COLUMNS FROM user WHERE Field='password'");
if ($result && $row = $result->fetch_assoc()) {
    echo "Field: " . htmlspecialchars($row['Field']) . "<br>";
    echo "Type: " . htmlspecialchars($row['Type']) . "<br>";
    echo "Null: " . htmlspecialchars($row['Null']) . "<br>";
    echo "Key: " . htmlspecialchars($row['Key']) . "<br>";
}

// 4. Afficher les utilisateurs actuels
echo "<h2>4. Utilisateurs existants :</h2>";
$result = $connexion->query("SELECT id_user, login, LENGTH(password) as pwd_length, SUBSTRING(password, 1, 20) as pwd_start FROM user");
if ($result) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Login</th><th>Password Length</th><th>Password Start</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id_user']) . "</td>";
        echo "<td>" . htmlspecialchars($row['login']) . "</td>";
        echo "<td>" . htmlspecialchars($row['pwd_length']) . "</td>";
        echo "<td>" . htmlspecialchars($row['pwd_start']) . "...</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Aucun utilisateur trouvé ou erreur : " . $connexion->error . "<br>";
}

// 5. Test de password_hash
echo "<h2>5. Test de password_hash et password_verify :</h2>";
$test_password = "Test123!@#";
$hashed = password_hash($test_password, PASSWORD_DEFAULT);
echo "Password: " . htmlspecialchars($test_password) . "<br>";
echo "Hash: " . htmlspecialchars($hashed) . "<br>";
echo "Hash length: " . strlen($hashed) . " caractères<br>";
echo "Verify (correct password): " . (password_verify($test_password, $hashed) ? "<strong>✓ TRUE</strong>" : "<strong>✗ FALSE</strong>") . "<br>";
echo "Verify (wrong password): " . (password_verify("WrongPassword123!@#", $hashed) ? "<strong>✓ TRUE</strong>" : "<strong>✗ FALSE</strong>") . "<br>";

echo "<h2>✓ Correction terminée !</h2>";
echo "<p><a href='index.php'>Retour à la page de connexion</a></p>";

$connexion->close();
?>
