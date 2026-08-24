<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["txtNome"];
    $valorCompra = floatval($_POST["txtValorCompra"]);
    $formaPagamento = $_POST["cmbPag"];

    $desconto = 0;
    $percentualDesconto = 0;
    $formaPagamentoTexto = "";

    // Define o desconto de acordo com a forma de pagamento
    if ($formaPagamento == "deposito") {

        $percentualDesconto = 10;
        $desconto = $valorCompra * 0.10;
        $formaPagamentoTexto = "depósito";

    } elseif ($formaPagamento == "boleto") {

        $percentualDesconto = 8;
        $desconto = $valorCompra * 0.08;
        $formaPagamentoTexto = "boleto";

    } elseif ($formaPagamento == "cartaoCredito") {

        $percentualDesconto = 0;
        $desconto = 0;
        $formaPagamentoTexto = "cartão de crédito";

    } else {

        echo "<p>Forma de pagamento inválida.</p>";
        exit;
    }

    // Calcula o valor final
    $valorFinal = $valorCompra - $desconto;

    // Formata os valores para duas casas decimais
    $valorCompraFormatado = number_format($valorCompra, 2, ",", ".");
    $descontoFormatado = number_format($desconto, 2, ",", ".");
    $valorFinalFormatado = number_format($valorFinal, 2, ",", ".");

    echo "
    <!DOCTYPE html>
    <html lang='pt-BR'>

    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Resultado da Compra</title>

        <style>

            body {
                font-family: Arial, sans-serif;
                background: linear-gradient(135deg, #12e0e7, #764ba2);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                margin: 0;
            }

            .resultado {
                background: white;
                width: 600px;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            }

            h1 {
                color: #333;
                text-align: center;
            }

            p {
                font-size: 17px;
                margin: 15px 0;
                color: #444;
            }

            .final {
                background: #e8f5e9;
                padding: 15px;
                border-radius: 8px;
                font-size: 20px;
                font-weight: bold;
                color: #2e7d32;
            }

            .botao {
                display: block;
                text-align: center;
                margin-top: 20px;
                padding: 12px;
                background: #12e0e7;
                color: white;
                text-decoration: none;
                border-radius: 8px;
            }

        </style>

    </head>

    <body>

        <div class='resultado'>

            <h1>Compra realizada!</h1>

            <p>Olá, <strong>$nome</strong>!</p>

            <p>
                Valor da compra:
                <strong>R$ $valorCompraFormatado</strong>
            </p>

            <p>
                Forma de pagamento:
                <strong>$formaPagamentoTexto</strong>
            </p>

            <p>
                Desconto:
                <strong>$percentualDesconto% (R$ $descontoFormatado)</strong>
            </p>

            <div class='final'>
                Valor final: R$ $valorFinalFormatado
            </div>

            <a class='botao' href='index.html'>Nova compra</a>

        </div>

    </body>

    </html>
    ";
}
// O código original apresentava falha nos percentuais de desconto, os percentuais foram corrigidos.
// O calculo do valor final foi implementado e a formatação foi complementada com duas casas decimais.
// Formulário HTML com formatação CSS adicionado.
?>
