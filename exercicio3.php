<?php

function calcular($n1, $n2, $operador) {
    $resultado = 0;
    
    // Removemos espaços em branco extras caso o operador venha com espaços
    $operador = trim($operador);

    if ($operador == "+") {
        $resultado = $n1 + $n2;
    } elseif ($operador == "-") {
        $resultado = $n1 - $n2;
    } elseif ($operador == "*") {
        $resultado = $n1 * $n2;
    } elseif ($operador == "/") {
        if ($n2 != 0) {
            $resultado = $n1 / $n2;
        } else {
            return "Erro: Divisão por zero!";
        }
    } else {
        return "Erro: Operador inválido!";
    }

    return $resultado;
}

$n1 = 5;
$n2 = 10;
$operador = "*";

echo "Resultado: " . calcular($n1, $n2, $operador);

?>
