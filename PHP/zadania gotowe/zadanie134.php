<?php
$uczniowie = [
    ["imie" => "Jan", "nazwisko" => "Kowalski", "wiek" => 20],
    ["imie" => "Anna", "nazwisko" => "Nowak", "wiek" => 17],
    ["imie" => "Piotr", "nazwisko" => "Wiśniewski", "wiek" => 22],
];

#echo $uczniowie[0]['imie'];

foreach ($uczniowie as $uczen) {
    echo "<br>" . htmlspecialchars($uczen['imie'], ENT_QUOTES, 'UTF-8') . " " . htmlspecialchars($uczen['nazwisko'], ENT_QUOTES, 'UTF-8') . " ma " . htmlspecialchars($uczen['wiek'], ENT_QUOTES, 'UTF-8') . " lat.";
}

$uczniowie[] = ["imie" => "Katarzyna", "nazwisko" => "Lewandowska", "wiek" => 19];
echo "<br>" . count($uczniowie) . "<br>";

foreach ($uczniowie as $uczen) {
    echo "Uczniowie Powyżej 18 lat: ";
    if ($uczen['wiek'] >= 18) {
        echo "<br>" . htmlspecialchars($uczen['imie'], ENT_QUOTES, 'UTF-8') . " " . htmlspecialchars($uczen['nazwisko'], ENT_QUOTES, 'UTF-8') . " ma " . htmlspecialchars($uczen['wiek'], ENT_QUOTES, 'UTF-8') . " lat.";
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