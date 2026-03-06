<?php
$title = 'Коровкина К.Е. 241-351 ЛР1 PHP';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>

    <style>
        body {
            margin: 0;
            padding: 90px 0 60px;
            font-family: Arial;
            background: #f7f8fc
        }

        header {
            position: fixed;
            top: 0;
            width: 100%;
            height: 70px;
            background: #4b6cb7;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            height: 40px;
            background: #2f2f2f;
            color: #ddd;
            display: flex;
            align-items: center;
            justify-content: center
        }

        nav a {
            color: #fff;
            margin: 0 20px;
            text-decoration: none;
            font-size: 25px;
        }

        .active {
            color: #b83dde
        }

        main {
            padding: 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        img {
            width: 300px;
            height: 300px;
            margin: 20px;
            border-radius: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1)
        }

        table {
            border-collapse: collapse;
            margin-top: 15px;
        }

        td,
        th {
            border: 1px solid #aaa;
            padding: 50px;
            font-size: 40px;
        }

        .images {
            display: flex;
            justify-content: space-around;
        }

        h1 {
            text-align: center;
            font-size: 35px;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>

    <header>
        <nav>
            <a href="<?php $link = 'index.php';
                        $current_page = false;
                        $name = 'Главная';
                        echo $link; ?>" <?php if ($current_page) echo ' class="active"'; ?>><?php echo $name; ?></a>
            <a href="<?php $link = 'workshops.php';
                        $current_page = true;
                        $name = 'Мастер-классы';
                        echo $link; ?>" <?php if ($current_page) echo ' class="active"'; ?>><?php echo $name; ?></a>
            <a href="<?php $link = 'gallery.php';
                        $current_page = false;
                        $name = 'Примеры работ';
                        echo $link; ?>" <?php if ($current_page) echo ' class="active"'; ?>><?php echo $name; ?></a>
        </nav>
    </header>

    <main>

        <h1>Наши услуги</h1>

        <h2>Мы выполняем различные виды маникюра и дизайна ногтей. Используем качественные материалы,
            стерильные инструменты и современные техники. Каждая процедура выполняется индивидуально
            под клиента.</h2>
        <table>
            <?php echo '<tr><td>Процедура</td><td>Сложность</td><td>Цена</td></tr>'; ?>
            <tr>
                <td><?php echo 'Классический маникюр'; ?></td>
                <td><?php echo 'Лёгкая'; ?></td>
                <td><?php echo '1000₽'; ?></td>
            </tr>
            <tr>
                <td><?php echo 'Аппаратный маникюр'; ?></td>
                <td><?php echo 'Средняя'; ?></td>
                <td><?php echo '1300₽'; ?></td>
            </tr>
            <tr>
                <td><?php echo 'Дизайн ногтей'; ?></td>
                <td><?php echo 'Сложная'; ?></td>
                <td><?php echo 'от 500 ₽'; ?></td>
            </tr>
        </table>
        <div class="images">
            <img src="./images/nail_static2.png">
            <?php $img = (date('s') % 2) + 1;
            echo '<img src="./images/nail' . $img . '.png">'; ?>
        </div>
    </main>

    <footer>
        Сформировано <?php date_default_timezone_set("Europe/Moscow");
                        echo date('d.m.Y в H:i:s'); ?>
    </footer>

</body>

</html>