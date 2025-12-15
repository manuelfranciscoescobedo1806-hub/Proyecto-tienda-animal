<?php
    require_once '../autoload.php';

    $controller = new EmpresaProveedorController();
    $mensaje = "";
    $empresa = null;

    if(isset($_GET['id'])) {
        $id = $_GET['id'];
        $empresa = $controller->obtenerEmpresa($id);
        if(!$empresa) {
            die("Empresa no encontrada.");
        }
    } else {
        die("No se proporcionó el ID de la empresa.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['confirmar']) && $_POST['confirmar'] === 'si') {
            $resultado = $controller->eliminarEmpresa($id);
            if (isset($resultado['error'])) {
                $mensaje = $resultado['error'];
            } else {
                $mensaje = $resultado['mensaje'];
                header("Location: mostrarEmpresa.php?mensaje=" . urlencode($mensaje));
                exit();
            }
        } else {
            $mensaje = "Se canceló el borrado de la empresa con ID $id.";
            header("Location: mostrarEmpresa.php?mensaje=" . urlencode($mensaje));
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Empresa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; }
    </style>
</head>
<body>
    <h1>Eliminar Empresa (ID: <?php echo $empresa['id_empresa']; ?>)</h1>
    <p>¿Está seguro que desea eliminar la empresa "<?php echo $empresa['nombre']; ?>"?</p>
    <?php if(!empty($mensaje)): ?>
    <p><?php echo $mensaje; ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <button type="submit" name="confirmar" value="si">Sí, eliminar</button>
        <button type="submit" name="confirmar" value="no">No, cancelar</button>
    </form>
    <p><a href="/proyectoMascotas/index.php">Volver al Menú</a></p>
</body>
</html>
