<?php
session_start();
require_once '../config/db_config.php';

// Sécurité : Seuls les clients connectés accèdent à cette page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php?error=access_denied");
    exit();
}

// Récupération des données actuelles pour pré-remplir le formulaire
try {
    $stmt = $pdo->prepare("SELECT nom, email, telephone FROM clientes WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        die("Erreur : Utilisateur introuvable.");
    }
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon Profil - Glow Femme</title>
    <style>
        :root {
            --pink-dark: #d63384;
            --pink-soft: #fdf2f2;
            --white: #ffffff;
            --gray-light: #f4f4f4;
            --success: #28a745;
        }

        body {
            background-color: var(--pink-soft);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: var(--white);
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 400px;
        }

        .card h2 {
            color: var(--pink-dark);
            text-align: center;
            margin-bottom: 10px;
            font-style: italic;
        }

        .card p {
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            color: var(--pink-dark);
            margin-bottom: 5px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 12px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
            background: var(--gray-light);
        }

        input:focus {
            border-color: var(--pink-dark);
            background: var(--white);
            box-shadow: 0 0 5px rgba(214, 51, 132, 0.2);
        }

        .btn-submit {
            background-color: var(--pink-dark);
            color: white;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #b52a6f;
            transform: translateY(-2px);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #888;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .btn-back:hover {
            color: var(--pink-dark);
        }

        .alert {
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 0.85rem;
            text-align: center;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Mon Profil</h2>
        <p>Mettez à jour vos informations personnelles ✨</p>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Profil mis à jour avec succès !</div>
        <?php endif; ?>

        <form action="../auth/auth_process.php" method="POST">
            <input type="hidden" name="action" value="update_profile">

            <div class="form-group">
                <label for="nom">Nom Complet</label>
                <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email (Non modifiable)</label>
                <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="cursor: not-allowed; opacity: 0.7;">
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="text" id="telephone" name="telephone" value="<?php echo htmlspecialchars($user['telephone']); ?>">
            </div>

            <div class="form-group" style="margin-top: 20px;">
                <label for="mot_de_passe">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                <input type="password" id="mot_de_passe" name="nouveau_mdp" placeholder="********">
            </div>

            <button type="submit" class="btn-submit">Enregistrer les modifications</button>
            <a href="accueil_client.php" class="btn-back">Retour à l'accueil</a>
        </form>
    </div>

</body>
</html>