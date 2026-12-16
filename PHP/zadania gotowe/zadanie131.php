<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php 
$imiona = ["Jan", "Anna", "Piotr", "Katarzyna", "Michał"];
echo $imiona[0];
echo $imiona[1];
echo $imiona[2];
$imiona[2] = "Maria";
$imiona[] = "Marek";
echo count($imiona);
?>