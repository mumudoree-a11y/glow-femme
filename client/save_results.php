<?php
session_start();
require_once '../config/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $type = $_POST['type_quiz'];
    
    // On regroupe les réponses dans une seule chaîne pour faire simple
    $reponses = "Q1: ".$_POST['rep1']." | Q2: ".$_POST['rep2'];
    if(isset($_POST['rep3'])) $reponses .= " | Q3: ".$_POST['rep3'];

    try {
        $sql = "INSERT INTO quiz_results (user_id, type_quiz, reponses, date_quiz) VALUES (?, ?, ?, NOW())";
        $pdo->prepare($sql)->execute([$user_id, $type, $reponses]);
        
        // Redirection vers une page de succès ou de conseils
        header("Location: accueil_client.php?quiz=success");
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
?>