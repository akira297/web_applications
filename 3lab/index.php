<?php

// если предыдущая строка не передана — создаём пустую
$store = isset($_GET['store']) ? $_GET['store'] : '';

// если счётчик не передан — начинаем с 0
$count = isset($_GET['count']) ? $_GET['count'] : 0;

// если нажата кнопка
if (isset($_GET['key'])) {
    $store .= $_GET['key']; // добавляем цифру
    $count++; // увеличиваем счётчик
}

?>

<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">
    <title>Виртуальная клавиатура</title>

    <link rel="stylesheet" href="./style/style.css">



</head>

<body>

    <h2>Виртуальная клавиатура</h2>

    <div class="display">
        <?php echo $store; ?>
    </div>

    <div class="keyboard">

        <?php

        for ($i = 1; $i <= 9; $i++) {
            echo '<a class="btn" href="?key=' . $i . '&store=' . $store . '&count=' . $count . '">' . $i . '</a>';
        }

        ?>

        <a class="btn" href="?key=0&store=<?php echo $store ?>&count=<?php echo $count ?>">0</a>

        <br><br>

        <a class="btn reset" href="index.php?count=<?php echo $count ?>">СБРОС</a>

    </div>

    <footer>
        Нажато кнопок: <?php echo $count; ?>
    </footer>

</body>

</html>