<?php
// QUESTÃO 02
$numeros = array();

for ($i = 0; $i < 10; $i++) {
    echo "Digite o número " . ($i + 1) . ": ";
    $num = intval(trim(fgets(STDIN)));
    $numeros[] = $num;
}

$pares = array();
$impares = array();

foreach ($numeros as $num) {
    if ($num % 2 == 0) {
        $pares[] = $num;
    } else {
        $impares[] = $num;
    }
}

echo "Números pares:\n";
foreach ($pares as $par) {
    echo $par . "\n";
}

echo "Números ímpares:\n";
foreach ($impares as $impar) {
    echo $impar . "\n";
}
?>
