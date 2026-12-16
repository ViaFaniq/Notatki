<?php 
$imiona = ["Jan", "Anna", "Piotr", "Katarzyna", "Michał"];

foreach ($imiona as $imie) {
    echo htmlspecialchars($imie, ENT_QUOTES, 'UTF-8') . "<br>";
}

$imiona[] = "Marek";
$imiona[] = "Dawid";

$wiekO = [25, 30, 22, 28, 35, 40, 27];

foreach ($wiekO as $wiek) {
    if ($wiek > 18) {
        echo htmlspecialchars($wiek, ENT_QUOTES, 'UTF-8') . "<br>";
        count($wiekO);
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
    <ul>
        <?php foreach ($imiona as $imie) { ?>
            <li><?php echo htmlspecialchars($imie, ENT_QUOTES, 'UTF-8'); ?></li>
        <?php } ?>
    </ul>
</body>
</html>

