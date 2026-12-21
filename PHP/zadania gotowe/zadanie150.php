<?php
// Dołączenie plików pomocniczych: połączenie z bazą i funkcje walidacji/pomocnicze.
require_once __DIR__ . "/baza.php";
require_once __DIR__ ."/funkcje.php";

// Nawiązanie połączenia z bazą danych (MySQLi).
$polaczenie = polaczZBaza();

// Lokalna funkcja walidująca dane ucznia; zwraca komunikat błędu lub pusty string.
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

// Zmienne stanu aplikacji: błędy walidacji, komunikat, dane edycji i pola formularza.
$bledy = [];
$blad = "";
$uczenDoEdycji = null;
$imieDodaj = "";
$nazwiskoDodaj = "";
$wiekDodaj = "";
$klasaDodaj = "";
$szukaj = trim($_GET["szukaj"] ?? ""); // Fraza wyszukiwania przekazana metodą GET.
$filtrKlasy = $_GET["filtr_klasy"] ?? ""; // Filtr klasy z formularza GET.
if (!is_string($filtrKlasy)) {
    $filtrKlasy = "";
}

// Dozwolone opcje sortowania (whitelist), aby nie wstawiać do SQL dowolnego tekstu.
$sortowania = [
    "nazwisko_asc" => "u.nazwisko ASC",
    "nazwisko_desc" => "u.nazwisko DESC",
    "wiek_asc" => "u.wiek ASC",
    "wiek_desc" => "u.wiek DESC"
];

// Etykiety opcji sortowania wyświetlane użytkownikowi w <select>.
$opisySortowania = [
    "nazwisko_asc" => "Nazwisko od A do Z",
    "nazwisko_desc" => "Nazwisko od Z do A",
    "wiek_asc" => "Wiek rosnąco",
    "wiek_desc" => "Wiek malejąco"
];

// Odczyt i walidacja wybranej opcji sortowania; nieznana wartość => domyślna.
$sort = $_GET["sort"] ?? "nazwisko_asc";
if (!is_string($sort) || !isset($sortowania[$sort])) {
    $sort = "nazwisko_asc";
}
$kolejnosc = $sortowania[$sort]; // Bezpieczny fragment ORDER BY.

// Pobranie listy klas do formularza (SELECT).
$klasy = [];
$wynikKlas = mysqli_query($polaczenie, "SELECT id, nazwa FROM klasy ORDER BY nazwa ASC");
if ($wynikKlas) {
    while ($klasaWiersz = mysqli_fetch_assoc($wynikKlas)) {
        $klasy[] = $klasaWiersz;
    }
    mysqli_free_result($wynikKlas);
}

// Walidacja filtra klasy (obsługa specjalnej opcji "bez_klasy").
if ($filtrKlasy === "bez_klasy") {
    // Filtr "Bez klasy" jest dozwolony - nie sprawdzamy go jako ID klasy.
} elseif (!poprawnaKlasa($filtrKlasy, $klasy)) {
    $filtrKlasy = "";
    $blad = "Niepoprawny filtr klasy.";
}

