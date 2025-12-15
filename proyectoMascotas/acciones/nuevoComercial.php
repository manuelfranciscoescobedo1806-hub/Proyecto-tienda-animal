<?php
    require_once '../autoload.php';

    $controller = new EmpresaProveedorController();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $email = $_POST['email'];
        $empresa_origen = $_POST['empresa_origen'];

        $db = new Conexion();
        $comercial = new Comercial($nombre, $telefono, $email, $empresa_origen);
        $comercial->insertarComercial($db);

        // Redirigir a mostrarComercial.php 
        header("Location: mostrarComercial.php?mensaje=" . urlencode("Comercial insertado correctamente."));
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Comercial</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 500px; }
        label { display: block; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Insertar Nuevo Comercial</h1>
    <form method="POST" action="">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required>

        <label for="telefono">Teléfono:</label>
        <input type="text" name="telefono" id="telefono" required>

        <label for="email">Correo Electrónico:</label>
        <input type="email" name="email" id="email" required>

        <label for="empresa_origen">Empresa de Origen:</label>
        <input type="text" name="empresa_origen" id="empresa_origen" required>

        <br><br>
        <button type="submit">Insertar Comercial</button>
    </form>
    <p><a href="/proyectoMascotas/index.php">Volver al Menú</a></p>
</body>
</html>
