<?php
// On démarre la session pour mémoriser l'utilisateur
session_start();

// On importe la connexion à la base de données
// Ajuste le nom du fichier si c'est 'db.php' ou 'db_config.php'
require_once '../config/db_config.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Récupération et nettoyage des données
    $nom = htmlspecialchars(trim($_POST['nom']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $tel = htmlspecialchars(trim($_POST['telephone']));
    $password_raw = $_POST['mot_de_passe'];

    // Vérification simple que les champs ne sont pas vides
    if (empty($nom) || empty($email) || empty($password_raw)) {
        header("Location: ../auth/login_register.php?error=empty_fields");
        exit();
    }

    // 2. Sécurisation du mot de passe
    $mdp_secu = password_hash($password_raw, PASSWORD_DEFAULT);

    try {
        // 3. Préparation de la requête 
        // Le rôle est défini par défaut dans la base, mais on le précise ici pour être sûr
        $sql = "INSERT INTO clientes (nom, email, telephone, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        // 4. Exécution (on force le rôle à 'client')
        $role_par_defaut = 'client';
        $stmt->execute([$nom, $email, $tel, $mdp_secu, $role_par_defaut]);

        // 5. INITIALISATION DE LA SESSION
        // On récupère l'ID généré pour cette nouvelle cliente
        $cliente_id = $pdo->lastInsertId();

        // On stocke les infos en session
        $_SESSION['user_id'] = $cliente_id;
        $_SESSION['nom'] = $nom;
        $_SESSION['role'] = $role_par_defaut;

        // 6. REDIRECTION VERS L'ESPACE CLIENT
        // Changement de chemin : on va dans le dossier client, pas CSS
        header("Location: ../client/accueil_client.php");
        exit();

    } catch (PDOException $e) {
        // Erreur 23000 = Email déjà présent (Contrainte UNIQUE)
        if ($e->getCode() == 23000) {
            header("Location: ../auth/login_register.php?error=exists");
        } else {
            // En production, on évite d'afficher $e->getMessage() pour la sécurité
            header("Location: ../auth/login_register.php?error=system_error");
        }
        exit();
    }
} else {
    // Si quelqu'un tente d'accéder au fichier directement sans POST
    header("Location: ../index.php");
    exit();
}
?>