<?php
session_start();

// 1. Vérification : Si l'utilisateur est déjà connecté, on le redirige vers son espace
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard_admin.php");
        exit();
    } else {
        header("Location: client/accueil_client.php");
        exit();
    }
}

// 2. Si non connecté, on affiche le formulaire (ton design rose)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Glow Femme - Bienvenue</title>
    <style>
        :root {
            --pink-dark: #d63384;
            --pink-soft: #fdf2f2;
            --white: #ffffff;
        }

        body {
            background-color: var(--pink-soft);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: var(--white);
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            width: 350px;
            text-align: center;
        }

        h2 { color: var(--pink-dark); font-style: italic; margin-bottom: 5px; }
        p { color: #666; margin-bottom: 20px; font-size: 0.9rem; }

        .error-msg {
            color: #721c24;
            background-color: #f8d7da;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 0.8rem;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #eee;
            border-radius: 12px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        input:focus { border-color: var(--pink-dark); }

        button {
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

        button:hover { background-color: #b52a6f; }

        .switch-link {
            margin-top: 15px;
            display: block;
            font-size: 0.85rem;
            color: #d63384;
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Glow Femme</h2>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="error-msg">
                <?php 
                    if($_GET['error'] == 'login_failed') echo "Email ou mot de passe incorrect.";
                    if($_GET['error'] == 'access_denied') echo "Accès refusé. Connectez-vous.";
                ?>
            </div>
        <?php endif; ?>

        <div id="login-section">
            <p>Heureuse de vous revoir ! ✨</p>
            <form action="auth/auth_process.php" method="POST">
                <input type="hidden" name="action" value="login">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
                <button type="submit">Se connecter</button>
            </form>
            <span class="switch-link" onclick="toggleForm()">Pas encore de compte ? S'inscrire</span>
        </div>

        <div id="signup-section" style="display: none;">
            <p>Rejoins la communauté ✨</p>
            <form action="auth/auth_process.php" method="POST">
                <input type="hidden" name="action" value="signup">
                <input type="text" name="nom" placeholder="Nom complet" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="telephone" placeholder="Téléphone">
                <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
                <button type="submit">Créer mon compte</button>
            </form>
            <span class="switch-link" onclick="toggleForm()">Déjà inscrite ? Se connecter</span>
        </div>
    </div>

    <script>
        function toggleForm() {
            const login = document.getElementById('login-section');
            const signup = document.getElementById('signup-section');
            if (login.style.display === 'none') {
                login.style.display = 'block';
                signup.style.display = 'none';
            } else {
                login.style.display = 'none';
                signup.style.display = 'block';
            }
        }
    </script>

</body>
</html>