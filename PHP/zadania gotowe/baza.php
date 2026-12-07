<?php

function polaczZBaza(): mysqli
{
    try {
        $polaczenie = mysqli_connect("localhost", "root", "", "szkola");
    } catch (mysqli_sql_exception $bladPolaczenia) {
        die("Nie można połączyć się z bazą danych.");
    }

    if (!$polaczenie) {
        die("Nie można połączyć się z bazą danych.");
    }

    try {
        if (!mysqli_set_charset($polaczenie, "utf8mb4")) {
            die("Nie można ustawić kodowania połączenia z bazą danych.");
        }
    } catch (mysqli_sql_exception $bladKodowania) {
        die("Nie można ustawić kodowania połączenia z bazą danych.");
    }

    return $polaczenie;
}
