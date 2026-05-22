<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "matura";

$conn = mysqli_connect($host,$user,$pass,$db);

$query2 = "SELECT DISTINCT przedmiot FROM arkusz;";

            $result = mysqli_query($conn, $query2);
            $subjects = "";
            while ($row = mysqli_fetch_array($result)) {
            $subjects .= $row['przedmiot'] . " ";
            }

$query3 = "SELECT MIN(rok) AS Najstarszy, MAX(rok) AS Najmlodszy FROM arkusz;";

            $result2 = mysqli_query($conn, $query3);

            while ($row2 = mysqli_fetch_assoc($result2)) {
            $oldyoung = "{$row2['Najstarszy']} - {$row2['Najmlodszy']}";
            }

$query4 = "SELECT maturzysta_id, AVG(punkty) AS Wynik FROM wynik GROUP BY maturzysta_id ORDER BY Wynik DESC LIMIT 1;";
            
            $result3 = mysqli_query($conn, $query4);

            while ($row3 = mysqli_fetch_assoc($result3)) {
            $bestscore = $row3["Wynik"] . "%";
            }

$query4changed = "SELECT maturzysta_id, AVG(punkty) AS Wynik FROM wynik GROUP BY maturzysta_id ORDER BY Wynik ASC LIMIT 1;";
            
            $result4 = mysqli_query($conn, $query4changed);

            while ($row4 = mysqli_fetch_assoc($result4)) {
            $worstscore = $row4["Wynik"] . "%";
            }


$id_from_get = (int)($_GET["id"] ?? 0);
$individual_score = "";

$query5 = "SELECT a.rok, a.sesja, a.przedmiot, w.punkty, imie, nazwisko FROM arkusz a JOIN wynik w ON a.symbol = w.symbol JOIN maturzysta m ON m.id = w.maturzysta_id WHERE w.maturzysta_id = $id_from_get;";

$result5 = mysqli_query($conn, $query5);

while ($row5 = mysqli_fetch_assoc($result5)) {
    $name = $row5["imie"];
    $surname = $row5["nazwisko"];
    $individual_score .= 
     "  <h3>{$row5['rok']} {$row5['sesja']}</h3>
        <p style='text-align:left'>{$row5['przedmiot']}: {$row5['punkty']}</p>";
}

?>
<!DOCTYPE HTML>
<html lang="pl">
<head>
    <meta chatset="utf-8">
    <title>Matura</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
<header>
    <h1>System informacji dla maturzystów</h1>
</header>

    
<main>
    <div id="left">
        <img src="Ma.jpg" alt="Matura"><br>
        <img src="Tu.jpg" alt="Matura"><br>
        <img src="Ra.jpg" alt="Matura">
    </div> 

    <div id="right">
    <section id="right-top">
        <?php echo "<h1>".$name . " " . $surname."</h1>" . "<br>" . $individual_score ?>
    </section>

    <section id="right-bottom">
        <div class="nd-sect-div">
            <p>Przedmioty</p>
            <?php echo $subjects ?>
        </div>
        
        <div class="nd-sect-div">
            <p>Lata</p>
            <?php echo $oldyoung ?>
        </div>
        <div class="nd-sect-div">
            <p>Najlepszy wynik</p>
            <?php echo $bestscore ?>
        </div>
        <div class="nd-sect-div">
            <p>Najgorszy wynik</p>
            <?php echo $worstscore ?>
        </div>
    </section>
    </div>
</main>

<footer>
    <p>
        Stronę wykonał: Kacper Krawczyk
    </p>
</footer>
</body>

<?php
mysqli_close($conn);
?>

</html>