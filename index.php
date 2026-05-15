<?php

function linkGen($x)
{
    $url = "?content=$x";

    if (isset($_GET['type'])) {
        $url .= "&type=" . $_GET['type'];
    }

    return ($x <= 9) ? "<a href='$url' class='n'>$x</a>" : $x;
}

function tableView()
{
    $c = $_GET['content'] ?? null;

    echo "<div class='wrap'><table>";

    if (!$c) {
        for ($i = 2; $i <= 9; $i++) {
            echo "<tr>";
            for ($j = 2; $j <= 9; $j++) {
                echo "<td>" . linkGen($i) . "×" . linkGen($j) . "=" . linkGen($i * $j) . "</td>";
            }
            echo "</tr>";
        }
    } else {
        for ($j = 2; $j <= 9; $j++) {
            echo "<tr><td>" . linkGen($c) . "×" . linkGen($j) . "=" . linkGen($c * $j) . "</td></tr>";
        }
    }

    echo "</table></div>";
}

function divView()
{
    $c = $_GET['content'] ?? null;

    echo "<div class='flex'>";

    if (!$c) {
        for ($i = 2; $i <= 9; $i++) {
            echo "<div class='box'>";
            for ($j = 2; $j <= 9; $j++) {
                echo "<p>" . linkGen($i) . "×" . linkGen($j) . "=" . linkGen($i * $j) . "</p>";
            }
            echo "</div>";
        }
    } else {
        echo "<div class='box'>";
        for ($j = 2; $j <= 9; $j++) {
            echo "<p>" . linkGen($c) . "×" . linkGen($j) . "=" . linkGen($c * $j) . "</p>";
        }
        echo "</div>";
    }

    echo "</div>";
}

/* ❗ ВАЖНО: теперь null */
$type = $_GET['type'] ?? null;
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: Verdana;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
        }

        .container {
            background: white;
            margin: 30px;
            padding: 20px;
            width: 900px;
            border-radius: 10px;
        }

        h3 {
            text-align: center;
        }

        /* ЛЕЙАУТ */
        .layout {
            display: flex;
            gap: 20px;
        }

        /* ЛЕВОЕ МЕНЮ */
        .side-menu {
            width: 140px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .side-menu a {
            padding: 7px;
            background: #e2e8f0;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            color: black;
        }

        .sel {
            background: orange !important;
            color: white;
        }

        /* ЗАГОЛОВКИ */
        .menu-title {
            text-align: center;
            font-size: 12px;
            color: #64748b;
            margin-top: 10px;
        }

        /* КОНТЕНТ */
        .content {
            flex: 1;
        }

        /* ЧИСЛА */
        .n {
            background: teal;
            color: white;
            padding: 3px 6px;
            border-radius: 4px;
        }

        /* TABLE */
        .wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid black;
        }

        td {
            padding: 6px;
            text-align: center;
            white-space: nowrap;
            border: 1px solid black;
        }

        /* DIV */
        .flex {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .box {
            border: 1px solid #ccc;
            padding: 8px;
            border-radius: 6px;
            width: 120px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 10px;
        }
    </style>

</head>

<body>

    <div class="container">

        <h3>Таблица умножения</h3>

        <div class="layout">

            <!-- ЛЕВОЕ МЕНЮ -->
            <div class="side-menu">

                <div class="menu-title">Верстка</div>
                <a href="?type=table" class="<?= $type === 'table' ? 'sel' : '' ?>">Table</a>
                <a href="?type=div" class="<?= $type === 'div' ? 'sel' : '' ?>">Div</a>

                <div class="menu-title">Таблица</div>
                <a href="?" class="<?= !isset($_GET['content']) ? 'sel' : '' ?>">All</a>

                <?php
                for ($i = 2; $i <= 9; $i++) {
                    echo "<a class='" . ((isset($_GET['content']) && $_GET['content'] == $i) ? 'sel' : '') .
                        "' href='?content=$i" . ($type ? "&type=$type" : "") . "'>$i</a>";
                }
                ?>

            </div>

            <!-- КОНТЕНТ -->
            <div class="content">
                <?php
                if (!$type || $type == 'table') tableView();
                else divView();
                ?>
            </div>

        </div>

        <div class="footer">
            <?php
            echo ($type === 'div' ? 'Div' : 'Table') . " | ";
            echo isset($_GET['content']) ? "Column " . $_GET['content'] : "Full table";
            echo " | " . date("d.m.Y H:i:s");
            ?>
        </div>

    </div>

</body>

</html>