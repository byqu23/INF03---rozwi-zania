<?php
$conn = mysqli_connect("localhost","inf03","inf03pass","szkolenia") or die;
$zap1 = "SELECT kod, nazwa, cena FROM kursy ORDER BY cena ASC;";
$zap2 = "SELECT nazwa FROM kursy;";


$res1 =mysqli_query($conn, $zap1) or die(mysqli_error($conn));
$res2 = mysqli_query($conn, $zap2) or die(mysqli_error($conn));

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Szkolenia i kursy</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>SZKOLENIA</h1>
    </header>
<main>
    <section id= "lewa">
    <table>
        <tr>
            <td>Kurs</td> <td>Nazwa</td> <td>Cena</td>
        </tr>
        <?php
        //skrypt 1
            foreach($res1 as $row1) {
            echo"<tr>";    
            echo "<td>".$row1["kod"]."</td>";
            echo "<td>".$row1["nazwa"]."</trd";
            echo "<td>".$row1["cena"]."</td>";
            
            echo"/<tr>";    
            };
        ?>
    </table>
    </section>
    <section id="prawa">
        <h2>Zapisy na kursy</h2>
            <form  method="post">
                <label for="imie">Imię</label>
                <input type="text" name="imie" id="">
                 <label for="">Nazwisko</label>
                 <input type="text" name="nazwisko" id="">                   
                 <label for="">Wiek</label>
                 <input type="number" name="wiek" id="">   
                 <label for="">Rodzaj kursu</label>
                 <select name="lista" >
                     <!-- lista rozwijana z skrypu 2 -->
                    <!-- option -->
                        <?php
                            foreach($res2 as $row2) {
                                echo "<option>".$row2["nazwa"]."</option>";
                            }  



                         ?>
                 </select>
                  <input type="submit" value="Dodaj dane">
                </form>
                <!-- cos tu skrypt 3 odpala jebane gówno -->
                    <?php 
                         if(isset($_POST["imie"])){
                            echo"1";
                         }
                         else {
                            echo"2";
                         }                            
                  
                   ?>     

    </section>
</main>
    <footer>
    <p>Stronę wykonał:Bartosz Kaczorek</p>
    </footer>
</body>
</html>

<?php 
mysqli_close($conn)
?>