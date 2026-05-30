<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Formulario de Contacto</h1>

    <nav>
        <a href="index.php">Inicio</a>
        <a href="contacto.php">Contacto</a>
    </nav>
</header>

<main>

<section class="form-container">

    <form action="guardar.php" method="POST" class="formulario">

        <label for="nombre">Nombre</label>
        <input
            type="text"
            id="nombre"
            name="nombre"
            required
        >

        <label for="correo">Correo</label>
        <input
            type="email"
            id="correo"
            name="correo"
            required
        >

        <label for="mensaje">Mensaje</label>
        <textarea
            id="mensaje"
            name="mensaje"
            rows="5"
            required
        ></textarea>

        <button type="submit">
            Enviar Mensaje
        </button>

    </form>

</section>

</main>

<footer>
    <p>2026 - Sitio Personal</p>
</footer>

</body>
</html>