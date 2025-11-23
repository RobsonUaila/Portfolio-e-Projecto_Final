<?php
function calcularDelta($a, $b, $c) {
    return ($b * $b) - (4 * $a * $c);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    
    $delta = calcularDelta($a, $b, $c);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Calculadora de Delta</title>
</head>
<body>
    <h2>Calculadora de Delta (Equação Quadrática)</h2>
    
    <form method="post">
        <label>a: </label>
        <input type="number" name="a" step="any" required value="<?php echo $a ?? 1; ?>"><br><br>
        
        <label>b: </label>
        <input type="number" name="b" step="any" required value="<?php echo $b ?? -5; ?>"><br><br>
        
        <label>c: </label>
        <input type="number" name="c" step="any" required value="<?php echo $c ?? 6; ?>"><br><br>
        
        <input type="submit" value="Calcular Delta">
    </form>

    <?php if (isset($delta)): ?>
        <div style="margin-top: 20px; padding: 10px; background: #f0f0f0;">
            <h3>Resultado:</h3>
            <p><strong>Equação:</strong> <?php echo $a; ?>x² + <?php echo $b; ?>x + <?php echo $c; ?> = 0</p>
            <p><strong>Delta (Δ):</strong> <?php echo $delta; ?></p>
            
            <p><strong>Análise:</strong> 
            <?php
            if ($delta > 0) {
                echo "2 raízes reais e distintas";
            } elseif ($delta == 0) {
                echo "1 raiz real (raiz dupla)";
            } else {
                echo "Não existem raízes reais";
            }
            ?>
            </p>
        </div>
    <?php endif; ?>
</body>
</html>