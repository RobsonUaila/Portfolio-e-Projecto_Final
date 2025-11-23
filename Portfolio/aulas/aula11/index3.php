<?php
function calcularDelta($a, $b, $c) {

    $delta = ($b * $b) - (4 * $a * $c);
    return $delta;
}


$a = 1;
$b = -5;
$c = 6;

$delta = calcularDelta($a, $b, $c);

echo "Para a equação: {$a}x² + {$b}x + {$c} = 0<br>";
echo "O delta (Δ) é: " . $delta . "<br>";


echo "<br>Análise do delta:<br>";
if ($delta > 0) {
    echo "Δ > 0: A equação tem 2 raízes reais e distintas";
} elseif ($delta == 0) {
    echo "Δ = 0: A equação tem 1 raiz real (raiz dupla)";
} else {
    echo "Δ < 0: A equação não tem raízes reais";
}
?>