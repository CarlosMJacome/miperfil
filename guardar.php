<?php

include("conexion.php");

$nombre = trim($_POST['nombre']);
$correo = trim($_POST['correo']);
$mensaje = trim($_POST['mensaje']);

if(
    empty($nombre) ||
    empty($correo) ||
    empty($mensaje)
){
    die("Todos los campos son obligatorios");
}

if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
    die("Correo inválido");
}

$sql = "INSERT INTO contactos(nombre, correo, mensaje)
VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "sss",
    $nombre,
    $correo,
    $mensaje
);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Resultado del Envío</h1>
</header>

<main>

<section class="form-container">

<?php

if($stmt->execute()){

    echo "
    <h2>Mensaje enviado correctamente ✅</h2>
    <br>
    <a href='contacto.php'>Volver al formulario</a>
    ";

}else{

    echo "
    <h2>Error al guardar los datos ❌</h2>
    ";

}

$stmt->close();
$conexion->close();

?>

</section>

</main>

</body>
</html>