// Obsługa formularzy wysłanych metodą POST (usuń / zapisz edycję / dodaj).
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $akcja = $_POST["akcja"] ?? "";

    // --- USUWANIE UCZNIA ---
    if ($akcja === "usun") {
        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            header("Location: zadanie150.php?status=brak");
            exit;
        }

        // Przygotowane zapytanie DELETE (z parametrem) chroni przed SQL injection.
        $stmt = mysqli_prepare($polaczenie, "DELETE FROM uczniowie WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $usunieto = mysqli_stmt_affected_rows($stmt); // Ile rekordów faktycznie usunięto.
        mysqli_stmt_close($stmt);

        header("Location: zadanie150.php?status=" . ($usunieto > 0 ? "usunieto" : "brak"));
        exit;
    }

    // --- ZAPIS EDYCJI UCZNIA ---
    if ($akcja === "zapisz") {
        $id = filter_var($_POST["idEdytuj"] ?? "", FILTER_VALIDATE_INT);
        $imie = trim($_POST["imieEdytuj"] ?? "");
        $nazwisko = trim($_POST["nazwiskoEdytuj"] ?? "");
        $wiek = trim($_POST["wiekEdytuj"] ?? "");
        $klasaIdPost = $_POST["klasa_id_edytuj"] ?? "";
        $klasaEdytuj = is_string($klasaIdPost) ? $klasaIdPost : "";

        // Walidacja pól edycji; osobno sprawdzamy poprawność ID i klasy.
        $bledy = sprawdzDaneUcznia($imie, $nazwisko, $wiek);
        if ($id === false || $id <= 0) {
            $bledy[] = "Niepoprawny identyfikator ucznia.";
        }
        if (!poprawnaKlasa($klasaEdytuj, $klasy)) {
            $bledy[] = "Wybrano niepoprawną klasę.";
        }

        // Gdy brak błędów walidacji, wykonujemy aktualizację w bazie.
        if (count($bledy) === 0) {
            // Sprawdzenie czy rekord o podanym ID istnieje.
            $stmtSprawdz = mysqli_prepare($polaczenie, "SELECT id FROM uczniowie WHERE id = ?");
            mysqli_stmt_bind_param($stmtSprawdz, "i", $id);
            mysqli_stmt_execute($stmtSprawdz);
            $wynikSprawdz = mysqli_stmt_get_result($stmtSprawdz);
            $istnieje = mysqli_fetch_assoc($wynikSprawdz) !== null;
            mysqli_free_result($wynikSprawdz);
            mysqli_stmt_close($stmtSprawdz);

            if (!$istnieje) {
                header("Location: zadanie150.php?status=brak");
                exit;
            }

            // Przygotowane zapytanie UPDATE zapisuje zmiany (w tym klasę).
            $wiekInt = (int)$wiek;
            $klasaIdDoZapisu = ($klasaEdytuj === "") ? null : (int)$klasaEdytuj;
            $stmt = mysqli_prepare(
                $polaczenie,
                "UPDATE uczniowie SET imie = ?, nazwisko = ?, wiek = ?, klasa_id = ? WHERE id = ?"
            );
            mysqli_stmt_bind_param($stmt, "ssiii", $imie, $nazwisko, $wiekInt, $klasaIdDoZapisu, $id);
            mysqli_stmt_execute($stmt);
            $zmieniono = mysqli_stmt_affected_rows($stmt); // Czy dane faktycznie się zmieniły.
            mysqli_stmt_close($stmt);

            // Przekierowanie po POST (pattern PRG), żeby nie dublować zapisu po odświeżeniu.
            header("Location: zadanie150.php?status=" . ($zmieniono > 0 ? "zapisano" : "brak_zmian"));
            exit;
        }

        // Przy błędach walidacji zostawiamy dane w formularzu edycji.
        $uczenDoEdycji = [
            "id" => ($id !== false && $id > 0) ? $id : 0,
            "imie" => $imie,
            "nazwisko" => $nazwisko,
            "wiek" => $wiek,
            "klasa_id" => $klasaEdytuj,
        ];
    } else {
        // --- DODAWANIE NOWEGO UCZNIA ---
        $imie = trim($_POST["imie"] ?? "");
        $nazwisko = trim($_POST["nazwisko"] ?? "");
        $wiek = trim($_POST["wiek"] ?? "");
        $klasaIdPost = $_POST["klasa_id"] ?? "";
        // Zapisujemy wpisane wartości, aby formularz mógł je pokazać po błędzie.
        $imieDodaj = $imie;
        $nazwiskoDodaj = $nazwisko;
        $wiekDodaj = $wiek;
        $klasaDodaj = is_string($klasaIdPost) ? $klasaIdPost : "";

        // Walidacja danych nowego ucznia.
        $bledy = sprawdzDaneUcznia($imie, $nazwisko, $wiek);
        if (!poprawnaKlasa($klasaDodaj, $klasy)) {
            $bledy[] = "Wybrano niepoprawną klasę.";
        }

        // Dodajemy do bazy tylko poprawne dane.
        if (count($bledy) === 0) {
            $wiekInt = (int)$wiek;
            $klasaIdDoZapisu = ($klasaDodaj === "") ? null : (int)$klasaDodaj;
            $stmt = mysqli_prepare(
                $polaczenie,
                "INSERT INTO uczniowie (imie, nazwisko, wiek, klasa_id) VALUES (?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "ssii", $imie, $nazwisko, $wiekInt, $klasaIdDoZapisu);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            // Przekierowanie po udanym dodaniu.
            header("Location: zadanie150.php?status=dodano");
            exit;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" && isset($_GET["edytuj"])) {
    $idEdycji = filter_var($_GET["edytuj"], FILTER_VALIDATE_INT);

    // Dla poprawnego ID pobieramy dane ucznia i wypełniamy formularz edycji.
    if ($idEdycji !== false && $idEdycji > 0) {
        $stmt = mysqli_prepare(
            $polaczenie,
            "SELECT id, imie, nazwisko, wiek, klasa_id FROM uczniowie WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $idEdycji);
        mysqli_stmt_execute($stmt);
        $wynikEdycji = mysqli_stmt_get_result($stmt);
        $uczenDoEdycji = mysqli_fetch_assoc($wynikEdycji);
        mysqli_free_result($wynikEdycji);
        mysqli_stmt_close($stmt);
    }
}

// Pobranie listy uczniów (LEFT JOIN z klasami) z filtrami i sortowaniem.
$warunki = [];
$parametry = [];
$typy = "";

if ($szukaj !== "") {
    $warunki[] = "u.nazwisko LIKE ?";
    $parametry[] = "%" . $szukaj . "%";
    $typy .= "s";
}

if ($filtrKlasy === "bez_klasy") {
    $warunki[] = "u.klasa_id IS NULL";
} elseif ($filtrKlasy !== "") {
    $warunki[] = "u.klasa_id = ?";
    $parametry[] = (int)$filtrKlasy;
    $typy .= "i";
}

$sql = "SELECT u.id, u.imie, u.nazwisko, u.wiek, k.nazwa AS klasa
        FROM uczniowie AS u
        LEFT JOIN klasy AS k ON u.klasa_id = k.id";

if (!empty($warunki)) {
    $sql .= " WHERE " . implode(" AND ", $warunki);
}

$sql .= " ORDER BY $kolejnosc";

$stmt = mysqli_prepare($polaczenie, $sql);
if (!empty($parametry)) {
    mysqli_stmt_bind_param($stmt, $typy, ...$parametry);
}

// Wykonanie zapytania SELECT i pobranie wyników.
mysqli_stmt_execute($stmt);
$wynik = mysqli_stmt_get_result($stmt);

// Przepisanie rekordów do tablicy $uczniowie (łatwiejsze użycie w widoku).
$uczniowie = [];
while ($wiersz = mysqli_fetch_assoc($wynik)) {
    $uczniowie[] = $wiersz;
}
// Statystyki liczone na podstawie aktualnie pobranej listy (bez dodatkowych zapytań SQL).
$liczbaWynikow = count($uczniowie);
$liczbaPelnoletnich = liczbaPelnoletnich($uczniowie);
$liczbaNiepelnoletnich = $liczbaWynikow - $liczbaPelnoletnich;
$sredniWiek = sredniWiek($uczniowie);

// Sprzątanie zasobów listy uczniów.
mysqli_free_result($wynik);
mysqli_stmt_close($stmt);

// Statystyki klas dla całej bazy (niezależnie od filtrów listy uczniów).
$liczbyWKlasach = [];
$sqlKlas = "SELECT k.id, k.nazwa, COUNT(u.id) AS liczba
            FROM klasy AS k
            LEFT JOIN uczniowie AS u ON u.klasa_id = k.id
            GROUP BY k.id, k.nazwa
            ORDER BY k.nazwa ASC";
$wynikKlasStat = mysqli_query($polaczenie, $sqlKlas);
if ($wynikKlasStat) {
    while ($wierszKlasy = mysqli_fetch_assoc($wynikKlasStat)) {
        $liczbyWKlasach[] = $wierszKlasy;
    }
    mysqli_free_result($wynikKlasStat);
}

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
    // Komunikaty statusu przekazywane przez parametr GET po przekierowaniu.
    $status = $_GET["status"] ?? "";
    $komunikaty = [
        "dodano" => "Dodano ucznia.",
        "usunieto" => "Usunięto ucznia.",
        "brak" => "Nie znaleziono ucznia.",
        "zapisano" => "Zapisano zmiany.",
        "brak_zmian" => "Brak zmian.",
    ];

    // Wyświetlenie komunikatu statusu i ewentualnych błędów walidacji.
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

    <!-- Formularz wyszukiwania, filtrowania i sortowania (GET) -->
    <form method="get">
        <input type="text" name="szukaj"
               value="<?= bezpiecznyTekst($szukaj) ?>"
               placeholder="Szukaj po nazwisku">
        <select name="filtr_klasy">
            <option value="">Wszystkie klasy</option>
            <option value="bez_klasy" <?= $filtrKlasy === "bez_klasy" ? "selected" : "" ?>>Bez klasy</option>
            <?php foreach ($klasy as $klasa): ?>
                <option value="<?= (int)$klasa["id"] ?>" <?= (string)$filtrKlasy === (string)$klasa["id"] ? "selected" : "" ?>>
                    <?= bezpiecznyTekst($klasa["nazwa"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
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

    <!-- Formularz dodawania nowego ucznia (POST) -->
    <form method="post" action="zadanie150.php">
        <input type="text" name="imie" placeholder="Imię" value="<?= bezpiecznyTekst($imieDodaj) ?>" required>
        <input type="text" name="nazwisko" placeholder="Nazwisko" value="<?= bezpiecznyTekst($nazwiskoDodaj) ?>" required>
        <input type="number" name="wiek" placeholder="Wiek" value="<?= bezpiecznyTekst($wiekDodaj) ?>" required>
        <select name="klasa_id">
            <option value="">Brak klasy</option>
            <?php foreach ($klasy as $klasa): ?>
                <option value="<?= (int)$klasa["id"] ?>" <?= (string)$klasaDodaj === (string)$klasa["id"] ? "selected" : "" ?>>
                    <?= bezpiecznyTekst($klasa["nazwa"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button>Dodaj ucznia</button>
    </form>

    <!-- Statystyki dla aktualnie wyświetlanej listy -->
    <p>Liczba wyświetlanych uczniów: <?= (int)$liczbaWynikow ?></p>
    <p>Liczba pełnoletnich: <?= (int)$liczbaPelnoletnich ?></p>
    <p>Liczba niepełnoletnich: <?= (int)$liczbaNiepelnoletnich ?></p>
    <p>Średni wiek: <?= $sredniWiek === null ? "brak danych" : bezpiecznyTekst(number_format($sredniWiek, 2, ",", " ")) ?></p>

    <?php if ($liczbaWynikow === 0): ?>
        <p>Brak wyników.</p>
    <?php else: ?>
        <!-- Lista uczniów pobrana z bazy -->
        <p>Znaleziono uczniów: <?= (int)$liczbaWynikow ?></p>

        <table border="1" cellpadding="5">
            <tr>
                <th>ID</th>
                <th>Imię</th>
                <th>Nazwisko</th>
                <th>Wiek</th>
                <th>Klasa</th>
                <th>Akcje</th>
            </tr>
            <?php foreach ($uczniowie as $uczen): ?>
                <tr>
                    <td><?= (int)$uczen["id"] ?></td>
                    <td><?= bezpiecznyTekst($uczen["imie"]) ?></td>
                    <td><?= bezpiecznyTekst($uczen["nazwisko"]) ?></td>
                    <td><?= (int)$uczen["wiek"] ?></td>
                    <td><?= bezpiecznyTekst($uczen["klasa"] ?? "Brak klasy") ?></td>
                    <td>
                        <a href="zadanie150.php?edytuj=<?= (int)$uczen["id"] ?>">Edytuj</a>
                        <form method="post" action="zadanie150.php" style="display:inline;">
                            <input type="hidden" name="akcja" value="usun">
                            <input type="hidden" name="id" value="<?= (int)$uczen["id"] ?>">
                            <button type="submit" onclick="return confirm('Czy na pewno usunąć ucznia?')">Usuń</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <h2>Liczba uczniów w klasach – cała baza</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Klasa</th>
            <th>Liczba uczniów</th>
        </tr>
        <?php foreach ($liczbyWKlasach as $klasaStat): ?>
            <tr>
                <td><?= bezpiecznyTekst($klasaStat["nazwa"]) ?></td>
                <td><?= (int)$klasaStat["liczba"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if ($uczenDoEdycji !== null): ?>
        <!-- Formularz edycji wybranego ucznia (widoczny po kliknięciu "Edytuj") -->
        <form method="post" action="zadanie150.php">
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
            <select name="klasa_id_edytuj">
                <option value="" <?= ($uczenDoEdycji["klasa_id"] === null || $uczenDoEdycji["klasa_id"] === "") ? "selected" : "" ?>>Brak klasy</option>
                <?php foreach ($klasy as $klasa): ?>
                    <option value="<?= (int)$klasa["id"] ?>" <?= (string)($uczenDoEdycji["klasa_id"] ?? "") === (string)$klasa["id"] ? "selected" : "" ?>>
                        <?= bezpiecznyTekst($klasa["nazwa"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Zapisz zmiany</button>
        </form>
    <?php endif; ?>
</body>
</html>
