<?php

$numeros = array(10, 20, 30, 40, 50);

unset($numeros[2]);

$numeros = array_values($numeros);

foreach ($numeros as $numero) {
    echo $numero . "<br>";
}

?>