<?php
session_start();
require_once '../config/db_config.php';

// Sécurité : Vérifier si la cliente est connectée
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php?error=access_denied");
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupérer les commandes de cette cliente
try {
    $stmt = $pdo->prepare("SELECT * FROM commandes WHERE user_id = ? ORDER BY date_commande DESC");
    $stmt->execute([$user_id]);
    $commandes = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Commandes - Glow Femme</title>
    <style>
        :root {
            --pink-dark: #d63384;
            --pink-soft: #fdf2f2;
            --white: #ffffff;
        }

        body {
            background-color: var(--pink-soft);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 800px;
            background: var(--white);
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        h2 {
            color: var(--pink-dark);
            text-align: center;
            margin-bottom: 30px;
            font-style: italic;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            text-align: left;
            color: var(--pink-dark);
            border-bottom: 2px solid var(--pink-soft);
            padding: 15px;
            font-size: 0.9rem;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            color: #555;
            font-size: 0.95rem;
        }

        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .status-livré { background: #d4edda; color: #155724; }
        .status-attente { background: #fff3cd; color: #856404; }
        .status-expédié { background: #d1ecf1; color: #0c5460; }

        .no-order {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .btn-back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: var(--pink-dark);
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>🛍️ Historique de mes commandes</h2>

        <?php if (count($commandes) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $cmd): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($cmd['date_commande'])); ?></td>
                            <td><strong><?php echo htmlspecialchars($cmd['produit']); ?></strong></td>
                            <td><?php echo number_format($cmd['prix'], 2, ',', ' '); ?> €</td>
                            <td>
                                <span class="status status-<?php echo strtolower(str_replace(' ', '', $cmd['statut'])); ?>">
                                    <?php echo $cmd['statut']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-order">
                <p>Vous n'avez pas encore passé de commande. ✨</p>
                <a href="#" style="color: var(--pink-dark);">Découvrir nos programmes</a>
            </div>
        <?php endif; ?>

        <a href="accueil_client.php" class="btn-back">← Retour à l'accueil</a>
    </div>

</body>
</html>