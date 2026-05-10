<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Consumo de Combustível</title>
</head>

<body>

    <h1>Calculadora de Consumo de Combustível</h1>

    <p>
        Este sistema calcula quantos litros de combustível
        serão necessários para realizar uma viagem.
    </p>

    <form action="consumo.php" method="POST">

        <label for="distancia">
            Distância da viagem (km):
        </label>

        <br>

        <input
            type="number"
            name="distancia"
            id="distancia"
            required>

        <br><br>

        <label for="consumo">
            Consumo do veículo (km/l):
        </label>

        <br>

        <input
            type="number"
            name="consumo"
            id="consumo"
            required>

        <br><br>

        <button type="submit">
            Calcular Consumo
        </button>

    </form>

</body>

</html>