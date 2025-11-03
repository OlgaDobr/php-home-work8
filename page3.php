<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест - Страница 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="master.css">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-6 offset-3 mt-3 p-3 border rounded shadow-sm">
                <h1>Третья страница. Введите слово (ответ одним словом)</h1>
                
<?php
session_start();

$questions_page3 = [
    ['question' => 'Введите слово, связанное с PHP', 'correct' => 'скрипт'],
    // еще 9 вопросов
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $answers = $_POST['answers'] ?? [];
    $score = 0;

    // Получаем прошлый результат
    $score1 = $_SESSION['score_page1'] ?? 0;
    $score2 = $_SESSION['score_page2'] ?? 0;
    $total_score = $score1 + $score2;

    foreach ($questions_page3 as $index => $q) {
    
        if (isset($answers[$index])) {
            if (strtolower(trim($answers[$index])) == strtolower($q['correct'])) {
                $score += 5;
            }
        }
    }

    $_SESSION['score_page3'] = $score;
    $_SESSION['answers_page3'] = $answers;

    // Итоговый результат
    $total_score += $score;
    $_SESSION['total_score'] = $total_score;

    // Перенаправляем на страницу результатов
    header('Location: results.php');
    exit();
}
?>

<form method="post" onsubmit="return confirm('Вы уверены, что заполнили все вопросы?')">
<?php foreach ($questions_page3 as $index => $q): ?>
    <p><?php echo $q['question']; ?></p>
    <input type="text" name="answers[<?php echo $index; ?>]" required />
<?php endforeach;

?>

<br/>
<button type="submit">Finish</button>
</form>


</body>
</html>





