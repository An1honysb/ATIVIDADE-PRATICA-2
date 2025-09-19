<?php
//QUESTÃO 06
function areaQuadrado($lado) {
    return $lado * $lado;
}

function areaRetangulo($base, $altura) {
    return $base * $altura;
}

function areaCirculo($raio) {
    return pi() * ($raio * $raio);
}

echo "Escolha a figura geométrica para calcular a área:\n";
echo "1 - Quadrado\n";
echo "2 - Retângulo\n";
echo "3 - Círculo\n";

$opcao = intval(readline("Digite o número da opção: "));

switch ($opcao) {
    case 1:
        $lado = floatval(readline("Digite o lado do quadrado: "));
        $area = areaQuadrado($lado);
        echo "Área do quadrado: " . number_format($area, 2) . "\n";
        break;
    case 2:
        $base = floatval(readline("Digite a base do retângulo: "));
        $altura = floatval(readline("Digite a altura do retângulo: "));
        $area = areaRetangulo($base, $altura);
        echo "Área do retângulo: " . number_format($area, 2) . "\n";
        break;
    case 3:
        $raio = floatval(readline("Digite o raio do círculo: "));
        $area = areaCirculo($raio);
        echo "Área do círculo: " . number_format($area, 2) . "\n";
        break;
    default:
        echo "Opção inválida!\n";
        break;
}
?>
