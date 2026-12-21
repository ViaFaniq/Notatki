<?php

function polaczZBaza() {
    $polaczenie = mysqli_connect("localhost", "root", "", "szkola");
    mysqli_set_charset($polaczenie, "utf8mb4");
    if (!$polaczenie) {
        die("Nie można połączyć się z bazą danych.");
    } else {
        return $polaczenie;
    }
}
