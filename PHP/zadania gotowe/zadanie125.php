<?php
function poprawnyTekst($tekst) {
    $tekst = trim($tekst);
    if ($tekst == "") {
        return false;
    } else if (mb_strlen($tekst) > 50) {
        return false;
    } else {
        return true;
    }
}

if (poprawnyTekst($_POST["imie"]) === true && poprawnyTekst($_POST["nazwisko"]) === true) {
    echo "Dane są poprawne";
} else {
    echo "Dane są niepoprawne";
}

?>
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
        <input type="text" name="nazwisko">
        <button type="submit">Sprddawdź</button>
    </form>
</body>
</html>