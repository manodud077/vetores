<?php


$vetor = array("Maçã", "Banana", "Laranja", "Uva", "Manga");


foreach ($vetor as $fruta) {
    echo $fruta . "<br>";
}

$vetor[] = "NovaFruta";

echo "<br>Após adicionar uma nova fruta:<br>";


foreach ($vetor as $fruta) {
    echo $fruta . "<br>";
}
?>
