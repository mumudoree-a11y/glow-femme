<?php
// 1. On démarre la session pour récupérer les infos de la cliente
session_start();

// 2. LE GARDIEN : Si la session n'existe pas, on renvoie à l'index
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php?error=access_denied");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - Glow Femme</title>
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
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .header {
            width: 100%;
            max-width: 800px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--white);
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        h1 { color: var(--pink-dark); font-size: 1.5rem; margin: 0; }

        .welcome-card {
            background: var(--white);
            width: 100%;
            max-width: 800px;
            padding: 40px;
            border-radius: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .user-name {
            color: var(--pink-dark);
            font-weight: bold;
            font-size: 2rem;
            display: block;
            margin-bottom: 10px;
        }

        .logout-btn {
            background-color: #f8d7da;
            color: #721c24;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout-btn:hover { background-color: #f5c6cb; }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
            width: 100%;
        }

        .menu-item {
            background: var(--pink-soft);
            padding: 20px;
            border-radius: 15px;
            text-decoration: none;
            color: var(--pink-dark);
            font-weight: bold;
            border: 2px solid transparent;
            transition: 0.3s;
        }

        .menu-item:hover {
            border-color: var(--pink-dark);
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Glow Femme ✨</h1>
        <a href="../auth/auth_process.php?action=logout" class="logout-btn">Déconnexion</a>
    </div>

    <div class="welcome-card">
        <p>Heureuse de vous voir,</p>
        <span class="user-name"><?php echo htmlspecialchars($_SESSION['nom']); ?> !</span>
        <p>Prête pour ta dose de bien-être aujourd'hui ?</p>

        <div class="menu-grid">
            <a href="mon_profil.php" class="menu-item">🌸 Mon Profil</a>
            <a href="passer_quiz.php" class="menu-item">📝 Passer le Quiz</a>
            <a href="mes_commandes.php" class="menu-item">🛍️ Mes Commandes</a>
        </div>
    </div>

</body>
</html>