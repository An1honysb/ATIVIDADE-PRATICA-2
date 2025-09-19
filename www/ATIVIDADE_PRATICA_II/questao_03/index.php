<?php
// QUESTÃO 03
$produtos = [
    ['nome' => 'Caneta',    'quantidade' => 10, 'preco' => 1.50],
    ['nome' => 'Lápis',     'quantidade' => 20, 'preco' => 0.80],
    ['nome' => 'Borracha',  'quantidade' => 5,  'preco' => 2.00],
    ['nome' => 'Caderno',   'quantidade' => 3,  'preco' => 12.90]
];

echo "<table border='1'>";
echo "<tr><th>Nome</th><th>Quantidade</th><th>Preço Unitário (R$)</th><th>Valor Total (R$)</th></tr>";

foreach ($produtos as $produto) {
    $valor_total = $produto['quantidade'] * $produto['preco'];
    echo "<tr>";
    echo "<td>{$produto['nome']}</td>";
    echo "<td>{$produto['quantidade']}</td>";
    echo "<td>" . number_format($produto['preco'], 2, ',', '.') . "</td>";
    echo "<td>" . number_format($valor_total, 2, ',', '.') . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
