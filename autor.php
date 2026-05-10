<?php

$nome = "Anna Hélia";

$formacoes = [
    "Técnico em Informática - IFCE - 2026"
];

$experiencias = [
    "Estudante de Desenvolvimento Web - 2026",
    "Projetos acadêmicos em Banco de Dados - 2025",
    "Atividades práticas em PHP e HTML - 2026"
];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Autor</title>
</head>

<body>

    <h1>Autor do Projeto</h1>

    <h2>Nome</h2>

    <p>
        <?= $nome ?>
    </p>

    <h2>Formações Acadêmicas</h2>

    <ul>

        <?php
        foreach($formacoes as $formacao){
            echo "<li>$formacao</li>";
        }
        ?>

    </ul>

    <h2>Experiências Profissionais</h2>

    <ul>

        <?php
        foreach($experiencias as $experiencia){
            echo "<li>$experiencia</li>";
        }
        ?>

    </ul>

</body>

</html>