<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name="imie">
        <input type="text" name="nazwisko" >
        <button type="submit">Sprawdź</button>
    </form>
</body>
</html>

<?php 
require __DIR__ . "/funkcje.php";

echo bezpiecznyTekst($_POST["imie"]) . " ";
echo bezpiecznyTekst($_POST["nazwisko"]);
?>