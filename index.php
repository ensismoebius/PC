<?php
echo "Olá mundo!";
echo "<br>";

$idade = 50;
$nome = "Uga Caverna Pedroso";

echo "Meu nome é $nome e minha idade é $idade anos.";
echo "<br>";

if ($idade >= 65) {
    echo "Você é um idoso.";
} elseif ($idade >= 18) {
    echo "Você é um adulto.";
} else {
    echo "Você é uma criança.";
}
echo "<br>";

// Loopings

for ($i = 0; $i < 5; $i++) {
    echo "Número: $i <br>";
}
echo "<br>";

foreach (range(1, 5) as $num) {
    echo "Número: $num <br>";
}
echo "<br>";

$frutas = ["Maçã", "Banana", "Laranja"];
foreach ($frutas as $fruta) {
    echo "Fruta: $fruta <br>";
}
echo "<br>";

while ($idade > 0) {
    echo "Idade: $idade <br>";
    $idade -= 10;
}
echo "<br>";

function somar($x, $y)
{
    return $x + $y;
}
function somar2(int $x, int $y): int
{
    return $x + $y;
}
function somar3(float $x, float $y): float
{
    return $x + $y;
}

class Carro
{
    public $marca;
    public $modelo;
    public $potencia;
}
