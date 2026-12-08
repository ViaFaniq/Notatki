<?php
function poprawnyWiek($wiek) {
    $liczba = filter_var($wiek, FILTER_VALIDATE_INT);

    if ($liczba === false) {
        return false;
    } else if ($liczba < 14 || $liczba > 100) {
        return false;
    } else {
        return true;
    }
}

if (poprawnyWiek($_POST["wiek"])) {
    echo "Wiek jest poprawny";
} else {
    echo "Wiek jest niepoprawny";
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
        <input type="number" name="wiek">
        <button type="submit">Sprawdź</button>
    </form>
</body>
</html>