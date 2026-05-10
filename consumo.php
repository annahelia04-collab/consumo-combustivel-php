<?php

// Recebendo os dados do formulário
$distancia = (float) $_POST["distancia"];
$consumo = (float) $_POST["consumo"];

// Calculando a quantidade de litros
$litros = $distancia / $consumo;

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Resultado do Consumo</title>
</head>

<body>

    <h1>Resultado do Consumo de Combustível</h1>

    <p>
        Problema:
        calcular quantos litros de combustível
        serão utilizados em uma viagem.
    </p>

    <h2>Dados Informados</h2>

    <p>
        Distância da viagem:
        <?= $distancia ?> km
    </p>

    <p>
        Consumo do veículo:
        <?= $consumo ?> km/l
    </p>

    <h2>Cálculo</h2>

    <p>
        Fórmula utilizada:
    </p>

    <p>
        Litros = Distância ÷ Consumo
    </p>

    <p>
        <?= $distancia ?> ÷ <?= $consumo ?>
        = <?= $litros ?>
    </p>

    <h2>Resposta</h2>

    <p>
        O veículo irá consumir
        aproximadamente
        <?= number_format($litros, 2) ?>
        litros de combustível.
    </p>

</body>

</html>