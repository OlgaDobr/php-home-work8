<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма подписки</title>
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
                <h1>Форма подписки</h1>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['subscribe']) && $_POST['subscribe'] == 'yes') {
        echo "<p>Спасибо за подписку!</p>";
        // Здесь можно добавить код для записи в базу данных или отправки письма
    } else {
        // Если чекбокс не отмечен, перезагружаем страницу
        header("Location: " . $_SERVER['PHP_SELF']);
        exit; // Важно добавить exit после header, чтобы скрипт дальше не выполнялся
    }
}
?>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">

    <label for="email">Email:</label>
    <input type="email" id="email" name="email"><br><br>

    <input type="checkbox" id="subscribe" name="subscribe" value="yes">
    <label for="subscribe">Подписаться на рассылку</label><br><br>

    <button type="submit">Отправить</button>

</form>

</body>
</html>
