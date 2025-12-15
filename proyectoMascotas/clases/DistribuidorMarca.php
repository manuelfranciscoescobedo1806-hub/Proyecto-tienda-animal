<?php
    require_once "Conexion.php";

    class DistribuidorMarca {
        private $id;
        private $id_empresa;  // EMPRESA_PROVEEDOR de tipo Distribuidor
        private $id_marca;    // MARCA asociada

        public function __construct($id_empresa, $id_marca, $id = null) {
            $this->id_empresa = $id_empresa;
            $this->id_marca = $id_marca;
            $this->id = $id;
        }

        public function insertarDistribuidorMarca($conexion) {
            $db = $conexion->getConexion();
            $query = $db->prepare("INSERT INTO DISTRIBUIDOR_MARCA (id_empresa, id_marca) VALUES (?, ?)");
            $query->bind_param("ii", $this->id_empresa, $this->id_marca);
            if(!$query->execute()){
                die("Error al insertar la relación distribuidor-marca: " . $query->error);
            }
            $this->id = $db->insert_id;
            return $this->id;
        }
    }
?>
