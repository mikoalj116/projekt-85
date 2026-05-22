<html lang="pl">
    <head>
        <meta charset="utf-8">
        <title>sprawdzanie wieku </title>
    </head>
    <body>
        <form method="POST" action="">
            <input type="date" name="dataUr">
            <input type="submit" value="Sprawdz">
        </form>
        <p id="wynik">
            <?php
                if (isset($_POST['wiek'])) {
                    $wiek = (int)$_POST['wiek'];
                    echo "Twoj wiek to:" . $wiek . "lat.<br><br>";
                    if ($wiek >= 18) {
                        echo "Mozesz legalnie jezdzic autem.<br>";
                    } else {
                        echo "Nie masz 18 lat, więc nie możesz jeszcze jezdzic autem.<br>";
                    }
                    if ($wiek >= 35) {
                        echo "Mozesz rowniez kandydowac na Prezydenta RP";
                    }
                }
            ?>
        </p>
    </body>
</html>
