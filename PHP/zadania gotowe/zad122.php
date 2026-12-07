<?php
function przedstaw($imie, $wiek)
{
    echo htmlspecialchars($imie, ENT_QUOTES, "UTF-8") . " ma " . (int)$wiek . " lat";
}

$imie = "";
$wiek = "";
$blad = "";
$pokazWynik = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $imie = isset($_POST["imie"]) && is_string($_POST["imie"]) ? trim($_POST["imie"]) : "";
    $wiek = isset($_POST["wiek"]) && is_string($_POST["wiek"]) ? trim($_POST["wiek"]) : "";
    $wiekLiczba = filter_var($wiek, FILTER_VALIDATE_INT);

    if ($imie === "") {
        $blad = "Podaj imię.";
    } elseif ($wiekLiczba === false) {
        $blad = "Wiek musi być liczbą całkowitą.";
    } else {
        $pokazWynik = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zadanie 122</title>
</head>
<body>
    <h1>Zadanie 122 – funkcja z parametrami</h1>

    <p><?php przedstaw("Adam", 18); ?></p>
    <p><?php przedstaw("Anna", 17); ?></p>

    <?php if ($blad !== ""): ?>
        <p><?= htmlspecialchars($blad, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <?php if ($pokazWynik): ?>
        <p><?php przedstaw($imie, $wiekLiczba); ?></p>
    <?php endif; ?>

    <form method="post" action="zad122.php">
        <input
            type="text"
            name="imie"
            placeholder="Imię"
            value="<?= htmlspecialchars($imie, ENT_QUOTES, "UTF-8") ?>"
        >
        <input
            type="number"
            name="wiek"
            placeholder="Wiek"
            value="<?= htmlspecialchars($wiek, ENT_QUOTES, "UTF-8") ?>"
        >
        <button type="submit">Pokaż</button>
    </form>
</body>
</html>
