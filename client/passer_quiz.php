<?php
session_start();

// Vérification de sécurité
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
    <title>Choisir mon Objectif - Glow Femme</title>
    <style>
        :root {
            --pink-dark: #d63384;
            --pink-soft: #fdf2f2;
            --white: #ffffff;
            --text-gray: #555;
        }

        body {
            background-color: var(--pink-soft);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .selection-container {
            text-align: center;
            width: 90%;
            max-width: 800px;
        }

        h1 {
            color: var(--pink-dark);
            font-style: italic;
            margin-bottom: 10px;
        }

        .subtitle {
            color: var(--text-gray);
            margin-bottom: 40px;
        }

        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .quiz-card {
            background: var(--white);
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 2px solid transparent;
        }

        .quiz-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(214, 51, 132, 0.1);
            border-color: var(--pink-dark);
        }

        .icon {
            font-size: 3.5rem;
            margin-bottom: 15px;
        }

        .quiz-card h3 {
            color: var(--pink-dark);
            margin: 10px 0;
            font-size: 1.4rem;
        }

        .quiz-card p {
            font-size: 0.9rem;
            color: #777;
            line-height: 1.5;
        }

        .btn-start {
            margin-top: 20px;
            background: var(--pink-dark);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .back-link {
            display: inline-block;
            margin-top: 40px;
            color: var(--pink-dark);
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="selection-container">
        <h1>Quelle est ton envie aujourd'hui ?</h1>
        <p class="subtitle">Sélectionne un programme pour obtenir tes conseils personnalisés ✨</p>

        <div class="quiz-grid">
            <a href="quiz_ventre_plat.php" class="quiz-card">
                <div class="icon">🥗</div>
                <h3>Ventre Plat</h3>
                <p>Découvre les habitudes alimentaires et les exercices ciblés pour affiner ta silhouette.</p>
                <div class="btn-start">Commencer</div>
            </a>

            <a href="quiz_fessiers.php" class="quiz-card">
                <div class="icon">🍑</div>
                <h3>Fessiers Galbés</h3>
                <p>Un diagnostic complet pour tonifier et sculpter tes courbes avec nos meilleurs conseils.</p>
                <div class="btn-start">Commencer</div>
            </a>
        </div>

        <a href="accueil_client.php" class="back-link">← Retour au tableau de bord</a>
    </div>

</body>
</html>