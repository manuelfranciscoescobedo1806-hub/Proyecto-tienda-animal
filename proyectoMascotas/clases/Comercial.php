<?php
    require_once "Conexion.php";

    class Comercial {
        private $id_comercial;
        private $nombre;
        private $telefono;
        private $email;
        private $empresa_origen;

        public function __construct($nombre, $telefono, $email, $empresa_origen, $id_comercial = null) {
            $this->nombre = $nombre;
            $this->telefono = $telefono;
            $this->email = $email;
            $this->empresa_origen = $empresa_origen;
            $this->id_comercial = $id_comercial;
        }

        public function insertarComercial($conexion) {
            $db = $conexion->getConexion();
            $query = $db->prepare("INSERT INTO COMERCIAL (nombre, telefono, email, empresa_origen) VALUES (?, ?, ?, ?)");
            $query->bind_param("ssss", $this->nombre, $this->telefono, $this->email, $this->empresa_origen);
            if (!$query->execute()) {
                die("Error al insertar el comercial: " . $query->error);
            }
            $this->id_comercial = $db->insert_id;
            return $this->id_comercial;
        }

        public static function obtenerComercialPorId($conexion, $id_comercial) {
            $db = $conexion->getConexion();
            $query = $db->prepare("SELECT * FROM COMERCIAL WHERE id_comercial = ?");
            $query->bind_param("i", $id_comercial);
            $query->execute();
            $resultado = $query->get_result();
            return $resultado->fetch_assoc();
        }
    }
?>
