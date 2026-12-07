<?php
function dodaj($a, $b)
{
    return $a + $b;
}

$wynik = dodaj(5, 3);

$liczba1 = "";
$liczba2 = "";
$suma = null;
$blad = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $liczba1 = isset($_POST["liczba1"]) && is_string($_POST["liczba1"]) ? trim($_POST["liczba1"]) : "";
    $liczba2 = isset($_POST["liczba2"]) && is_string($_POST["liczba2"]) ? trim($_POST["liczba2"]) : "";
    $a = filter_var($liczba1, FILTER_VALIDATE_INT);
    $b = filter_var($liczba2, FILTER_VALIDATE_INT);

    if ($a === false || $b === false) {
        $blad = "Obie wartości muszą być liczbami całkowitymi.";
    } else {
        $suma = dodaj($a, $b);
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zadanie 123</title>
</head>
<body>
    <h1>Zadanie 123 – zwracanie wyniku przez return</h1>

    <p>Wynik dodaj(5, 3): <?php echo (int)$wynik; ?></p>
    <p>Wynik dodaj(10, 20): <?php echo (int)dodaj(10, 20); ?></p>

    <?php if ($blad !== ""): ?>
        <p><?= htmlspecialchars($blad, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <?php if ($suma !== null): ?>
        <p>Suma: <?= (int)$suma ?></p>
        <?php if ($suma === 10): ?>
            <p>Suma wynosi 10.</p>
        <?php endif; ?>
    <?php endif; ?>

    <form method="post" action="zad123.php">
        <input
            type="number"
            name="liczba1"
            placeholder="Pierwsza liczba"
            value="<?= htmlspecialchars($liczba1, ENT_QUOTES, "UTF-8") ?>"
        >
        <input
            type="number"
            name="liczba2"
            placeholder="Druga liczba"
            value="<?= htmlspecialchars($liczba2, ENT_QUOTES, "UTF-8") ?>"
        >
        <button type="submit">Dodaj</button>
    </form>
</body>
</html>
