<?php

$alunos = [
    ["nome" => "Lucas", "nota" => 8.5],
    ["nome" => "Maria", "nota" => 9.2],
    ["nome" => "João", "nota" => 7.8]
];

$soma = 0;
$maiorNota = 0;
$melhorAluno = "";

foreach ($alunos as $aluno) {
    echo "Nome: " . $aluno["nome"] . " - Nota: " . $aluno["nota"] . "<br>";
    
    $soma += $aluno["nota"];
    
    if ($aluno["nota"] > $maiorNota) {
        $maiorNota = $aluno["nota"];
        $melhorAluno = $aluno["nome"];
    }
}

$media = $soma / count($alunos);

echo "<br>Média da turma: " . $media . "<br>";
echo "Maior nota: " . $maiorNota . "<br>";
echo "Melhor aluno: " . $melhorAluno;
?>