<?php
// QUESTÃO 01
$frutas = [];
for ($i = 0; $i < 5; $i++) {
    $frutas[] = readline("Digite o nome da fruta " . ($i+1) . ": ");
}
sort($frutas);
echo "Frutas em ordem alfabética:\n";
foreach ($frutas as $fruta) {
    echo $fruta . "\n";
}
?>
