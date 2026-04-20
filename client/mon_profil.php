<?php
session_start();
require_once '../config/db_config.php';

// Sécurité : Vérifier si la cliente est connectée
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php?error=access_denied");
    exit();
}

// Récupérer les données fraîches de la base de données
$stmt = $pdo->prepare("SELECT nom, email, telephone FROM clientes WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil - Glow Femme</title>
    <style>
        :root {
            --pink-dark: #d63384;
            --pink-soft: #fdf2f2;
            --white: #ffffff;
            --gray: #f8f9fa;
        }

        body {
            background-color: var(--pink-soft);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .profile-container {
            background: var(--white);
            width: 90%;
            max-width: 500px;
            margin-top: 50px;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .avatar-circle {
            width: 80px;
            height: 80px;
            background-color: var(--pink-dark);
            color: white;
            font-size: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 10px;
            font-weight: bold;
        }

        .info-group {
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .info-label {
            font-size: 0.8rem;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-value {
            font-size: 1.1rem;
            color: #333;
            margin-top: 5px;
            font-weight: 500;
        }

        .nav-links {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .btn {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .btn-back { background: var(--gray); color: #555; }
        .btn-edit { background: var(--pink-dark); color: white; }

        .btn:hover { opacity: 0.8; }
    </style>
</head>
<body>

    <div class="profile-container">
        <div class="profile-header">
            <div class="avatar-circle">
                <?php echo strtoupper(substr($user['nom'], 0, 1)); ?>
            </div>
            <h2>Mes Informations</h2>
        </div>

        <div class="info-group">
            <div class="info-label">Nom complet</div>
            <div class="info-value"><?php echo htmlspecialchars($user['nom']); ?></div>
        </div>

        <div class="info-group">
            <div class="info-label">Adresse Email</div>
            <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
        </div>

        <div class="info-group">
            <div class="info-label">Téléphone</div>
            <div class="info-value"><?php echo htmlspecialchars($user['telephone'] ?: 'Non renseigné'); ?></div>
        </div>

        <div class="nav-links">
            <a href="accueil_client.php" class="btn btn-back">← Retour</a>
            <a href="modifier_profil.php" class="btn btn-edit">Modifier mon profil</a>
        </div>
    </div>

</body>
</html>