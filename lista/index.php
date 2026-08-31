<?php

$tarefas = [
    "Estudar",
    "Limpar",
    "Praticar esportes",
    "Cozinhar"
];

function mostrarTarefas($lista) {
    echo "<h2>Lista de Tarefas</h2>";
    echo "<ul>";

    foreach ($lista as $tarefa) {
        echo "<li>$tarefa</li>";
    }

    echo "</ul>";
}

function contarTarefas($lista) {
    return count($lista);
}

mostrarTarefas($tarefas);

$total = contarTarefas($tarefas);

echo "<p>Total de tarefas: <strong>$total</strong></p>";

?>