<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Quiz Ventre Plat - Glow Femme</title>
    <style>
        :root { --pink: #d63384; --soft: #fdf2f2; }
        body { background: var(--soft); font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .quiz-container { background: white; padding: 40px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 450px; text-align: center; }
        .question { display: none; }
        .question.active { display: block; }
        h2 { color: var(--pink); margin-bottom: 20px; }
        .options { display: flex; flex-direction: column; gap: 10px; margin-top: 20px; }
        button.opt { background: var(--soft); border: 2px solid transparent; padding: 15px; border-radius: 12px; cursor: pointer; transition: 0.3s; color: #555; font-weight: 500; }
        button.opt:hover { border-color: var(--pink); color: var(--pink); }
        .progress { font-size: 0.8rem; color: #bbb; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="quiz-container">
    <form id="quizForm" action="save_results.php" method="POST">
        <input type="hidden" name="type_quiz" value="ventre_plat">
        
        <div class="question active" id="q1">
            <div class="progress">Question 1/3</div>
            <h2>Quelle est ta principale habitude le matin ?</h2>
            <div class="options">
                <button type="button" class="opt" onclick="next(1, 'Eau citronnée')">Eau tiède ou citronnée</button>
                <button type="button" class="opt" onclick="next(1, 'Café noir')">Un bon café bien fort</button>
                <button type="button" class="opt" onclick="next(1, 'Rien')">Je saute le petit-déjeuner</button>
            </div>
            <input type="hidden" name="rep1" id="ans1">
        </div>

        <div class="question" id="q2">
            <div class="progress">Question 2/3</div>
            <h2>Ressens-tu souvent des ballonnements ?</h2>
            <div class="options">
                <button type="button" class="opt" onclick="next(2, 'Souvent')">Oui, presque après chaque repas</button>
                <button type="button" class="opt" onclick="next(2, 'Rarement')">Non, c'est assez rare</button>
                <button type="button" class="opt" onclick="next(2, 'Soir')">Uniquement le soir</button>
            </div>
            <input type="hidden" name="rep2" id="ans2">
        </div>

        <div class="question" id="q3">
            <div class="progress">Question 3/3</div>
            <h2>Ton activité physique ?</h2>
            <div class="options">
                <button type="button" class="opt" onclick="submitQuiz('Sedentaire')">Plutôt sédentaire</button>
                <button type="button" class="opt" onclick="submitQuiz('Marche')">Je marche beaucoup</button>
                <button type="button" class="opt" onclick="submitQuiz('Sportive')">Je fais du sport 2-3 fois/semaine</button>
            </div>
            <input type="hidden" name="rep3" id="ans3">
        </div>
    </form>
</div>

<script>
    function next(current, value) {
        document.getElementById('ans' + current).value = value;
        document.getElementById('q' + current).classList.remove('active');
        document.getElementById('q' + (current + 1)).classList.add('active');
    }
    function submitQuiz(value) {
        document.getElementById('ans3').value = value;
        document.getElementById('quizForm').submit();
    }
</script>
</body>
</html>