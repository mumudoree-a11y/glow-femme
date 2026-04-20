<?php
session_start();
require '../config/db_config.php'; // On remonte d'un dossier pour aller dans config

// On récupère l'action soit par POST (formulaire) soit par GET (lien de déconnexion)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// --- LOGIQUE DE DÉCONNEXION ---
if ($action === 'logout') {
    session_unset();     // Vide les variables
    session_destroy();   // Détruit la session
    header("Location: ../index.php?msg=deconnecte");
    exit();
}

// --- LOGIQUE D'INSCRIPTION ---
if ($action === 'signup') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $tel = $_POST['telephone'];
    // Hachage du mot de passe (Sécurité)
    $pass = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO clientes (nom, email, telephone, mot_de_passe, role) VALUES (?, ?, ?, ?, 'client')";
        $pdo->prepare($sql)->execute([$nom, $email, $tel, $pass]);
        header("Location: ../index.php?success=1");
    } catch (Exception $e) {
        header("Location: ../index.php?error=exists");
    }
    exit();
} 

// --- LOGIQUE DE CONNEXION ---
if ($action === 'login') {
    $email = $_POST['email'];
    $pass = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Vérification du mot de passe haché
    if ($user && password_verify($pass, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nom'] = $user['nom'];

        // Redirection selon le rôle
        if ($user['role'] === 'admin') {
            header("Location: ../admin/dashboard_admin.php");
        } else {
            header("Location: ../client/accueil_client.php");
        }
    } else {
        header("Location: ../index.php?error=login_failed");
    }
    exit();
}// --- LOGIQUE DE MISE À JOUR DU PROFIL ---
if ($action === 'update_profile') {
    $user_id = $_SESSION['user_id'];
    $nom = htmlspecialchars($_POST['nom']);
    $tel = htmlspecialchars($_POST['telephone']);
    $nouveau_mdp = $_POST['nouveau_mdp'];

    // Mise à jour de base (nom et tel)
    $sql = "UPDATE clientes SET nom = ?, telephone = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $tel, $user_id]);

    // Si un nouveau mot de passe est saisi
    if (!empty($nouveau_mdp)) {
        $hash = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
        $sql_mdp = "UPDATE clientes SET mot_de_passe = ? WHERE id = ?";
        $pdo->prepare($sql_mdp)->execute([$hash, $user_id]);
    }

    // Mettre à jour le nom en session pour l'affichage immédiat
    $_SESSION['nom'] = $nom;

    header("Location: ../client/modifier_profil.php?success=1");
    exit();
}