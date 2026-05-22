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

            while ($row = mysqli_fetch_assoc($result2)) {
            $oldyoung = "{$row['Najstarszy']} - {$row['Najmlodszy']}";
            }

$query4 = "SELECT maturzysta_id, AVG(punkty) AS Wynik FROM wynik GROUP BY maturzysta_id ORDER BY Wynik DESC LIMIT 1;";
            
            $result3 = mysqli_query($conn, $query4);

            while ($row = mysqli_fetch_assoc($result3)) {
            $bestscore = $row["Wynik"] . "%";
            }

$query4changed = "SELECT maturzysta_id, AVG(punkty) AS Wynik FROM wynik GROUP BY maturzysta_id ORDER BY Wynik ASC LIMIT 1;";
            
            $result4 = mysqli_query($conn, $query4changed);

            while ($row = mysqli_fetch_assoc($result4)) {
            $worstscore = $row["Wynik"] . "%";
            }


$query1 = "SELECT id, imie, nazwisko FROM maturzysta WHERE szkola = 'T3' ORDER BY nazwisko ASC;";

    $result5 = mysqli_query($conn, $query1);
    $list = "";
    while ($row = mysqli_fetch_assoc($result5)) {
        $list .= "<a href='wynik.php?id={$row['id']}'>{$row['id']}. {$row['imie']} {$row['nazwisko']}</a><br>";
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
        <h3>Wybierz ucznia z listy:</h3>
        <?php echo $list ?>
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