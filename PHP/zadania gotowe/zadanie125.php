<?php
function bezpiecznyTekst($tekst) {
    return htmlspecialchars($tekst, ENT_QUOTES, "UTF-8");
}

echo bezpiecznyTekst($_POST["tekst"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name="tekst" value="<?php echo bezpiecznyTekst($_POST["tekst"]); ?>">
        <button type="submit">Wyświetl</button>
    </form>
</body>
</html>