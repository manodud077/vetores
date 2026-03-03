<?php

$vetor = [
    "nome" => "Notebook",
    "preco" => 2520.00,
    "estoque" => 5
];

echo "Nome do produto: " . $vetor["nome"] . "<br><br>";

foreach ($vetor as $chave => $valor) {

    echo "$chave: $valor <br>";
}
?>
