<?php
$lado1 = filter_input(INPUT_GET,"lado-1", FILTER_VALIDATE_FLOAT);
$lado2 = filter_input(INPUT_GET,"lado-2", FILTER_VALIDATE_FLOAT);
$lado3 = filter_input(INPUT_GET,"lado-3", FILTER_VALIDATE_FLOAT);

if ($lado1==false || $lado2==false || $lado3=false) {
    $mensagem = "ERRO: Valores invalidos!!!";
 } else{
$perimetro = $lado1 + $lado2 + $lado3;
$mensagem = "<p> Lado 1 =>" . $_GET["lado1"] . "</p>";
             "<p> Lado 1 =>" . $_GET["lado1"] . "</p>";
             "<p> Lado 1 =>" . $_GET["lado1"] . "</p>";
             "O valor do perimetro é " . $perimetro;
}





?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perimetro</title>
    <link rel="stylesheet" href="./../css/style.css">

</head>

<body>
    <h1>Resultado do Perimetro do Triangulo</h1>
    <div id="resultado">


        <p><?= "Lado 1=>" . $_GET["lado-1"] ?></p>
        <p><?= "Lado 2=>" . $_GET["lado-2"] ?></p>
        <p><?= "Lado 3=>" . $_GET["lado-3"] ?></p>


        <p><?= $mensagem ;
            ?></p>
    </div>


</body>

</html>