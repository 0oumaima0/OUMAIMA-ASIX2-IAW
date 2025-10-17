<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Conversor EUR/USD</title>
</head>
<body>
    <h2>Conversor de divises</h2>
    <form method="POST" action="">
        Quantitat: <input type="number" step="0.01" name="quantitat" required><br><br>
        <label><input type="radio" name="conversio" value="eur_to_usd" required> Euros → Dòlars</label><br>
        <label><input type="radio" name="conversio" value="usd_to_eur"> Dòlars → Euros</label><br><br>
        <input type="submit" value="Convertir">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $q = floatval($_POST["quantitat"]);
        $conversio = $_POST["conversio"];
        $taxa = 1.1; // valor aproximat

        if ($conversio == "eur_to_usd") {
            $resultat = $q * $taxa;
            echo "<p>$q € = $resultat $</p>";
        } else {
            $resultat = $q / $taxa;
            echo "<p>$q $ = $resultat €</p>";
        }
    }
    ?>
</body>
</html>
