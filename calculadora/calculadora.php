<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="calculadora.css">
    <title>Calculadora PHP</title>
</head>
<body>
    <div class = "base">
<h1> Calculadora </h1>

    <input class = "display" type="number" name="display" id="numero">
    <input class = "display" type="number" name="display" id="numero">

<form method="post">

    <button  type="submit" name="operacao" value="soma">+</button>
    <button  type="submit" name="operacao" value="subtracao">-</button>
    <button  type="submit" name="operacao" value="multiplicacao">x</button>
    <button  type="submit" name="operacao" value="divisao">÷</button>
    <button  type="submit" name="operacao" value="potencia">^</button>
    <button  type="submit" name="operacao" value="radiciacao">√</button>
    <button  type="submit" name="operacao" value="logaritimo">log</button>
    <button  type="submit" name="operacao" value="fatorial">!</button>
    <button  type="submit" name="operacao" value="cosseno">cos</button>
    <button  type="submit" name="operacao" value="seno">sin</button>
    <button  type="submit" name="operacao" value="tangente">Tan</button>
    <button  type="submit" name="operacao" value="media">Média</button>
    
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros = array_filter($_POST["numeros"], fn($n) => $n !== "");

    if (count($numeros) == 0) {
        echo "<p>Insira pelo menos um número.</p>";
        exit;
    }

    $operacao = $_POST["operacao"];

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
</div>
</body>
</html>