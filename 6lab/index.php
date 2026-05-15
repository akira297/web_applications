<?php
function randFloat()
{
    return mt_rand(0, 10000) / 100;
}

$A = randFloat();
$B = randFloat();
$C = randFloat();

$FIO = $_GET['fio'] ?? '';
$GROUP = $_GET['group'] ?? '';

if (isset($_POST['A'])) {

    $FIO = $_POST['FIO'];
    $GROUP = $_POST['GROUP'];
    $ABOUT = $_POST['ABOUT'];

    $A = floatval(str_replace(',', '.', $_POST['A']));
    $B = floatval(str_replace(',', '.', $_POST['B']));
    $C = floatval(str_replace(',', '.', $_POST['C']));

    $TASK = $_POST['TASK'];
    $USER = str_replace(',', '.', $_POST['RESULT']);

    switch ($TASK) {
        case "mean":
            $res = round(($A + $B + $C) / 3, 2);
            $taskName = "Среднее арифметическое";
            break;

        case "perim":
            $res = $A + $B + $C;
            $taskName = "Периметр треугольника";
            break;

        case "area":
            if ($A + $B <= $C || $A + $C <= $B || $B + $C <= $A) {
                $res = "Треугольник не существует";
            } else {
                $p = ($A + $B + $C) / 2;
                $res = round(sqrt($p * ($p - $A) * ($p - $B) * ($p - $C)), 2);
            }
            $taskName = "Площадь треугольника";
            break;

        case "volume":
            $res = $A * $B * $C;
            $taskName = "Объем параллелепипеда";
            break;

        case "max":
            $res = max($A, $B, $C);
            $taskName = "Максимум";
            break;

        case "min":
            $res = min($A, $B, $C);
            $taskName = "Минимум";
            break;
    }

    if ($USER == '') {
        $status = "Задача самостоятельно решена не была";
    } else if (is_numeric($res) && abs($USER - $res) < 0.01) {
        $status = "Тест пройден";
    } else {
        $status = "Ошибка: тест не пройден";
    }
?>
    <!DOCTYPE html>
    <html>

    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="./css/style.css">
    </head>

    <body>

        <div class="card">
            <h2>Результат теста</h2>

            <p><b>ФИО:</b> <?= $FIO ?></p>
            <p><b>Группа:</b> <?= $GROUP ?></p>

            <p><b>О себе:</b><br><?= $ABOUT ?></p>

            <p><b>Тип задачи:</b> <?= $taskName ?></p>
            <p><b>A:</b> <?= $A ?>, <b>B:</b> <?= $B ?>, <b>C:</b> <?= $C ?></p>

            <p><b>Ваш ответ:</b> <?= ($USER == '' ? '—' : $USER) ?></p>
            <p><b>Ответ программы:</b> <?= $res ?></p>

            <p class="status"><?= $status ?></p>

            <?php
            if (isset($_POST['send_mail'])) {
                if (filter_var($_POST['MAIL'], FILTER_VALIDATE_EMAIL)) {
                    mail($_POST['MAIL'], "Результат теста", "Результат: " . $res);
                    echo "<p>Результаты отправлены на " . $_POST['MAIL'] . "</p>";
                } else {
                    echo "<p class='error'>Некорректный email</p>";
                }
            }

            if ($_POST['view'] == 'browser') {
                echo '<a href="?fio=' . $FIO . '&group=' . $GROUP . '" class="btn">Повторить тест</a>';
            }
            ?>

        </div>

    </body>

    </html>

<?php
} else {
?>
    <!DOCTYPE html>
    <html>

    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="./css/style.css">
    </head>

    <body>

        <div class="form-box">
            <form method="post">

                <div class="row"><label>ФИО</label><input name="FIO" value="<?= $FIO ?>"></div>
                <div class="row"><label>Группа</label><input name="GROUP" value="<?= $GROUP ?>"></div>

                <div class="row"><label>A</label><input name="A" value="<?= $A ?>"></div>
                <div class="row"><label>B</label><input name="B" value="<?= $B ?>"></div>
                <div class="row"><label>C</label><input name="C" value="<?= $C ?>"></div>

                <div class="row"><label>Ответ</label><input name="RESULT"></div>

                <div class="row">
                    <label>Задача</label>
                    <select name="TASK">
                        <option value="area">Площадь треугольника</option>
                        <option value="perim">Периметр</option>
                        <option value="volume">Объем</option>
                        <option value="mean">Среднее</option>
                        <option value="max">Макс</option>
                        <option value="min">Мин</option>
                    </select>
                </div>

                <div class="row"><label>О себе</label><textarea name="ABOUT"></textarea></div>

                <div class="row">
                    <label>Отправить на email</label>
                    <input type="checkbox" name="send_mail" onclick="
                      let row = this.parentElement.nextElementSibling;
                        row.style.display = this.checked ? 'flex' : 'none';">
                </div>

                <div class="row"><label>Email</label><input name="MAIL" type="email"></div>

                <div class="row">
                    <label>Версия</label>
                    <select name="view">
                        <option value="browser">Браузер</option>
                        <option value="print">Печать</option>
                    </select>
                </div>

                <button>Проверить</button>

            </form>
        </div>

    </body>

    </html>
<?php } ?>