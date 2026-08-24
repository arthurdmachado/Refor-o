<?php
    $a = 0.0;
    $b = 0.0;
    $c = 0.0;
    $resultado = 0;

if ($_SERVER ['REQUEST_METHOD']  == 'POST'){

    $a = $_POST('numero_a');
    $b = $_POST('numero_b');
    $c = $_POST('numero_c');

    $resultado = ($a + $b + $c) * ($a + $b + $c) + ($a * $b) * ($a * $b) * ($a * $b);

    echo("Resultado:" . $resultado);

}


















?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcula Reforço</title>
</head>
<body>

    <form>
        <label for="numero_a">Digite o valor de a</label>
        <input type="number" name="numero_a" id="numero_a">
        <br>
        <label for="numero_b">Digite o valor de b</label>
        <input type="number" name="numero_b" id="numero_b">>
        <br>
        <label for="numero_c">Digite o valor de c</label>
        <input type="number" name="numero_c" id="numero_c">>
        <br>
        <button type="submit">Executar Conta</button>

    </form>
    
</body>
</html>