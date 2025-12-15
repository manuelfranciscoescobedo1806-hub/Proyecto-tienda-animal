<?php
require_once '../autoload.php';

$controller = new EmpresaProveedorController();
$mensaje = "";
$comercial = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $comercial = $controller->obtenerComercial($id);
    if (!$comercial) {
        die("Comercial no encontrado.");
    }
} else {
    die("No se proporcionó el ID del comercial.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre' => $_POST['nombre'],
        'telefono' => $_POST['telefono'],
        'email' => $_POST['email'],
        'empresa_origen' => $_POST['empresa_origen']
    ];

    $resultado = $controller->editarComercial($id, $data);
    if (isset($resultado['error'])) {
        $mensaje = $resultado['error'];
    } else {
        $mensaje = $resultado['mensaje'];
        header("Location: mostrarComercial.php?mensaje=" . urlencode("El comercial '{$data['nombre']}' con ID $id se actualizó correctamente."));
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Comercial</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 500px; }
        label { display: block; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Editar Comercial (ID: <?php echo $comercial['id_comercial']; ?>)</h1>
    <?php if (!empty($mensaje)): ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="<?php echo $comercial['nombre']; ?>" required>

        <label for="telefono">Teléfono:</label>
        <input type="text" name="telefono" id="telefono" value="<?php echo $comercial['telefono']; ?>">

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?php echo $comercial['email']; ?>">

        <label for="empresa_origen">Empresa de Origen:</label>
        <input type="text" name="empresa_origen" id="empresa_origen" value="<?php echo $comercial['empresa_origen']; ?>" required>

        <br><br>
        <button type="submit">Actualizar Comercial</button>
    </form>
    <p><a href="/proyectoMascotas/index.php">Volver al Menú</a></p>
</body>
</html>
