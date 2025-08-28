<?php

$celsius = filter_input(INPUT_GET,"celsius", FILTER_VALIDATE_FLOAT);


if ($celsius == false) {
    $mensagem = "Valor de celsius invalido.";
}
else{
    $fahrenheit = ($celsius * 1.8)+32 ;
    $mensagem = "A temperatura em Fahrenheit é: ". $fahrenheit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Temperatura de Celsius para Fahrenheit </title>
    <link rel="stylesheet" href="./../css/estilo.css">
</head>
<body>
    <h1> Temperatura de Celsius para Fahrenheit é: </h1>
    <div id="valor">
        <p>
            <?=$mensagem;?>
        </p>
        
    </div>
    
</body>
</html>