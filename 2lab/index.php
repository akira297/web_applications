<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Коровкина Кира Евгеньевна - ЛР2 - Вариант 1</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>
    <header>
        <div class="logo">
            <img src="logo.jpg" alt="Логотип">
        </div>
        <div class="headtext">
            <h3>Коровкина Кира Евгеньевна</h3>
            <p>Лабораторная работа №2 — Вариант 1</p>
        </div>
    </header>

    <main>
        <?php

        $x = -10;
        $step = 1;
        $encounting = 50;
        $type = 'E';

        $min_value = -1000;
        $max_value = 10000;

        $sum = 0.0;
        $num_values = 0;
        $min_found = null;
        $max_found = null;
        $rows = [];

        function fmt($v)
        {
            if ($v === 'error') return 'error';
            return number_format((float)$v, 3, '.', '');
        }

        for ($i = 0; $i < $encounting; $i++, $x += $step) {

            if ($x <= 10) {
                $f = 10 * $x - 5;
            } elseif ($x < 20) {
                $f = ($x + 3) * $x * $x;
            } else {
                if ($x == 25) {
                    $f = 'error';
                } else {
                    $f = 3 / ($x - 25) + 2;
                }
            }

            if ($f !== 'error' && is_numeric($f)) {
                $f_rounded = round($f, 3);

                if ($f_rounded >= $max_value || $f_rounded < $min_value) {
                    $rows[] = [$x, fmt($f_rounded)];
                    $sum += $f_rounded;
                    $num_values++;
                    if ($min_found === null || $f_rounded < $min_found) $min_found = $f_rounded;
                    if ($max_found === null || $f_rounded > $max_found) $max_found = $f_rounded;
                    break;
                }

                $sum += $f_rounded;
                $num_values++;
                if ($min_found === null || $f_rounded < $min_found) $min_found = $f_rounded;
                if ($max_found === null || $f_rounded > $max_found) $max_found = $f_rounded;

                $rows[] = [$x, fmt($f_rounded)];
            } else {
                $rows[] = [$x, 'error'];
            }
        }

        switch ($type) {

            case 'B':
                echo "<ul>";
                foreach ($rows as $r) {
                    echo "<li>f(" . $r[0] . ")=" . $r[1] . "</li>";
                }
                echo "</ul>";
                break;

            case 'C':
                echo "<ol>";
                foreach ($rows as $r) {
                    echo "<li>f(" . $r[0] . ")=" . $r[1] . "</li>";
                }
                echo "</ol>";
                break;

            case 'D':
                echo "<table class='result-table'>
                    <thead><tr><th>#</th><th>x</th><th>f(x)</th></tr></thead><tbody>";
                $num = 1;
                foreach ($rows as $r) {
                    echo "<tr><td>" . $num . "</td><td>" . $r[0] . "</td><td>" . $r[1] . "</td></tr>";
                    $num++;
                }
                echo "</tbody></table>";
                break;

            case 'E':
                echo "<div class='block-container'>";
                foreach ($rows as $r) {
                    echo "<div class='block-item'>f(" . $r[0] . ")=" . $r[1] . "</div>";
                }
                echo "</div>";
                break;

            default:
                $last = count($rows) - 1;
                foreach ($rows as $i => $r) {
                    echo "f(" . $r[0] . ")=" . $r[1];
                    if ($i < $last) echo "<br>";
                }
        }

        echo "<hr><div class='stats'>";

        if ($num_values > 0) {
            $avg = $sum / $num_values;
            echo "<p>Количество значений: <strong>$num_values</strong></p>";
            echo "<p>Сумма: <strong>" . number_format($sum, 3, '.', '') . "</strong></p>";
            echo "<p>Минимум: <strong>" . number_format($min_found, 3, '.', '') . "</strong></p>";
            echo "<p>Максимум: <strong>" . number_format($max_found, 3, '.', '') . "</strong></p>";
            echo "<p>Среднее: <strong>" . number_format($avg, 3, '.', '') . "</strong></p>";
        } else {
            echo "<p>Нет числовых значений</p>";
        }

        echo "</div>";

        ?>
    </main>

    <footer>
        Тип верстки: <strong><?php echo $type; ?></strong>
    </footer>
</body>

</html>