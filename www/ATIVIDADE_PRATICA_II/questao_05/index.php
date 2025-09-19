<?php
// QUESTÃO 05
function celsiusParaFahrenheit($celsius) {
    return ($celsius * 9/5) + 32;
}

function fahrenheitParaCelsius($fahrenheit) {
    return ($fahrenheit - 32) * 5/9;
}

$temperatura = floatval(readline("Digite a temperatura: "));

echo "Digite a escala para conversão (C para Celsius, F para Fahrenheit): ";
$escala = strtoupper(trim(readline()));

if ($escala == 'C') {
    $resultado = fahrenheitParaCelsius($temperatura);
    echo "$temperatura °F equivalem a " . number_format($resultado, 2) . " °C\n";
} elseif ($escala == 'F') {
    $resultado = celsiusParaFahrenheit($temperatura);
    echo "$temperatura °C equivalem a " . number_format($resultado, 2) . " °F\n";
} else {
    echo "Escala inválida! Digite C ou F.\n";
}
?>
