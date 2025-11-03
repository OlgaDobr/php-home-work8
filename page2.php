<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест - Страница 2</title>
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
                <h1>Вторая страница. Вопросы с несколькими правильными ответами</h1>

<?php



session_start();

$questions_page2 = [
    ['question' => 'Вопрос 1. Какие из следующих языков поддерживаются?', 'answers' => ['PHP', 'Java', 'Python'], 'correct' => [0,2]],
    // добавьте еще 9 вопросов
    // ...
];

shuffle($questions_page2);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $answers = $_POST['answers'] ?? [];
    $score = 0;

    foreach ($questions_page2 as $index => $q) {
        if (isset($answers[$index])) {
if (count(array_intersect($answers[$index], $q['correct'])) == count($q['correct'])) {
                $score += 3; // баллы за правильный ответ
            }
        }
    }

    $_SESSION['score_page2'] = $score;
    $_SESSION['answers_page2'] = $answers;

    // Проверка, все ли вопросы отвечены
    if (count($answers) != count($questions_page2)) {
        $missing = count($questions_page2) - count($answers);
        $error = "Пожалуйста, ответьте на все вопросы ($missing осталось).";
    } else {
        header('Location: page3.php');
        exit();
    }
}
?>

<?php 
if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post" onsubmit="return confirm('Вы уверены, что заполнили все вопросы?')">
<?php foreach ($questions_page2 as $index => $q): ?>
    <p><?php echo $q['question']; ?></p>

<?php foreach ($q['answers'] as $ans_index => $answer): ?>
        <label>
            <input type="checkbox" name="answers[<?php echo $index; ?>][]" value="<?php echo $ans_index; ?>"
            <?php if (isset($_POST['answers'][$index]) && in_array($ans_index, $_POST['answers'][$index])) echo 'checked'; ?> />
            <?php echo $answer; ?>
        </label><br/>
    <?php endforeach; ?>
<?php endforeach; ?>
<br/>
<button type="submit">Next</button>
</form>


</body>
</html>
