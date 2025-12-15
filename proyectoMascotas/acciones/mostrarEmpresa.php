<?php
    require_once '../autoload.php';

    $controller = new EmpresaProveedorController();

    // Capturamos el tipo si viene por GET
    $tipoSeleccionado = isset($_GET['tipo']) ? $_GET['tipo'] : '';

    // Si hay filtro, listamos filtradas, sino todas
    if (!empty($tipoSeleccionado)) {
        $empresas = $controller->listarEmpresasPorTipo($tipoSeleccionado);
    } else {
        $empresas = $controller->listarEmpresas();
    }

    $mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mostrar Empresas</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #ccc; }
        form { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Listado de Empresas</h1>

    <?php if (!empty($mensaje)): ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <form method="GET" action="">
        <label for="tipo">Filtrar por Tipo:</label>
        <select name="tipo" id="tipo">
            <option value="">-- Todos --</option>
            <option value="Proveedor" <?php echo $tipoSeleccionado == 'Proveedor' ? 'selected' : ''; ?>>Proveedor</option>
            <option value="Distribuidor" <?php echo $tipoSeleccionado == 'Distribuidor' ? 'selected' : ''; ?>>Distribuidor</option>
        </select>
        <button type="submit">Filtrar</button>
        <a href="mostrarEmpresa.php">Quitar Filtro</a>

    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Nombre</th>
            <th>CIF</th>
            <th>Domicilio</th>
            <th>ID Comercial</th>
            <th>Observaciones</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($empresas as $empresa): ?>
        <tr>
            <td><?php echo $empresa['id_empresa']; ?></td>
            <td><?php echo $empresa['tipo']; ?></td>
            <td><?php echo $empresa['nombre']; ?></td>
            <td><?php echo $empresa['cif']; ?></td>
            <td><?php echo $empresa['domicilio']; ?></td>
            <td><?php echo $empresa['id_comercial']; ?></td>
            <td><?php echo $empresa['observaciones']; ?></td>
            <td>
                <a href="editarEmpresa.php?id=<?php echo $empresa['id_empresa']; ?>">Editar</a>
                <a href="eliminarEmpresa.php?id=<?php echo $empresa['id_empresa']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="/proyectoMascotas/index.php">Volver al Menú</a></p>
</body>
</html>
