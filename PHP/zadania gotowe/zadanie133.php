<?php
$uczen = [
    "imie" => "Jan",
    "nazwisko" => "Kowalski",
    "wiek" => 20,
];

echo $uczen["imie"]." ".$uczen["nazwisko"]." ma ".$uczen["wiek"]." lat.";

if ($uczen["wiek"] >= 18) {
    foreach ($uczen as $klucz => $wartosc) {
        echo "<br>".htmlspecialchars($klucz, ENT_QUOTES, 'UTF-8').": ".htmlspecialchars($wartosc, ENT_QUOTES, 'UTF-8');
    }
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
    
</body>
</html>