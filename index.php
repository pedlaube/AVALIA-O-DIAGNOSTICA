<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AVALIAÇÃO DIAGNÓSTICA</title>
</head>

<body>
    <h1>
        <?php
    //QUESTÃO 01//
        echo "<h2>Questão 01</h2>";

        $tempe01 = 5;
        $tempe02 = 15;
        $tempe03 = 25;
        $tempe04 = 35;
        $tempe05 = 45;

        $temperaturas = [
            $tempe01, $tempe02, $tempe03, $tempe04, $tempe05
        ];

        foreach ($temperaturas as $key => $value) {
            $key += 1;

            if ($value > 30) {
                echo "Temperatura $key: $value ºc | Alerta: temperatura alta!<br>";
            } elseif ($value < 15) {
                echo "Temperatura $key: $value ºc | Alerta: temperatura baixa!<br>";
            } else {
                echo "Temperatura $key: $value ºc | Temperatura normal.<br>";
            }
        }

        $sumValues = 0;

        foreach ($temperaturas as $key => $value) {

            $sumValues += $value;
        }

        $media = $sumValues / count($temperaturas);

        echo "<br>Média das temperaturas: $media ºc</br>";


    //QUESTÃO 02//
        echo "<h2>Questão 02</h2>";

        $intNumero0A10 = 3;

        if ($intNumero0A10 < 0 || $intNumero0A10 > 10) {
            echo "O número $$intNumero0A10 não está entre 0 e 10.";
            exit;
        }

        echo "Tabuada do número $intNumero0A10: <br><br>";

        for ($i = 0; $i < 11; $i++) {
            $resulto = $intNumero0A10 * $i;
            $evenOrOdd = "";

            if ($resulto % 2 == 0) {
                $evenOrOdd = "par";
            } else {
                $evenOrOdd = "ímpar";
            }

            echo "$intNumero0A10 x $i = $resulto é $evenOrOdd<br>";

        }


    //QUESTÃO 03//
        echo "<h2>Questão 03</h2>";

        $produto1 = 5;
        $produto2 = 25;
        $produto3 = 50;
        $produto4 = 55;
        $produto5 = 80;

        $produtoValorTotal = $produto1 + $produto2 + $produto3 + $produto4 + $produto5;

        $produtos = [
            $produto1, $produto2, $produto3, $produto4, $produto5
        ];


        foreach ($produtos as $key => $value) {
            $key += 1;
            echo "Produto $key: R$ $value<br>";
        }

        if ($produtoValorTotal > 200) {
            echo "<br>O valor total dos produtos é R$ $produtoValorTotal, mas você acaba de ganhar um desconto de 10%.
            <br>VALOR FINAL: R$ " . ($produtoValorTotal * 0.9) . ".";
        } else {
            echo "<br>Valor FINAL é R$ $produtoValorTotal.";
        }


    //QUESTÃO 04//
        echo "<h2>Questão 04</h2>";

        $idade1 = 10;
        $idade2 = 15;
        $idade3 = 25;
        $idade4 = 30;
        $idade5 = 60;

        $idades = [
            $idade1, $idade2, $idade3, $idade4, $idade5
        ];

        $criança = 0;
        $adolescente = 0;
        $adulto = 0;
        $idoso = 0;

        foreach ($idades as $key => $value) {
            $key += 1;



            if ($value < 13) {
                echo "Pessoa $key: $value anos = Criança<br>";
                $criança += 1;
            } elseif ($value >= 13 && $value < 19) {
                echo "Pessoa $key: $value anos = Adolescente<br>";
                $adolescente += 1;
            } elseif ($value >= 20 && $value < 60) {
                echo "Pessoa $key: $value anos = Adulto<br>";
                $adulto += 1;
            } else {
                echo "Pessoa $key: $value anos = Idoso<br>";
                $idoso += 1;
            }


        }

        echo "<br>Quantidade de crianças: $criança<br>";
        
        echo "Quantidade de adolescentes: $adolescente</strong><br>";

        echo "Quantidade de adultos: $adulto</strong><br>";
        
        echo "Quantidade de idosos: $idoso</strong><br>";

        ?>
    </h1>
</body>

</html>