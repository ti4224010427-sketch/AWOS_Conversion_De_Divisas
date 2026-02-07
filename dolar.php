<?php 
//codigo backend
$url = "https://open.er-api.com/v6/latest/USD";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$tasa = $data ['rates']['MXN'];
if ($_SERVER ["REQUEST_METHOD"] == "POST"){
    $dolares = floatval($_POST['dolares']);
    $pesos = $dolares * $tasa;
    echo "El resultado es " . $pesos;
}

?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8"> 
        <title> Coversor de Dolares a pesos</title>

    </head>
    <body>
        <h1>Conversor de dólares a pesos </h1>
        <form method="post" action="">
            <label for="dolares">Cantidad de Dólares:</label>
            <input type="number" id="dolares" 
            name="dolares" required>
            <button type="submit">Covertir</button>
        </form>

</body>
</html>
