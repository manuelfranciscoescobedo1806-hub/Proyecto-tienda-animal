<?php
require_once "Conexion.php";

class EmpresaTelefono {
    private $id_telefono;
    private $id_empresa;
    private $telefono;
    private $departamento;

    public function __construct($id_empresa, $telefono, $departamento, $id_telefono = null) {
        $this->id_empresa = $id_empresa;
        $this->telefono = $telefono;
        $this->departamento = $departamento;
        $this->id_telefono = $id_telefono;
    }

    public function insertarTelefono($conexion) {
        $db = $conexion->getConexion();
        $query = $db->prepare("INSERT INTO EMPRESA_TELEFONO (id_empresa, telefono, departamento) VALUES (?, ?, ?)");
        $query->bind_param("iss", $this->id_empresa, $this->telefono, $this->departamento);
        if(!$query->execute()){
            die("Error al insertar el teléfono: " . $query->error);
        }
        $this->id_telefono = $db->insert_id;
        return $this->id_telefono;
    }
}
?>
