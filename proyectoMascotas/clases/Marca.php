<?php
require_once "Conexion.php";

class Marca {
    private $id_marca;
    private $id_proveedor;    // FK a EMPRESA_PROVEEDOR
    private $nombre_marca;
    private $descripcion;

    public function __construct($id_proveedor, $nombre_marca, $descripcion, $id_marca = null) {
        $this->id_proveedor = $id_proveedor;
        $this->nombre_marca = $nombre_marca;
        $this->descripcion = $descripcion;
        $this->id_marca = $id_marca;
    }

    public function insertarMarca($conexion) {
        $db = $conexion->getConexion();
        $query = $db->prepare("INSERT INTO MARCA (id_proveedor, nombre_marca, descripcion) VALUES (?, ?, ?)");
        $query->bind_param("iss", $this->id_proveedor, $this->nombre_marca, $this->descripcion);
        if(!$query->execute()){
            die("Error al insertar la marca: " . $query->error);
        }
        $this->id_marca = $db->insert_id;
        return $this->id_marca;
    }

    public static function listarMarcas($conexion) {
        $db = $conexion->getConexion();
        $query =  " SELECT m.id_marca, m.nombre_marca, m.descripcion, tp.nombre AS tipo_producto 
                    FROM MARCA m 
                    LEFT JOIN MARCA_TIPO_PRODUCTO mtp ON m.id_marca = mtp.id_marca 
                    LEFT JOIN TIPO_PRODUCTO tp ON mtp.id_tipo = tp.id_tipo";
        $resultado = $db->query($query);
        $marcas = [];
        while($row = $resultado->fetch_assoc()){
            $marcas[] = $row;
        }
        return $marcas;
    }
}
?>



