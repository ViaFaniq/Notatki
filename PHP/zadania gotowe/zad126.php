<?php
function bezpiecznyTekst($tekst)
{
    return htmlspecialchars($tekst, ENT_QUOTES, "UTF-8");
}

$imie = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $imie = isset($_POST["imie"]) && is_string($_POST["imie"]) ? trim($_POST["imie"]) : "";
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zadanie 126</title>
</head>
<body>
    <h1>Zadanie 126 – funkcja bezpiecznego wyświetlania tekstu</h1>

    <p>Wartość z formularza: <?= bezpiecznyTekst($imie) ?></p>
    <p>Przykład: <?= bezpiecznyTekst('<b>Anna</b> & "cytat"') ?></p>
    <p>Wpisz np. &lt;b&gt;Anna&lt;/b&gt;, znak &amp; lub cudzysłów, aby sprawdzić zabezpieczenie.</p>

    <form method="post" action="zad126.php">
        <input
            type="text"
            name="imie"
            placeholder="Imię"
            value="<?= bezpiecznyTekst($imie) ?>"
        >
        <button type="submit">Wyślij</button>
    </form>
</body>
</html>
