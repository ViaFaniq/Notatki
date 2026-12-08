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