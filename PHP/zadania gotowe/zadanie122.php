<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name="imie">
        <input type="number" name="wiek">
        <button type="submit">Przedstaw</button>
    </form>
</body>
</html>

<?php
$imie = $_POST['imie'] ?? '';
$wiek = $_POST['wiek'] ?? '';

function przedstaw ($imie, $wiek) {
    echo htmlspecialchars($imie, ENT_QUOTES,"UTF-8") . " ma " . (int)$wiek . " lat";
}

przedstaw($imie, $wiek);
?>