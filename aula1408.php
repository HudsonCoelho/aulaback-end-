
<?php
/*
$matriz=
[
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];
echo matriz[0][0];

// FUNCOES UTILITARIAS
//list
$pessoa = ["Hudson", 34, "Programador"];
list($nome, $idade, $profissao);

// arrays keys 
array_keys($associativo);

//array_slice e unset
unset(13);

// $pessoa = ["Hudson", "Programador"];
array_values($arr);

array_splice($arr, "Ultinovo");

sort($arr);

rsort($arr);

// ordenar um array associativo (chave, valor)
//pelo valor - crescente
asort($associativo);
ksort($associativo);

//pelo valor - decrescente
arsort($associativo);
krsort($associativo);
*/

//Exercício 1 — Adicionando elementos
 $carrinho = [];
 insert($carrinho, "maçã");
 insert($carrinho, "banana");
 insert($carrinho, "laranja");
 function insert(&$array, $item) {
    $array[] = $item;
 }
 echo "Carrinho: " . implode(", ", $carrinho) . "\n";
echo "<br>";

//Exercício 2 — Removendo elementos
$numerosInteiros = [1, 2, 3, 4, 5]; 
unset($numerosInteiros[2]);
echo "Números inteiros após remoção: " . implode(", ", $numerosInteiros) . "\n";
echo "<br>";

//Exercício 3 — Somando valores de um array
$numerosInteiros2 = [1, 2, 3, 4, 5];
$soma = 0;
foreach ($numerosInteiros2 as $numero) {
    $soma += $numero;
}   
echo "Soma dos números inteiros: " . $soma . "\n";
echo "<br>";

//Exercício 4 — Percorrendo um array associativo
$produto = [
    "nome" => "Processador Intel i7",
    "preco" => "R$ 1.200,00",
    "estoque" => 10
];
foreach($produto as $chave => $valor)
{
    echo $chave . ": " . $valor . "\n";
}
echo "<br>";

//Exercício 5 — Criando um array multidimensional
$matriz = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];
echo $matriz [1][2];
echo $matriz [2][0];
echo "<br>";

//Exercício 6 — Manipulando chaves e valores
$estoque = [
    ["nome de produto" => "Teclado", "quantidade em estoque" => 50],
    ["nome de produto" => "Mouse", "quantidade em estoque" => 100],
    ["nome de produto" => "Monitor", "quantidade em estoque" => 30],
    ["nome de produto" => "Gabinete", "quantidade em estoque" => 20]
];
ksort($estoque);




//Desafio 1 — Two Sum (Soma de dois números)
$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9];
$target = 10;

for ($i = 0; $i < count($numeros); $i++) {
    for ($j = $i + 1; $j < count($numeros); $j++) {
        if ($numeros[$i] + $numeros[$j] == $target) {
            echo "Par encontrado: " . $numeros[$i] . " + " . $numeros[$j] . " = " . $target . "\n";
        }
    }
}   
echo "<br>";


//Desafio 2 — Contagem de ocorrências

$compras = ["maçã", "banana", "maçã", "laranja", "banana", "maçã"];

for ($i = 0; $i < count($compras); $i++) {
    $contagem = 0;
    for ($j = 0; $j < count($compras); $j++) {
        if ($compras[$i] == $compras[$j]) {
            $contagem++;
        }
    }
    echo "O item '" . $compras[$i] . "' aparece " . $contagem . " vezes.\n";
}
echo "<br>";

//Desafio 4 — Ranking

$participantes = [
["nome" => "Ana", "pontos" => 850],
["nome" => "João", "pontos" => 920],
["nome" => "Maria", "pontos" => 780]
];
$sortedParticipantes = $participantes;
usort($sortedParticipantes, function($a, $b) {
    return $b['pontos'] <=> $a['pontos'];
});
echo "Em primeiro lugar está '" . $sortedParticipantes[0]['nome'] . "' com '" . $sortedParticipantes[0]['pontos'] . "' pontos.\n";
echo "<br>";
echo "Em segundo lugar está '" . $sortedParticipantes[1]['nome'] . "' com '" . $sortedParticipantes[1]['pontos'] . "' pontos.\n";
echo "<br>";
echo "Em terceiro lugar está '" . $sortedParticipantes[2]['nome'] . "' com '" . $sortedParticipantes[2]['pontos'] . "' pontos.\n";
echo "<br>";