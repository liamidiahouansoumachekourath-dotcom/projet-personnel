<?php
session_start();
require_once 'client_guard.php';
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$base_de_donnees = "essaiebdd";

$connexion = new mysqli($serveur, $utilisateur, $motdepasse, $base_de_donnees);
if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}
$connexion->set_charset('utf8');

$id_client = isset($_SESSION['client_id']) ? $_SESSION['client_id'] : null;
$paiements = [];

if ($id_client) {
    $sql = "SELECT p.id_paiement, p.id_comm, p.montant, p.methode, p.status, p.date_creation, p.reference,
                   c.date as date_commande
            FROM paiement p
            JOIN commande c ON p.id_comm = c.id_comm
            WHERE c.id_client = ?
            ORDER BY p.date_creation DESC";
    $stmt = $connexion->prepare($sql);
    $stmt->bind_param("i", $id_client);
    $stmt->execute();
    $result = $stmt->get_result();
    $paiements = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des paiements</title>
    <link rel="stylesheet" href="common.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4ff;
            color: #1f2937;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 24px;
        }
        
        .header {
            background: white;
            padding: 24px;
            border-radius: 16px;
            margin-bottom: 32px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .header h1 {
            font-size: 2rem;
            color: #2563eb;
        }
        
        .no-paiements {
            text-align: center;
            padding: 60px 24px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .table-responsive {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 24px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        th {
            background: #2563eb;
            color: white;
            font-weight: 600;
        }
        
        tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        
        tbody tr:hover {
            background: #f3f4f6;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        .method-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .method-carte {
            background: #dbeafe;
            color: #0c4a6e;
        }
        
        .method-mobile {
            background: #e0e7ff;
            color: #3730a3;
        }
        
        .method-virement {
            background: #f0fdf4;
            color: #166534;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .status-en_attente {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-confirmé {
            background: #dcfce7;
            color: #166534;
        }
        
        .status-échoué {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .footer {
            text-align: center;
            padding: 24px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <header class="page-header">
        <a href="index.php" class="brand">Ma Boutique</a>
        <nav class="page-nav">
            <a href="index.php">Accueil</a>
            <a href="shop.php">Boutique</a>
            <a href="panier.php">Panier</a>
            <a href="mes_commandes.php">Commandes</a>
            <a href="historique_paiements.php">Paiements</a>
            <a href="liste_articles.php">Articles</a>
            <a href="voirclient.php">Clients</a>
        </nav>
    </header>
    <div class="container">
        <div class="header">
            <h1>💳 Historique des paiements</h1>
        </div>
        
        <?php if (empty($paiements)): ?>
            <div class="no-paiements">
                <p style="margin-bottom: 24px; color: #666;">Vous n'avez pas effectué de paiements pour le moment.</p>
                <a href="shop.php" style="display: inline-block; padding: 12px 30px; background: #2563eb; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">Découvrir notre boutique</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>N° Commande</th>
                            <th>Montant</th>
                            <th>Méthode</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($paiements as $paiement): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($paiement['reference']); ?></strong></td>
                                <td>#<?php echo $paiement['id_comm']; ?></td>
                                <td><?php echo number_format($paiement['montant'], 2, ',', ' '); ?> FCFA</td>
                                <td>
                                    <span class="method-badge method-<?php 
                                        echo $paiement['methode'] == 'carte_bancaire' ? 'carte' : 
                                            ($paiement['methode'] == 'mobile_money' ? 'mobile' : 'virement');
                                    ?>">
                                        <?php 
                                        if ($paiement['methode'] == 'carte_bancaire') echo '💳 Carte bancaire';
                                        elseif ($paiement['methode'] == 'mobile_money') echo '📱 Mobile Money';
                                        else echo '🏦 Virement';
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo str_replace(' ', '_', $paiement['status']); ?>">
                                        <?php echo htmlspecialchars(ucfirst($paiement['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y à H:i', strtotime($paiement['date_creation'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
        <div class="footer">
            <a href="accueil.php">← Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>

<?php $connexion->close(); ?>
