<?php
// QUESTÃO 04
function lerMatriz($nome) {
    $matriz = [];
    echo "Digite os números para a matriz $nome (3x3):\n";
    for ($i = 0; $i < 3; $i++) {
        $linha = [];
        for ($j = 0; $j < 3; $j++) {
            $linha[] = intval(readline("Elemento [$i][$j]: "));
        }
        $matriz[] = $linha;
    }
    return $matriz;
}

function somaMatrizes($m1, $m2) {
    $resultado = [];
    for ($i = 0; $i < 3; $i++) {
        $linha = [];
        for ($j = 0; $j < 3; $j++) {
            $linha[] = $m1[$i][$j] + $m2[$i][$j];
        }
        $resultado[] = $linha;
    }
    return $resultado;
}

function exibirMatriz($matriz) {
    echo "Matriz resultante:\n";
    foreach ($matriz as $linha) {
        foreach ($linha as $valor) {
            echo $valor . "\t";
        }
        echo "\n";
    }
}

$matriz1 = lerMatriz("A");
$matriz2 = lerMatriz("B");

$matrizSoma = somaMatrizes($matriz1, $matriz2);

exibirMatriz($matrizSoma);
?>
