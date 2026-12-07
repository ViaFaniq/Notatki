<?php
function poprawnyTekst($tekst)
{
    $tekst = trim($tekst);

    if ($tekst === "") {
        return false;
    }
    if (mb_strlen($tekst, "UTF-8") > 50) {
        return false;
    }

    return true;
}

$imie = "";
$nazwisko = "";
$komunikat = "";
$blad = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $imie = isset($_POST["imie"]) && is_string($_POST["imie"]) ? trim($_POST["imie"]) : "";
    $nazwisko = isset($_POST["nazwisko"]) && is_string($_POST["nazwisko"]) ? trim($_POST["nazwisko"]) : "";

    if (poprawnyTekst($imie) && poprawnyTekst($nazwisko)) {
        $komunikat = "Dane poprawne.";
    } else {
        $blad = "Imię i nazwisko muszą być wypełnione i mieć maksymalnie 50 znaków.";
    }
}

$testy = [
    ["", "puste pole"],
    ["   ", "same spacje"],
    ["Anna", "poprawne imię"],
    ["Żaneta", "polskie znaki"],
    [str_repeat("a", 50), "50 znaków"],
    [str_repeat("a", 51), "51 znaków"],
];
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zadanie 125</title>
</head>
<body>
    <h1>Zadanie 125 – funkcja sprawdzająca tekst</h1>

    <?php if ($komunikat !== ""): ?>
        <p><?= htmlspecialchars($komunikat, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <?php if ($blad !== ""): ?>
        <p><?= htmlspecialchars($blad, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <form method="post" action="zad125.php">
        <input
            type="text"
            name="imie"
            placeholder="Imię"
            value="<?= htmlspecialchars($imie, ENT_QUOTES, "UTF-8") ?>"
        >
        <input
            type="text"
            name="nazwisko"
            placeholder="Nazwisko"
            value="<?= htmlspecialchars($nazwisko, ENT_QUOTES, "UTF-8") ?>"
        >
        <button type="submit">Sprawdź</button>
    </form>

    <h2>Przykładowe testy funkcji</h2>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Przypadek</th>
                <th>Wynik</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($testy as $test): ?>
                <tr>
                    <td><?= htmlspecialchars($test[1], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= poprawnyTekst($test[0]) ? "poprawny" : "niepoprawny" ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
