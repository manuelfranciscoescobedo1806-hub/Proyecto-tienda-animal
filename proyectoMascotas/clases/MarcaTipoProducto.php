<?php
require_once "Conexion.php";

class MarcaTipoProducto {
    private $id;
    private $id_marca;
    private $id_tipo;

    public function __construct($id_marca, $id_tipo, $id = null) {
        $this->id_marca = $id_marca;
        $this->id_tipo = $id_tipo;
        $this->id = $id;
    }

    public function insertarMarcaTipoProducto($conexion) {
        $db = $conexion->getConexion();
        $query = $db->prepare("INSERT INTO MARCA_TIPO_PRODUCTO (id_marca, id_tipo) VALUES (?, ?)");
        $query->bind_param("ii", $this->id_marca, $this->id_tipo);
        if(!$query->execute()){
            die("Error al insertar la relación marca-tipo producto: " . $query->error);
        }
        $this->id = $db->insert_id;
        return $this->id;
    }
}
?>
