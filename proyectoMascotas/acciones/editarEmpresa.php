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

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'tipo'            => $_POST['tipo'],
            'nombre'          => $_POST['nombre'],
            'cif'             => $_POST['cif'],
            'domicilio'       => $_POST['domicilio'],
            'pagina_web'      => $_POST['pagina_web'],
            'metodo_pedido'   => $_POST['metodo_pedido'],
            'forma_pago'      => $_POST['forma_pago'],
            'id_comercial'    => $_POST['id_comercial'],
            'fk_tipo_producto'=> $_POST['fk_tipo_producto']
        ];
        $resultado = $controller->editarEmpresa($id, $data);
        if(isset($resultado['errores'])) {
            $mensaje = implode(", ", $resultado['errores']);
        } elseif(isset($resultado['error'])) {
            $mensaje = $resultado['error'];
        } else {
            $nombre = urlencode($data['nombre']);
            header("Location: mostrarEmpresa.php?mensaje=La empresa $nombre con ID $id se actualizó correctamente.");
            exit();
        }
    }

    $opcionesTipo = ['Proveedor', 'Distribuidor'];
    $opcionesMetodo = ['Comercial', 'Web', 'Teléfono'];
    $opcionesFormaPago = ['Proforma', 'Contado 30 días', 'Otros'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Empresa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 500px; }
        label { display: block; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Editar Empresa (ID: <?php echo $empresa['id_empresa']; ?>)</h1>
    <?php if(!empty($mensaje)): ?>
    <p><?php echo $mensaje; ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <label for="tipo">Tipo:</label>
        <select name="tipo" id="tipo" required>
            <?php foreach($opcionesTipo as $op): ?>
                <option value="<?php echo $op; ?>" <?php echo $empresa['tipo'] === $op ? 'selected' : ''; ?>><?php echo $op; ?></option>
            <?php endforeach; ?>
        </select>

        <label for="nombre">Nombre o Denominación:</label>
        <input type="text" name="nombre" id="nombre" value="<?php echo $empresa['nombre']; ?>" required>

        <label for="cif">CIF:</label>
        <input type="text" name="cif" id="cif" maxlength="9" value="<?php echo $empresa['cif']; ?>" required>

        <label for="domicilio">Domicilio:</label>
        <input type="text" name="domicilio" id="domicilio" value="<?php echo $empresa['domicilio']; ?>">

        <label for="pagina_web">Página Web:</label>
        <input type="text" name="pagina_web" id="pagina_web" value="<?php echo $empresa['pagina_web']; ?>">

        <label for="metodo_pedido">Método de Pedido:</label>
        <select name="metodo_pedido" id="metodo_pedido" required>
            <?php foreach($opcionesMetodo as $op): ?>
                <option value="<?php echo $op; ?>" <?php echo $empresa['metodo_pedido'] === $op ? 'selected' : ''; ?>><?php echo $op; ?></option>
            <?php endforeach; ?>
        </select>

        <label for="forma_pago">Forma de Pago:</label>
        <select name="forma_pago" id="forma_pago" required>
            <?php foreach($opcionesFormaPago as $op): ?>
                <option value="<?php echo $op; ?>" <?php echo $empresa['forma_pago'] === $op ? 'selected' : ''; ?>><?php echo $op; ?></option>
            <?php endforeach; ?>
        </select>

        <label for="id_comercial">ID Comercial (opcional):</label>
        <input type="number" name="id_comercial" id="id_comercial" value="<?php echo $empresa['id_comercial']; ?>">

        <label for="fk_tipo_producto">FK Tipo Producto (opcional):</label>
        <input type="number" name="fk_tipo_producto" id="fk_tipo_producto" value="<?php echo $empresa['fk_tipo_producto']; ?>">

        <br><br>
        <button type="submit">Actualizar Empresa</button>
    </form>
    <p><a href="/proyectoMascotas/index.php">Volver al Menú</a></p>
</body>
</html>
