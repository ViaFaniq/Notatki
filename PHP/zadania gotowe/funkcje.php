<?php
function bezpiecznyTekst($tekst) {
    return htmlspecialchars($tekst, ENT_QUOTES, "UTF-8");
}

function poprawnyTekst($tekst) {
    $tekst = trim($tekst);
    if ($tekst == "") {
        return false;
    } else if (mb_strlen($tekst) > 50) {
        return false;
    } else {
        return true;
    }
}

function poprawnyWiek($wiek) {
    $liczba = filter_var($wiek, FILTER_VALIDATE_INT);

    if ($liczba === false) {
        return false;
    } else if ($liczba < 14 || $liczba > 100) {
        return false;
    } else {
        return true;
    }
}

function sprawdzDaneUcznia($imie, $nazwisko, $wiek) {
    $bledy = [];

    if (!poprawnyTekst($imie)) {
        $bledy[] = "Podaj poprawne imię (maksymalnie 50 znaków).";
    }
    if (!poprawnyTekst($nazwisko)) {
        $bledy[] = "Podaj poprawne nazwisko (maksymalnie 50 znaków).";
    }
    if (!poprawnyWiek($wiek)) {
        $bledy[] = "Podaj poprawny wiek (liczba całkowita od 14 do 100).";
    }

    return $bledy;
}

function liczbaPelnoletnich($uczniowie) {
    $licznik = 0;
    foreach ($uczniowie as $uczen) {
        if ((int)$uczen['wiek'] >= 18) {
            $licznik++;
        }
    }
    return $licznik;
}

function sredniWiek($uczniowie) {
    $suma = 0;
    $licznik = count($uczniowie);
    if ($licznik === 0) {
        return null;
    }
    foreach ($uczniowie as $uczen) {
        $suma += (int)$uczen['wiek'];
    }
    return $suma / $licznik;
}
