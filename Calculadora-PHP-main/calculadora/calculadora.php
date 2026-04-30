<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="calculadora.css">
    <title>Calculadora PHP</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        input[type="number"] { width: 80px; margin: 3px; }
        .resultado { margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>

<h1> Calculadora </h1>

<form method="post">
    <?php
    // Gera 10 campos de entrada
    for ($i = 0; $i < 10; $i++) {
        echo '<input type="number" step="any" name="numeros[]">';
    }
    ?>
    <br><br>

    <button type="submit" name="operacao" value="soma">+</button>
    <button type="submit" name="operacao" value="subtracao">-</button>
    <button type="submit" name="operacao" value="multiplicacao">x</button>
    <button type="submit" name="operacao" value="divisao">÷</button>
    <button type="submit" name="operacao" value="potencia">^</button>
    <button type="submit" name="operacao" value="radiciacao">√</button>
    <button type="submit" name="operacao" value="logaritimo">log</button>
    <button type="submit" name="operacao" value="fatorial">!</button>
    <button type="submit" name="operacao" value="cosseno">cos</button>
    <button type="submit" name="operacao" value="seno">sin</button>
    <button type="submit" name="operacao" value="tangente">Tan</button>
    <button type="submit" name="operacao" value="media">Média</button>
    
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros = array_filter($_POST["numeros"], fn($n) => $n !== "");

    if (count($numeros) == 0) {
        echo "<p>Insira pelo menos um número.</p>";
        exit;
    }

    $operacao = $_POST["operacao"];
    $resultado = array_shift($numeros);

    foreach ($numeros as $num) {
        switch ($operacao) {
            case "soma":
                $resultado += $num;
                break;
            case "subtracao":
                $resultado -= $num;
                break;
            case "multiplicacao":
                $resultado *= $num;
                break;
            case "divisao":
                if ($num == 0) {
                    echo "<div class = 'erro'>Erro: divisão por zero!</div>";
                    exit;
                }
                $resultado /= $num;
                break;
            case "potencia":
                $resultado = $num ** $num; 
                break;
            case "radiciacao":
                if ($resultado < 0) {
                echo "<div class='erro'>Número negativo!</div>";
                    exit;
                }
                $resultado = sqrt($resultado);
                break;
            case "logaritimo":
                if($num <= 0 ) {
                    echo " <div class = 'erro'>Número invalido!</div>";
                    exit;
                }
                $resultado = log10($num);
                break;
            case "fatorial":
                if ($num < 0) {
                    echo "<p>Fatorial não existe para negativos.</p>";
                    exit;
                }

                if ($num != floor($num)) {
                    echo "<p>Fatorial só funciona com números inteiros.</p>";
                    exit;
                }

                $resultado = 1;

                for ($i = 1; $i <= $num; $i++) {
                    $resultado *= $i;
                }
                break;   
            case "cosseno":
                $resultado = cos(deg2rad($num));
                break;
            case "seno":
                $resultado = sin(deg2rad($num));    
                break;
            case "tangente":
                $resultado = tan(deg2rad($num));
            case "media":
                $resultado = ($num+ $num) / 2;
                break;      
        }
    }

    echo "<div class='resultado'>";
    echo "Números inseridos: " . implode(", ", array_merge([$resultado], $numeros)) . "<br>";
    echo "Resultado: " . $resultado;
    echo "</div>";
}
?>

</body>
</html>