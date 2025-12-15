<?php
    require_once '../autoload.php';


    $controller = new EmpresaProveedorController();
    $mensaje = "";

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
        $resultado = $controller->insertarEmpresa($data);
        if(isset($resultado['errores'])) {
            $mensaje = implode(", ", $resultado['errores']);
        } else {
            $mensaje = "Empresa insertada con éxito. ID: " . $resultado['id'];
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Insertar Nueva Empresa</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            form { max-width: 500px; }
            label { display: block; margin-top: 10px; }
        </style>
    </head>
    <body>
        <h1>Insertar Nueva Empresa</h1>
        <?php if(!empty($mensaje)): ?>
        <p><?php echo $mensaje; ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <label for="tipo">Tipo (Proveedor/Distribuidor):</label>
            <input type="text" name="tipo" id="tipo" required>
            
            <label for="nombre">Nombre o Denominación:</label>
            <input type="text" name="nombre" id="nombre" required>
            
            <label for="cif">CIF:</label>
            <input type="text" name="cif" id="cif" maxlength="9" required>
            
            <label for="domicilio">Domicilio:</label>
            <input type="text" name="domicilio" id="domicilio">
            
            <label for="pagina_web">Página Web:</label>
            <input type="text" name="pagina_web" id="pagina_web">
            
            <label for="metodo_pedido">Método de Pedido (Comercial/Web/Teléfono):</label>
            <input type="text" name="metodo_pedido" id="metodo_pedido" required>
            
            <label for="forma_pago">Forma de Pago (Proforma/Contado 30 días/Otros):</label>
            <input type="text" name="forma_pago" id="forma_pago" required>
            
            <label for="id_comercial">ID Comercial (opcional):</label>
            <input type="number" name="id_comercial" id="id_comercial">
            
            <label for="fk_tipo_producto">FK Tipo Producto (opcional, solo para proveedores):</label>
            <input type="number" name="fk_tipo_producto" id="fk_tipo_producto">
            
            <br><br>
            <button type="submit">Insertar Empresa</button>
        </form>
            <p><a href="/proyectoMascotas/index.php">Volver al Menú</a></p>
        </body>
    </html>
