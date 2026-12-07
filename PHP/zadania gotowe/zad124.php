<?php
function poprawnyWiek($wiek)
{
    $liczba = filter_var($wiek, FILTER_VALIDATE_INT);

    if ($liczba === false) {
        return false;
    }
    if ($liczba < 14 || $liczba > 100) {
        return false;
    }

    return true;
}

$wiek = "";
$komunikat = "";
$blad = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $wiek = isset($_POST["wiek"]) && is_string($_POST["wiek"]) ? trim($_POST["wiek"]) : "";

    if (poprawnyWiek($wiek)) {
        $komunikat = "Wiek jest poprawny.";
    } else {
        $blad = "Wiek jest niepoprawny. Podaj liczbę całkowitą od 14 do 100.";
    }
}

$testy = [13, 14, 18, 100, 101, "abc", "18.5", ""];
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zadanie 124</title>
</head>
<body>
    <h1>Zadanie 124 – funkcja sprawdzająca wiek</h1>

    <?php if ($komunikat !== ""): ?>
        <p><?= htmlspecialchars($komunikat, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <?php if ($blad !== ""): ?>
        <p><?= htmlspecialchars($blad, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <form method="post" action="zad124.php">
        <input
            type="text"
            name="wiek"
            placeholder="Wiek"
            value="<?= htmlspecialchars($wiek, ENT_QUOTES, "UTF-8") ?>"
        >
        <button type="submit">Sprawdź</button>
    </form>

    <h2>Przykładowe testy funkcji</h2>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Wartość</th>
                <th>Wynik</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($testy as $test): ?>
                <tr>
                    <td>
                        <?= $test === "" ? "(puste pole)" : htmlspecialchars((string)$test, ENT_QUOTES, "UTF-8") ?>
                    </td>
                    <td><?= poprawnyWiek($test) ? "poprawny" : "niepoprawny" ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
