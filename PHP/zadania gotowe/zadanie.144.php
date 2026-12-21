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

$sortowania = [
    "nazwisko_asc" => "nazwisko ASC",
    "nazwisko_desc" => "nazwisko DESC",
    "wiek_asc" => "wiek ASC",
    "wiek_desc" => "wiek DESC"
];

$opisySortowania = [
    "nazwisko_asc" => "Nazwisko od A do Z",
    "nazwisko_desc" => "Nazwisko od Z do A",
    "wiek_asc" => "Wiek rosnąco",
    "wiek_desc" => "Wiek malejąco"
];

$sort = $_GET["sort"] ?? "nazwisko_asc";
if (!is_string($sort) || !isset($sortowania[$sort])) {
    $sort = "nazwisko_asc";
}
$kolejnosc = $sortowania[$sort];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $akcja = $_POST["akcja"] ?? "";

    if ($akcja === "usun") {
        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            header("Location: zadanie140.php?status=brak");
            exit;
        }

        $stmt = mysqli_prepare($polaczenie, "DELETE FROM uczniowie WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $usunieto = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);

        header("Location: zadanie140.php?status=" . ($usunieto > 0 ? "usunieto" : "brak"));
        exit;
    }

    if ($akcja === "zapisz") {
        $id = filter_var($_POST["idEdytuj"] ?? "", FILTER_VALIDATE_INT);
        $imie = trim($_POST["imieEdytuj"] ?? "");
        $nazwisko = trim($_POST["nazwiskoEdytuj"] ?? "");
        $wiek = trim($_POST["wiekEdytuj"] ?? "");

        $bledy = sprawdzDaneUcznia($imie, $nazwisko, $wiek);
        if ($id === false || $id <= 0) {
            $bledy[] = "Niepoprawny identyfikator ucznia.";
        }

        if (count($bledy) === 0) {
            $stmtSprawdz = mysqli_prepare($polaczenie, "SELECT id FROM uczniowie WHERE id = ?");
            mysqli_stmt_bind_param($stmtSprawdz, "i", $id);
            mysqli_stmt_execute($stmtSprawdz);
            $wynikSprawdz = mysqli_stmt_get_result($stmtSprawdz);
            $istnieje = mysqli_fetch_assoc($wynikSprawdz) !== null;
            mysqli_free_result($wynikSprawdz);
            mysqli_stmt_close($stmtSprawdz);

            if (!$istnieje) {
                header("Location: zadanie140.php?status=brak");
                exit;
            }

            $wiekInt = (int)$wiek;
            $stmt = mysqli_prepare(
                $polaczenie,
                "UPDATE uczniowie SET imie = ?, nazwisko = ?, wiek = ? WHERE id = ?"
            );
            mysqli_stmt_bind_param($stmt, "ssii", $imie, $nazwisko, $wiekInt, $id);
            mysqli_stmt_execute($stmt);
            $zmieniono = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);

            header("Location: zadanie140.php?status=" . ($zmieniono > 0 ? "zapisano" : "brak_zmian"));
            exit;
        }

        $uczenDoEdycji = [
            "id" => ($id !== false && $id > 0) ? $id : 0,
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

        $bledy = sprawdzDaneUcznia($imie, $nazwisko, $wiek);

        if (count($bledy) === 0) {
            $wiekInt = (int)$wiek;
            $stmt = mysqli_prepare(
                $polaczenie,
                "INSERT INTO uczniowie (imie, nazwisko, wiek) VALUES (?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "ssi", $imie, $nazwisko, $wiekInt);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: zadanie140.php?status=dodano");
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
    $sql = "SELECT u.id, u.imie, u.nazwisko, u.wiek FROM uczniowie
            WHERE imie LIKE ? OR nazwisko LIKE ?
            ORDER BY $kolejnosc";
    $stmt = mysqli_prepare($polaczenie, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $fraza, $fraza);
} else {
    $sql = "SELECT u.id, u.imie, u.nazwisko, u.wiek FROM uczniowie ORDER BY $kolejnosc";
    $stmt = mysqli_prepare($polaczenie, $sql);
}

mysqli_stmt_execute($stmt);
$wynik = mysqli_stmt_get_result($stmt);

$uczniowie = [];
while ($wiersz = mysqli_fetch_assoc($wynik)) {
    $uczniowie[] = $wiersz;
}
$liczbaWynikow = count($uczniowie);
$liczbaPelnoletnich = liczbaPelnoletnich($uczniowie);
$liczbaNiepelnoletnich = $liczbaWynikow - $liczbaPelnoletnich;
$sredniWiek = sredniWiek($uczniowie);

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
        <select name="sort">
            <?php foreach ($opisySortowania as $klucz => $opis): ?>
                <option value="<?= bezpiecznyTekst($klucz) ?>" <?= $sort === $klucz ? "selected" : "" ?>>
                    <?= bezpiecznyTekst($opis) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button>Szukaj</button>
    </form>
    
    <br>

    <form method="post" action="zadanie140.php">
        <input type="text" name="imie" placeholder="Imię" value="<?= bezpiecznyTekst($imieDodaj) ?>" required>
        <input type="text" name="nazwisko" placeholder="Nazwisko" value="<?= bezpiecznyTekst($nazwiskoDodaj) ?>" required>
        <input type="number" name="wiek" placeholder="Wiek" value="<?= bezpiecznyTekst($wiekDodaj) ?>" required>
        <button>Dodaj ucznia</button>
    </form>

    <p>Liczba wyświetlanych uczniów: <?= (int)$liczbaWynikow ?></p>
    <p>Liczba pełnoletnich: <?= (int)$liczbaPelnoletnich ?></p>
    <p>Liczba niepełnoletnich: <?= (int)$liczbaNiepelnoletnich ?></p>
    <p>Średni wiek: <?= $sredniWiek === null ? "brak danych" : bezpiecznyTekst(number_format($sredniWiek, 2, ",", " ")) ?></p>

    <?php if ($liczbaWynikow === 0): ?>
        <p>Brak wyników.</p>
    <?php else: ?>
        <p>Znaleziono uczniów: <?= (int)$liczbaWynikow ?></p>

        <?php foreach ($uczniowie as $uczen): ?>
            <div>
                <?= (int)$uczen["id"] ?>
                <?= bezpiecznyTekst($uczen["imie"]) ?>
                <?= bezpiecznyTekst($uczen["nazwisko"]) ?>
                <?= (int)$uczen["wiek"] ?>

                <a href="zadanie140.php?edytuj=<?= (int)$uczen["id"] ?>">Edytuj</a>

                <form method="post" action="zadanie140.php">
                    <input type="hidden" name="akcja" value="usun">
                    <input type="hidden" name="id" value="<?= (int)$uczen["id"] ?>">
                    <button type="submit" onclick="return confirm('Czy na pewno usunąć ucznia?')">Usuń</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($uczenDoEdycji !== null): ?>
        <form method="post" action="zadanie140.php">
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
