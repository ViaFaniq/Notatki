<?php

function poprawnyWiek($wiek): bool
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

function poprawnyTekst($tekst): bool
{
    $tekst = trim((string)$tekst);

    if ($tekst === "") {
        return false;
    }
    if (mb_strlen($tekst, "UTF-8") > 50) {
        return false;
    }

    return true;
}

function bezpiecznyTekst($tekst): string
{
    return htmlspecialchars((string)$tekst, ENT_QUOTES, "UTF-8");
}
