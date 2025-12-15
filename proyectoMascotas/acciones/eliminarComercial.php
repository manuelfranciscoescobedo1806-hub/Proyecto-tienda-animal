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
        if (isset($_POST['confirmar']) && $_POST['confirmar'] === 'si') {
            $resultado = $controller->eliminarComercial($id);
            if (isset($resultado['error'])) {
                $mensaje = $resultado['error'];
            } else {
                $mensaje = $resultado['mensaje'];
                header("Location: mostrarComercial.php?mensaje=" . urlencode($mensaje));
                exit();
            }
        } else {
            $mensajeCancelado = "Se canceló el borrado del comercial con ID: " . $id;
            header("Location: mostrarComercial.php?mensaje=" . urlencode($mensajeCancelado));
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Comercial</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; }
    </style>
</head>
<body>
    <h1>Eliminar Comercial (ID: <?php echo $comercial['id_comercial']; ?>)</h1>
    <p>¿Está seguro que desea eliminar al comercial "<?php echo $comercial['nombre']; ?>"?</p>
    <?php if (!empty($mensaje)): ?>
        <p><?php echo $mensaje; ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <button type="submit" name="confirmar" value="si">Sí, eliminar</button>
        <button type="submit" name="confirmar" value="no">No, cancelar</button>
    </form>
    <p><a href="/proyectoMascotas/index.php">Volver al Menú</a></p>
</body>
</html>
