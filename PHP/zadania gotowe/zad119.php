<?php
$polaczenie = mysqli_connect("localhost", "root", "", "szkola");

$szukaj = trim($_GET["szukaj"] ?? "");

if ($szukaj !== "") {
    $wrzorzec = "%" . $szukaj . "%";
    $sql = "SELECT id, imie, nazwisko, wiek FROM uczniowie WHERE nazwisko  LIKE ? OR imie LIKE ? ORDER BY nazwisko ASC";

    $stmt = mysqli_prepare($polaczenie, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $wrzorzec, $wrzorzec);
    mysqli_stmt_execute($stmt);

    $wynik = mysqli_stmt_get_result($stmt);
    $LiczbaWynikow = mysqli_num_rows($wynik);
} else {
    $sql = "SELECT id, imie, nazwisko, wiek FROM uczniowie";

    $stmt = mysqli_prepare($polaczenie, $sql);
    mysqli_stmt_execute($stmt);

    $wynik = mysqli_stmt_get_result($stmt);
    $LiczbaWynikow = mysqli_num_rows($wynik);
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
    <form method="get">
        <input type="text" name="szukaj" value="<?= htmlspecialchars($szukaj, ENT_QUOTES, "UTF-8") ?>">
        <button>Szukaj</button>
    </form>

    <?php if ($LiczbaWynikow === 0): ?>
        <p>Brak wyników.</p>
    <?php else: ?>
        <p>Liczba wyników: <?= (int)$LiczbaWynikow ?></p>
        <?php foreach ($wynik as $wiersz): ?>
            <div>
                <?= (int)$wiersz["id"] ?>
                <?= htmlspecialchars($wiersz["imie"], ENT_QUOTES, "UTF-8") ?>
                <?= htmlspecialchars($wiersz["nazwisko"], ENT_QUOTES, "UTF-8") ?>
                <?= (int)$wiersz["wiek"] ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>