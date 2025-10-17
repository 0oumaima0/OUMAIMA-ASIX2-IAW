<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Formulari de contacte</title>
</head>
<body>
    <h2>Contacta amb nosaltres</h2>
    <form method="POST" action="">
        Nom: <input type="text" name="nom" required><br><br>
        Cognoms: <input type="text" name="cognoms" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Missatge: <textarea name="missatge" required></textarea><br><br>
        <input type="submit" value="Enviar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nom = htmlspecialchars($_POST["nom"]);
        $email = htmlspecialchars($_POST["email"]);
        echo "<p>Missatge rebut, $nom. Gràcies per contactar. Et respondrem a $email.</p>";
    }
    ?>
</body>
</html>
