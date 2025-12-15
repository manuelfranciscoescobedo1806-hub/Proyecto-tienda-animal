<?php
require_once "Conexion.php";

class EmpresaEmail {
    private $id_email;
    private $id_empresa;
    private $email;
    private $departamento;

    public function __construct($id_empresa, $email, $departamento, $id_email = null) {
        $this->id_empresa = $id_empresa;
        $this->email = $email;
        $this->departamento = $departamento;
        $this->id_email = $id_email;
    }

    public function insertarEmail($conexion) {
        $db = $conexion->getConexion();
        $query = $db->prepare("INSERT INTO EMPRESA_EMAIL (id_empresa, email, departamento) VALUES (?, ?, ?)");
        $query->bind_param("iss", $this->id_empresa, $this->email, $this->departamento);
        if(!$query->execute()){
            die("Error al insertar el email: " . $query->error);
        }
        $this->id_email = $db->insert_id;
        return $this->id_email;
    }
}
?>
