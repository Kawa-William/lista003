<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <?php
$valorProduto = 200;
$percentualDesconto = 30;

$desconto = $valorProduto * ($percentualDesconto / 100);
$valorFinal = $valorProduto - $desconto;

echo "O produto custava R$ " . $valorProduto . " e agora custa R$ " . $valorFinal;
?> 
</body>
</html>