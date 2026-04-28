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
    // Gera 12 campos de entrada
    for ($i = 0; $i < 10; $i++) {
        echo '<input type="number" step="any" name="numeros[]">';
    }
    ?>
    <br><br>

    <button type="submit" name="operacao" value="soma">Somar</button>
    <button type="submit" name="operacao" value="subtracao">Subtrair</button>
    <button type="submit" name="operacao" value="multiplicacao">Multiplicar</button>
    <button type="submit" name="operacao" value="divisao">Dividir</button>
    <button type="submit" name="operacao" value="potencia">Potencia</button>
    <button type="submit" name="operacao" value="radiciacao">Radiciação</button>
    <button type="submit" name="operacao" value="logaritimo">Logaritimação</button>
    <button type="submit" name="operacao" value="fatorial">Fatorial</button>
    <button type="submit" name="operacao" value="cosseno">Cosseno</button>
    <button type="submit" name="operacao" value="seno">Seno</button>
    <button type="submit" name="operacao" value="tangente">Tangente</button>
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
                    echo "<p>Erro: divisão por zero!</p>";
                    exit;
                }
                $resultado /= $num;
                break;
            case "potencia": 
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