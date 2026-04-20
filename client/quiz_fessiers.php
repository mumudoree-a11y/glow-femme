<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Quiz Fessiers - Glow Femme</title>
    <style>
        :root { --pink: #d63384; --soft: #fdf2f2; }
        body { background: var(--soft); font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .quiz-container { background: white; padding: 40px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 450px; text-align: center; }
        .question { display: none; }
        .question.active { display: block; }
        h2 { color: var(--pink); margin-bottom: 20px; }
        .options { display: flex; flex-direction: column; gap: 10px; }
        button.opt { background: var(--soft); border: 2px solid transparent; padding: 15px; border-radius: 12px; cursor: pointer; transition: 0.3s; color: #555; font-weight: 500; }
        button.opt:hover { border-color: var(--pink); color: var(--pink); }
    </style>
</head>
<body>

<div class="quiz-container">
    <form id="quizFormFessier" action="save_results.php" method="POST">
        <input type="hidden" name="type_quiz" value="fessiers">
        
        <div class="question active" id="f1">
            <h2>Quel est ton objectif principal ?</h2>
            <div class="options">
                <button type="button" class="opt" onclick="nextF(1, 'Volume')">Prendre du volume</button>
                <button type="button" class="opt" onclick="nextF(1, 'Tonifier')">Tonifier et raffermir</button>
                <button type="button" class="opt" onclick="nextF(1, 'Cellulite')">Éliminer la cellulite</button>
            </div>
            <input type="hidden" name="rep1" id="ansF1">
        </div>

        <div class="question" id="f2">
            <h2>Ta morphologie actuelle ?</h2>
            <div class="options">
                <button type="button" class="opt" onclick="submitF('H')">Forme en H (Rectangle)</button>
                <button type="button" class="opt" onclick="submitF('V')">Forme en V (Épaules larges)</button>
                <button type="button" class="opt" onclick="submitF('A')">Forme en A (Hanches larges)</button>
            </div>
            <input type="hidden" name="rep2" id="ansF2">
        </div>
    </form>
</div>

<script>
    function nextF(current, value) {
        document.getElementById('ansF' + current).value = value;
        document.getElementById('f' + current).classList.remove('active');
        document.getElementById('f' + (current + 1)).classList.add('active');
    }
    function submitF(value) {
        document.getElementById('ansF2').value = value;
        document.getElementById('quizFormFessier').submit();
    }
</script>
</body>
</html>