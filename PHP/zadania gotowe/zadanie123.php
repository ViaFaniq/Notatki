<?php
function dodaj($a, $b) {
    return $a + $b;
}

$liczba1 = $_POST["liczba1"] ? filter_var($_POST["liczba1"], FILTER_VALIDATE_INT) : 0;
$liczba2 = $_POST["liczba2"] ? filter_var($_POST["liczba2"], FILTER_VALIDATE_INT) : 0;

$wynik = dodaj($liczba1, $liczba2);
echo $wynik;
if ($wynik == 10) {
    echo"<br>";
    echo " Wynik jest równy 10";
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
        <input type="number" name="liczba1">
        <input type="number" name="liczba2">
        <button type="submit">Dodaj</button>
    </form>
</body>
</html>