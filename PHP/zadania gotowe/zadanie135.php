<?php
$uczniowie = [
    ["imie" => "Jan", "nazwisko" => "Kowalski", "wiek" => 20],
    ["imie" => "Anna", "nazwisko" => "Nowak", "wiek" => 17],
    ["imie" => "Piotr", "nazwisko" => "Wiśniewski", "wiek" => 22],
];

foreach ($uczniowie as $uczen) {
    echo "<br>" . htmlspecialchars($uczen['imie'], ENT_QUOTES, 'UTF-8') . " " . htmlspecialchars($uczen['nazwisko'], ENT_QUOTES, 'UTF-8') . " ma " . htmlspecialchars($uczen['wiek'], ENT_QUOTES, 'UTF-8') . " lat.";
}

#$uczniowie[] = ["imie" => "Katarzyna", "nazwisko" => "Lewandowska", "wiek" => 19];
echo "<br>" . count($uczniowie) . "<br>";

foreach ($uczniowie as $uczen) {
    echo "Uczniowie Powyżej 18 lat: ";
    if ($uczen['wiek'] >= 18) {
        echo "<br>" . htmlspecialchars($uczen['imie'], ENT_QUOTES, 'UTF-8') . " " . htmlspecialchars($uczen['nazwisko'], ENT_QUOTES, 'UTF-8') . " ma " . htmlspecialchars($uczen['wiek'], ENT_QUOTES, 'UTF-8') . " lat.";
    }
}

function liczbaPelnoletnich($uczniowie) {
    $licznik = 0;
    foreach ($uczniowie as $uczen) {
        if ($uczen['wiek'] >= 18) {
            $licznik++;
        }
    }
    return $licznik;
}

function sredniWiek($uczniowie) {
    $suma = 0;
    $licznik = count($uczniowie);
    foreach ($uczniowie as $uczen) {
        $suma += $uczen['wiek'];
    }
    return $licznik > 0 ? $suma / $licznik : 0;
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
    <p>Liczba pełnoletnich uczniów: <?php echo liczbaPelnoletnich($uczniowie); ?></p>
    <p>Średni wiek uczniów: <?php echo sredniWiek($uczniowie); ?></p>
</body>
</html>