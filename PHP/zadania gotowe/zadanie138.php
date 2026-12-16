<?php
require_once __DIR__ . "/baza.php";
require_once __DIR__ ."/funkcje.php";

$polaczenie = polaczZBaza();

function walidujDaneUcznia(string $imie, string $nazwisko, string $wiek): string
{
    if ($imie === "" || $nazwisko === "") {
        return "Podaj imię i nazwisko.";
    }
    if (mb_strlen($imie, "UTF-8") > 50 || mb_strlen($nazwisko, "UTF-8") > 50) {
        return "Imię i nazwisko mogą mieć maksymalnie 50 znaków.";
    }
    if (filter_var($wiek, FILTER_VALIDATE_INT) === false) {
        return "Podany wiek nie jest liczbą całkowitą.";
    }
    if ((int)$wiek < 14 || (int)$wiek > 100) {
        return "Wiek musi być między 14 a 100.";
    }
    return "";
}

$bledy = [];
$blad = "";
$uczenDoEdycji = null;
$imieDodaj = "";
$nazwiskoDodaj = "";
$wiekDodaj = "";
$szukaj = trim($_GET["szukaj"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $akcja = $_POST["akcja"] ?? "";

    if ($akcja === "usun") {
        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            header("Location: zadanie137.php?status=brak");
            exit;
        }

        $stmt = mysqli_prepare($polaczenie, "DELETE FROM uczniowie WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $usunieto = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);

        header("Location: zadanie137.php?status=" . ($usunieto > 0 ? "usunieto" : "brak"));
        exit;
    }

    if ($akcja === "zapisz") {
        $id = filter_var($_POST["idEdytuj"] ?? "", FILTER_VALIDATE_INT);
        $imie = trim($_POST["imieEdytuj"] ?? "");
        $nazwisko = trim($_POST["nazwiskoEdytuj"] ?? "");
        $wiek = trim($_POST["wiekEdytuj"] ?? "");

        if ($id === false || $id <= 0) {
            header("Location: zadanie137.php?status=brak");
            exit;
        }

        $stmtSprawdz = mysqli_prepare($polaczenie, "SELECT id FROM uczniowie WHERE id = ?");
        mysqli_stmt_bind_param($stmtSprawdz, "i", $id);
        mysqli_stmt_execute($stmtSprawdz);
        $wynikSprawdz = mysqli_stmt_get_result($stmtSprawdz);
        $istnieje = mysqli_fetch_assoc($wynikSprawdz) !== null;
        mysqli_free_result($wynikSprawdz);
        mysqli_stmt_close($stmtSprawdz);

        if (!$istnieje) {
            header("Location: zadanie137.php?status=brak");
            exit;
        }

        $blad = walidujDaneUcznia($imie, $nazwisko, $wiek);

        if ($blad === "") {
            $wiekInt = (int)$wiek;
            $stmt = mysqli_prepare(
                $polaczenie,
                "UPDATE uczniowie SET imie = ?, nazwisko = ?, wiek = ? WHERE id = ?"
            );
            mysqli_stmt_bind_param($stmt, "ssii", $imie, $nazwisko, $wiekInt, $id);
            mysqli_stmt_execute($stmt);
            $zmieniono = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);

            header("Location: zadanie137.php?status=" . ($zmieniono > 0 ? "zapisano" : "brak_zmian"));
            exit;
        }

        $uczenDoEdycji = [
            "id" => $id,
            "imie" => $imie,
            "nazwisko" => $nazwisko,
            "wiek" => $wiek,
        ];
    } else {
        $imie = trim($_POST["imie"] ?? "");
        $nazwisko = trim($_POST["nazwisko"] ?? "");
        $wiek = trim($_POST["wiek"] ?? "");
        $imieDodaj = $imie;
        $nazwiskoDodaj = $nazwisko;
        $wiekDodaj = $wiek;

        if (!poprawnyTekst($imie)) {
            $bledy[] = "Podaj poprawne imię (maksymalnie 50 znaków).";
        }
        if (!poprawnyTekst($nazwisko)) {
            $bledy[] = "Podaj poprawne nazwisko (maksymalnie 50 znaków).";
        }
        if (!poprawnyWiek($wiek)) {
            $bledy[] = "Podaj poprawny wiek (liczba całkowita od 14 do 100).";
        }

        if (count($bledy) === 0) {
            $wiekInt = (int)$wiek;
            $stmt = mysqli_prepare(
                $polaczenie,
                "INSERT INTO uczniowie (imie, nazwisko, wiek) VALUES (?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "ssi", $imie, $nazwisko, $wiekInt);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: zadanie137.php?status=dodano");
            exit;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" && isset($_GET["edytuj"])) {
    $idEdycji = filter_var($_GET["edytuj"], FILTER_VALIDATE_INT);

    if ($idEdycji !== false && $idEdycji > 0) {
        $stmt = mysqli_prepare(
            $polaczenie,
            "SELECT id, imie, nazwisko, wiek FROM uczniowie WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $idEdycji);
        mysqli_stmt_execute($stmt);
        $wynikEdycji = mysqli_stmt_get_result($stmt);
        $uczenDoEdycji = mysqli_fetch_assoc($wynikEdycji);
        mysqli_free_result($wynikEdycji);
        mysqli_stmt_close($stmt);
    }
}

if ($szukaj !== "") {
    $fraza = "%" . $szukaj . "%";
    $sql = "SELECT id, imie, nazwisko, wiek FROM uczniowie
            WHERE imie LIKE ? OR nazwisko LIKE ?
            ORDER BY nazwisko ASC";
    $stmt = mysqli_prepare($polaczenie, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $fraza, $fraza);
} else {
    $sql = "SELECT id, imie, nazwisko, wiek FROM uczniowie ORDER BY nazwisko ASC";
    $stmt = mysqli_prepare($polaczenie, $sql);
}

mysqli_stmt_execute($stmt);
$wynik = mysqli_stmt_get_result($stmt);

$uczniowie = [];
while ($wiersz = mysqli_fetch_assoc($wynik)) {
    $uczniowie[] = $wiersz;
}
$liczbaWynikow = count($uczniowie);

mysqli_free_result($wynik);
mysqli_stmt_close($stmt);
mysqli_close($polaczenie);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uczniowie</title>
</head>
<body>
    <?php
    $status = $_GET["status"] ?? "";
    $komunikaty = [
        "dodano" => "Dodano ucznia.",
        "usunieto" => "Usunięto ucznia.",
        "brak" => "Nie znaleziono ucznia.",
        "zapisano" => "Zapisano zmiany.",
        "brak_zmian" => "Brak zmian.",
    ];

    if (isset($komunikaty[$status])) {
        echo bezpiecznyTekst($komunikaty[$status]) . "<br>";
    }
    if ($blad !== "") {
        echo bezpiecznyTekst($blad) . "<br>";
    }
    if (!empty($bledy)) {
        echo "<ul>";
        foreach ($bledy as $komunikatBledu) {
            echo "<li>" . bezpiecznyTekst($komunikatBledu) . "</li>";
        }
        echo "</ul>";
    }
    ?>

    <form method="get">
        <input type="text" name="szukaj"
               value="<?= bezpiecznyTekst($szukaj) ?>"
               placeholder="Szukaj po imieniu lub nazwisku">
        <button>Szukaj</button>
    </form>
    
    <br>

    <form method="post" action="zadanie137.php">
        <input type="text" name="imie" placeholder="Imię" value="<?= bezpiecznyTekst($imieDodaj) ?>" required>
        <input type="text" name="nazwisko" placeholder="Nazwisko" value="<?= bezpiecznyTekst($nazwiskoDodaj) ?>" required>
        <input type="number" name="wiek" placeholder="Wiek" value="<?= bezpiecznyTekst($wiekDodaj) ?>" required>
        <button>Dodaj ucznia</button>
    </form>

    <?php if ($liczbaWynikow === 0): ?>
        <p>Brak wyników.</p>
    <?php else: ?>
        <p>Znaleziono uczniów: <?= $liczbaWynikow ?></p>

        <?php foreach ($uczniowie as $uczen): ?>
            <div>
                <?= (int)$uczen["id"] ?>
                <?= bezpiecznyTekst($uczen["imie"]) ?>
                <?= bezpiecznyTekst($uczen["nazwisko"]) ?>
                <?= (int)$uczen["wiek"] ?>

                <a href="zadanie137.php?edytuj=<?= (int)$uczen["id"] ?>">Edytuj</a>

                <form method="post" action="zadanie137.php">
                    <input type="hidden" name="akcja" value="usun">
                    <input type="hidden" name="id" value="<?= (int)$uczen["id"] ?>">
                    <button type="submit" onclick="return confirm('Czy na pewno usunąć ucznia?')">Usuń</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($uczenDoEdycji !== null): ?>
        <form method="post" action="zadanie137.php">
            <input type="hidden" name="akcja" value="zapisz">
            <input type="hidden" name="idEdytuj" value="<?= (int)$uczenDoEdycji["id"] ?>">
            <input
                type="text"
                name="imieEdytuj"
                value="<?= bezpiecznyTekst($uczenDoEdycji["imie"]) ?>"
            >
            <input
                type="text"
                name="nazwiskoEdytuj"
                value="<?= bezpiecznyTekst($uczenDoEdycji["nazwisko"]) ?>"
            >
            <input
                type="number"
                name="wiekEdytuj"
                value="<?= (int)$uczenDoEdycji["wiek"] ?>"
            >
            <button type="submit">Zapisz zmiany</button>
        </form>
    <?php endif; ?>
</body>
</html>
