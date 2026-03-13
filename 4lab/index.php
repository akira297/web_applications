<?php

$columns = 5;

$dataTables = [
    "A1*A2*A3#B1*B2*B3",
    "Cat*Dog*Bird#Lion*Tiger",
    "Red*Blue*Green*Yellow",
    "One*Two#Three*Four*Five",
    "PHP*HTML*CSS#JS*SQL",
    "Sun*Moon#Star",
    "Apple*Orange*Banana#Kiwi*Lemon",
    "1*2*3#4*5*6#7*8*9",
    "Alpha*Beta#Gamma*Delta*Omega",
    "North*South*West*East"
];

if ($columns <= 0) {
    echo "<h2 class='error'>Неправильное число колонок</h2>";
    exit;
}

function createCells($text, $cols)
{
    $text = trim($text);

    if ($text == "") {
        return "";
    }

    $cells = explode("*", $text);

    $row = "<tr>";

    for ($i = 0; $i < $cols; $i++) {

        $value = isset($cells[$i]) ? $cells[$i] : "";

        $row .= "<td>" . htmlspecialchars($value) . "</td>";
    }

    $row .= "</tr>";

    return $row;
}

function createTable($structure, $cols, $number)
{
    $rows = explode("#", $structure);

    if (count($rows) == 0) {
        echo "<p class='warning'>В таблице нет строк</p>";
        return;
    }

    $content = "";

    foreach ($rows as $r) {
        $content .= createCells($r, $cols);
    }

    if ($content == "") {
        echo "<p class='warning'>В таблице нет строк с ячейками</p>";
        return;
    }

    echo "<h2>Таблица $number</h2>";

    echo "<table class='table'>";
    echo "<tr>";

    for ($i = 1; $i <= $cols; $i++) {
        echo "<th>Столбец $i</th>";
    }

    echo "</tr>";
    echo $content;
    echo "</table>";
}

?>

<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">
    <title>ЛР4 PHP Таблицы</title>

    <link rel="stylesheet" href="./css/style.css">

</head>

<body>

    <h1>Лабораторная работа №4</h1>

    <p>Количество колонок: <b><?php echo $columns ?></b></p>

    <?php

    for ($i = 0; $i < count($dataTables); $i++) {
        createTable($dataTables[$i], $columns, $i + 1);
    }

    ?>

</body>

</html>