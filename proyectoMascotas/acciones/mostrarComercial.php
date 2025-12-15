<?php
    require_once '../autoload.php';

    $controller = new EmpresaProveedorController();
    $comerciales = $controller->listarComerciales();

    $mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Comerciales</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #ccc; }
    </style>
</head>
<body>
    <h1>Listado de Comerciales</h1>
    <?php if(!empty($mensaje)): ?>
        <p style="color: green;"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Empresa de Origen</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($comerciales as $comercial): ?>
        <tr>
            <td><?php echo $comercial['id_comercial']; ?></td>
            <td><?php echo $comercial['nombre']; ?></td>
            <td><?php echo $comercial['telefono']; ?></td>
            <td><?php echo $comercial['email']; ?></td>
            <td><?php echo $comercial['empresa_origen']; ?></td>
            <td>
                <a href="editarComercial.php?id=<?php echo $comercial['id_comercial']; ?>">Editar</a>
                <a href="eliminarComercial.php?id=<?php echo $comercial['id_comercial']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="nuevoComercial.php">Insertar Nuevo Comercial</a><br>
    <a href="/proyectoMascotas/index.php">Volver al Menú</a>
</body>
</html>
