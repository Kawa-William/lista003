<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$cliente = "João";
$valorProduto = 300;
$percentualDesconto = 20;

$desconto = $valorProduto * ($percentualDesconto / 100);
$valorFinal = $valorProduto - $desconto;

echo "O cliente " . $cliente .
     " comprou um produto de R$ " . $valorProduto .
     ", recebeu R$ " . $desconto .
     " de desconto e pagará R$ " . $valorFinal;
?>
</body>
</html>