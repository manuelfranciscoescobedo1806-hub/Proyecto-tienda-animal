<?php
require_once "Conexion.php";

class EmpresaProveedor {
    private $id_empresa;
    private $tipo;             // 'Proveedor' o 'Distribuidor'
    private $nombre;
    private $cif;
    private $domicilio;
    private $pagina_web;
    private $metodo_pedido;
    private $forma_pago;
    private $id_comercial;     // FK a COMERCIAL
    private $fk_tipo_producto; // FK a TIPO_PRODUCTO (sólo para Proveedores)

    private $errores = [];

    public function __construct($tipo, $nombre, $cif, $domicilio, $pagina_web, $metodo_pedido, $forma_pago, $id_comercial = null, $fk_tipo_producto = null, $id_empresa = null) {
        $this->tipo = $tipo;
        $this->nombre = $nombre;
        $this->cif = $cif;
        $this->domicilio = $domicilio;
        $this->pagina_web = $pagina_web;
        $this->metodo_pedido = $metodo_pedido;
        $this->forma_pago = $forma_pago;
        $this->id_comercial = $id_comercial;
        $this->fk_tipo_producto = $fk_tipo_producto;
        $this->id_empresa = $id_empresa;
    }

    public function validarDatos() {
        $this->errores = [];
        if (empty($this->nombre)) {
            $this->errores[] = "El nombre no puede estar vacío.";
        }
        if (empty($this->cif) || strlen($this->cif) != 9) {
            $this->errores[] = "El CIF debe tener 9 caracteres.";
        }
        // Aquí puedes agregar más validaciones según se requiera
        return empty($this->errores);
    }

    public function insertarEmpresa($conexion) {
        $db = $conexion->getConexion();
        $query = $db->prepare("INSERT INTO EMPRESA_PROVEEDOR (tipo, nombre, cif, domicilio, pagina_web, metodo_pedido, forma_pago, id_comercial, fk_tipo_producto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $query->bind_param("sssssssss", $this->tipo, $this->nombre, $this->cif, $this->domicilio, $this->pagina_web, $this->metodo_pedido, $this->forma_pago, $this->id_comercial, $this->fk_tipo_producto);
        if(!$query->execute()){
            die("Error al insertar la empresa: " . $query->error);
        }
        $this->id_empresa = $db->insert_id;
        return $this->id_empresa;
    }

    public function actualizarEmpresa($conexion) {
        if (!$this->id_empresa) {
            die("ID de empresa no establecido.");
        }
        $db = $conexion->getConexion();
        $query = $db->prepare("UPDATE EMPRESA_PROVEEDOR SET tipo = ?, nombre = ?, cif = ?, domicilio = ?, pagina_web = ?, metodo_pedido = ?, forma_pago = ?, id_comercial = ?, fk_tipo_producto = ? WHERE id_empresa = ?");
        $query->bind_param("sssssssssi", $this->tipo, $this->nombre, $this->cif, $this->domicilio, $this->pagina_web, $this->metodo_pedido, $this->forma_pago, $this->id_comercial, $this->fk_tipo_producto, $this->id_empresa);
        if(!$query->execute()){
            die("Error al actualizar la empresa: " . $query->error);
        }
        return true;
    }

    public static function obtenerEmpresaPorId($conexion, $id_empresa) {
        $db = $conexion->getConexion();
        $query = $db->prepare("SELECT * FROM EMPRESA_PROVEEDOR WHERE id_empresa = ?");
        $query->bind_param("i", $id_empresa);
        $query->execute();
        $resultado = $query->get_result();
        return $resultado->fetch_assoc();
    }

    public function getErrores() {
        return $this->errores;
    }
}
?>
