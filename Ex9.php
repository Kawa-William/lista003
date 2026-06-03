<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$capital = 1000;
$taxaJuros = 0.05; // 5%
$tempo = 12;

$juros = $capital * $taxaJuros * $tempo;

echo "O valor do juro gerado é R$ " . $juros;
?>
</body>
</html>