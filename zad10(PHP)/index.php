<?php
$conn = mysqli_connect("localhost", "inf03", "inf03pass", "szkolenia") or die("Błąd połączenia");

$zap1 = "SELECT kod, nazwa, cena FROM kursy ORDER BY cena ASC;";
$zap2 = "SELECT nazwa FROM kursy;";

$res1 = mysqli_query($conn, $zap1);
$res2 = mysqli_query($conn, $zap2);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Szkolenia i kursy</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>SZKOLENIA</h1>
    </header>

    <main>
        <section id="lewa">
            <table>
                <tr>
                    <th>Kurs</th>
                    <th>Nazwa</th>
                    <th>Cena</th>
                </tr>
                <?php
                while ($row = mysqli_fetch_array($res1)) {
                    echo "<tr>";
                    echo "<td><img src='" . $row["kod"] . ".jpg' alt='kurs'></td>";
                    echo "<td>" . $row["nazwa"] . "</td>";
                    echo "<td>" . $row["cena"] . "</td>";
                    echo "</tr>";
                }
                ?>
            </table>
        </section>

        <section id="prawa">
            <h2>Zapisy na kursy</h2>
            <form method="post">
                <label for="imie">Imię</label><br>
                <input type="text" name="imie" id="imie"><br>

                <label for="nazwisko">Nazwisko</label><br>
                <input type="text" name="nazwisko" id="nazwisko"><br>

                <label for="wiek">Wiek</label><br>
                <input type="number" name="wiek" id="wiek"><br>

                <label for="kurs">Rodzaj kursu</label><br>
                <select name="kurs" id="kurs">
                    <?php
                    while ($row = mysqli_fetch_array($res2)) {
                        echo "<option>" . $row["nazwa"] . "</option>";
                    }
                    ?>
                </select><br>

                <input type="submit" value="Dodaj dane">
            </form>

            <?php
            if (isset($_POST["imie"])) {
                $imie = $_POST["imie"];
                $nazwisko = $_POST["nazwisko"];
                $wiek = $_POST["wiek"];

                if ($imie == "" || $nazwisko == "" || $wiek == "") {
                    echo "<p>Wprowadź wszystkie dane</p>";
                } else {
                    $zap3 = "INSERT INTO uczestnicy VALUES (NULL, '$imie', '$nazwisko', '$wiek');";
                    mysqli_query($conn, $zap3);
                    echo "<p>Dane uczestnika $imie $nazwisko zostały dodane</p>";
                }
            }
            ?>
        </section>
    </main>

    <footer>
        <p>Stronę wykonał: 00000000000</p>
    </footer>
</body>
</html>
<?php
mysqli_close($conn);
?>
