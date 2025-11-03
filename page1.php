<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест - Страница 1</title>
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
                <h1>Первая страница. Вопросы с одним правильным ответом</h1>

<?php



session_start();

// Определяем вопросы для первой страницы
$questions_page1 = [
    ['question' => 'Вопрос 1. Что такое PHP?', 'answers' => ['Язык программирования', 'База данных', 'Операционная система'], 'correct' => [0]],
    ['question' => 'Вопрос 2. Какой тег для вывода в PHP?', 'answers' => ['<echo>', '<print>', '<?php ?>'], 'correct' => [2]],
    // добавьте еще 8 вопросов
    // ...
];

// Перемешиваем вопросы
shuffle($questions_page1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Проверяем, есть ли ответы
    $answers = $_POST['answers'] ?? [];
    $score = 0;

    // Проверяем правильность ответов
    foreach ($questions_page1 as $index => $q) {
    
if (isset($answers[$index])) {
            if (in_array($answers[$index], $q['correct'])) {
                $score++;
            }
        }
    }

    // Сохраняем результат
    $_SESSION['score_page1'] = $score;
    $_SESSION['answers_page1'] = $answers;

    // Проверка, выбраны ли все вопросы
    if (count($answers) != count($questions_page1)) {
        $missing = count($questions_page1) - count($answers);
        $error = "Пожалуйста, ответьте на все вопросы ($missing осталось).";
    } else {
        header('Location: page2.php');
        exit();
    }
}
?>

<?php 
if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post" onsubmit="return confirm('Вы уверены, что заполнили все вопросы?')">
<?php foreach ($questions_page1 as $index => $q): 
    
    ?>

    <p><?php echo $q['question']; ?></p>
    <?php foreach ($q['answers'] as $ans_index => $answer): ?>
        <label>
            <input type="radio" name="answers[<?php echo $index; ?>]" value="<?php echo $ans_index; ?>"
            <?php if (isset($_POST['answers'][$index]) && $_POST['answers'][$index] == $ans_index) echo 'checked'; ?> />
            <?php echo $answer; ?>
        </label><br/>
    <?php endforeach; ?>
<?php endforeach; ?>
<br/>
<button type="submit">Next</button>
</form>


</body>
</html>
