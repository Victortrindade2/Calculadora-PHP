<!DOCTYPE html> 
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="calculadora.css">
    <title>Calculadora PHP</title>
</head>
<body>

<div class="calculadora">
<h1>Calculadora</h1>

<form method="post">

    <input type="number" name="numeros[]" placeholder="Digite um número" required>
    <input type="number" name="numeros[]" placeholder="Digite outro número" >

    <div class="botoes">
        <button type="submit" name="operacao" value="soma">+</button>
        <button type="submit" name="operacao" value="subtracao">-</button>
        <button type="submit" name="operacao" value="multiplicacao">×</button>
        <button type="submit" name="operacao" value="divisao">÷</button>
        <button type="submit" name="operacao" value="potencia">^</button>

        <button type="submit" name="operacao" value="radiciacao">√</button>
        <button type="submit" name="operacao" value="logaritimo">log</button>
        <button type="submit" name="operacao" value="fatorial">!</button>
        <button type="submit" name="operacao" value="cosseno">cos</button>
        <button type="submit" name="operacao" value="seno">sin</button>
        <button type="submit" name="operacao" value="tangente">tan</button>
    </div>

</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // garante que existe
    $numeros = $_POST["numeros"] ?? [];

    // remove vazios
    $numeros = array_filter($numeros, fn($n) => $n !== "");

    if (count($numeros) == 0) {
        echo "<div class='erro'>Insira pelo menos um número.</div>";
        exit;
    }

    $operacao = $_POST["operacao"];
    $resultado = 0;

    // Para operações básicas, pega os dois primeiros números
    $num1 = $numeros[0] ?? 0;
    $num2 = $numeros[1] ?? 0;

    switch ($operacao) {

        case "soma":
            $resultado = $num1 + $num2;
            break;

        case "subtracao":
            $resultado = $num1 - $num2;
            break;

        case "multiplicacao":
            $resultado = $num1 * $num2;
            break;

        case "divisao":
            if ($num2 == 0) {
                echo "<div class='erro'>Divisão por zero!</div>";
                exit;
            }
            $resultado = $num1 / $num2;
            break;

        case "potencia":
            $resultado = $num1 ** $num2;
            break;

        case "radiciacao":
            if ($num1 < 0) {
                echo "<div class='erro'>Número negativo!</div>";
                exit;
            }
            $resultado = sqrt($num1);
            break;

        case "logaritimo":
            if ($num1 <= 0) {
                echo "<div class='erro'>Número inválido!</div>";
                exit;
            }
            $resultado = log10($num1);
            break;

        case "fatorial":
            $num = $num1;

            if ($num < 0 || $num != floor($num)) {
                echo "<div class='erro'>Fatorial inválido!</div>";
                exit;
            }

            $resultado = 1;
            for ($i = 1; $i <= $num; $i++) {
                $resultado *= $i;
            }
            break;

        case "cosseno":
            $resultado = cos(deg2rad($num1));
            break;

        case "seno":
            $resultado = sin(deg2rad($num1));
            break;

        case "tangente":
            $resultado = tan(deg2rad($num1));
            break;
    }

    echo "<div class='resultado'>";
    echo "Números inseridos: " . implode(", ", $numeros) . "<br>";
    echo "Resultado: " . $resultado;
    echo "</div>";
}
?>

</div>

</body>
</html>